<?php
/**
 * Podešavanja teme i funkcije koje koristi više prikaza.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Širina sadržaja, WordPress je koristi za ugrađeni video.
if ( ! isset( $content_width ) ) {
    $content_width = 736;
}

/* -------------------------------------------------------------------------
 * 1. Podešavanja teme
 * ---------------------------------------------------------------------- */

function ff_podesi_temu() {
    add_theme_support( 'title-tag' );         // WordPress ispisuje <title>.
    add_theme_support( 'post-thumbnails' );   // Plakati (istaknute slike).
    add_theme_support( 'responsive-embeds' ); // YouTube/Vimeo prate širinu ekrana.
    add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
}
add_action( 'after_setup_theme', 'ff_podesi_temu' );

function ff_ucitaj_stil() {
    wp_enqueue_style(
        'filmski-festival',
        get_stylesheet_uri(),
        array(),
        (string) filemtime( get_stylesheet_directory() . '/style.css' ) // Nova verzija pri svakoj izmjeni.
    );
}
add_action( 'wp_enqueue_scripts', 'ff_ucitaj_stil' );

/**
 * Program i žanrovi: filmovi po abecedi, 24 po stranici.
 */
function ff_podesi_program( $upit ) {
    if ( is_admin() || ! $upit->is_main_query() ) {
        return;
    }
    if ( $upit->is_post_type_archive( 'pf_film' ) || $upit->is_tax( 'pf_zanr' ) ) {
        $upit->set( 'posts_per_page', 24 );
        $upit->set( 'orderby', 'title' );
        $upit->set( 'order', 'ASC' );
    }
}
add_action( 'pre_get_posts', 'ff_podesi_program' );

/* -------------------------------------------------------------------------
 * 2. Uvodni tekst: Izgled > Prilagodi > Početna stranica festivala
 * ---------------------------------------------------------------------- */

function ff_zadani_uvod() {
    return __( 'Ovo je festival kratkih filmova. U programu možeš izabrati film po žanru, vidjeti koliko traje i pročitati o čemu govori.', 'filmski-festival' );
}

function ff_prilagodi( $wp_customize ) {
    $wp_customize->add_section(
        'ff_pocetna',
        array(
            'title'    => __( 'Početna stranica festivala', 'filmski-festival' ),
            'priority' => 30,
        )
    );
    $wp_customize->add_setting(
        'ff_uvod',
        array(
            'default'           => ff_zadani_uvod(),
            'sanitize_callback' => 'sanitize_textarea_field',
        )
    );
    $wp_customize->add_control(
        'ff_uvod',
        array(
            'label'   => __( 'Uvodni tekst', 'filmski-festival' ),
            'section' => 'ff_pocetna',
            'type'    => 'textarea',
        )
    );
}
add_action( 'customize_register', 'ff_prilagodi' );

/* -------------------------------------------------------------------------
 * 3. Funkcije za prikaz filmova
 * ---------------------------------------------------------------------- */

/**
 * Adresa programa. Tačna je i kad stalne veze sadrže /index.php/.
 */
function ff_adresa_programa() {
    $adresa = get_post_type_archive_link( 'pf_film' );
    return $adresa ? $adresa : home_url( '/filmovi/' );
}

/**
 * Naslov trenutnog filma, sa zamjenom ako naslov nije unesen.
 */
function ff_naslov_filma() {
    $naslov = get_the_title();
    return '' !== trim( $naslov ) ? $naslov : __( 'Film bez naslova', 'filmski-festival' );
}

/**
 * Žanr i trajanje trenutnog filma. Ispisuje samo ono što postoji.
 *
 * @param bool $sa_linkovima Da li žanrovi vode na svoje stranice.
 */
function ff_prikazi_podatke( $sa_linkovima = false ) {
    $dijelovi = array();

    $zanrovi = get_the_terms( get_the_ID(), 'pf_zanr' );
    if ( $zanrovi && ! is_wp_error( $zanrovi ) ) {
        $nazivi = array();
        foreach ( $zanrovi as $zanr ) {
            $adresa = $sa_linkovima ? get_term_link( $zanr ) : '';
            if ( $adresa && ! is_wp_error( $adresa ) ) {
                $nazivi[] = '<a href="' . esc_url( $adresa ) . '">' . esc_html( $zanr->name ) . '</a>';
            } else {
                $nazivi[] = esc_html( $zanr->name );
            }
        }
        $dijelovi[] = implode( ', ', $nazivi );
    }

    $trajanje = absint( get_post_meta( get_the_ID(), '_pf_trajanje', true ) );
    if ( $trajanje > 0 ) {
        /* translators: %d: trajanje u minutima */
        $dijelovi[] = esc_html( sprintf( __( '%d min', 'filmski-festival' ), $trajanje ) );
    }

    if ( ! $dijelovi ) {
        return;
    }

    // Svaki dio je već obrađen iznad (esc_html, esc_url).
    echo '<p class="podaci"><span>' . implode( '</span><span>', $dijelovi ) . '</span></p>';
}

/**
 * Kartica jednog filma. Koriste je program i stranica žanra.
 */
function ff_prikazi_karticu() {
    ?>
    <li class="kartica">
        <?php if ( has_post_thumbnail() ) : ?>
            <div class="kartica-plakat">
                <?php
                // Prazan alt: naslov filma stoji odmah pored plakata.
                the_post_thumbnail(
                    'medium_large',
                    array(
                        'alt'   => '',
                        'sizes' => '(min-width: 1160px) 352px, 34vw',
                    )
                );
                ?>
            </div>
        <?php else : ?>
            <div class="kartica-plakat bez-plakata" aria-hidden="true"></div>
        <?php endif; ?>
        <div>
            <h2><a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( ff_naslov_filma() ); ?></a></h2>
            <?php ff_prikazi_podatke(); ?>
        </div>
    </li>
    <?php
}

/**
 * Sve kartice iz trenutnog upita, sa straničenjem.
 */
function ff_prikazi_kartice() {
    if ( ! have_posts() ) {
        echo '<p>' . esc_html__( 'Ovdje još nema filmova.', 'filmski-festival' ) . '</p>';
        return;
    }

    echo '<ul class="kartice">';
    while ( have_posts() ) {
        the_post();
        ff_prikazi_karticu();
    }
    echo '</ul>';

    the_posts_pagination(
        array(
            'prev_text'          => esc_html__( 'Prethodna', 'filmski-festival' ),
            'next_text'          => esc_html__( 'Sljedeća', 'filmski-festival' ),
            'screen_reader_text' => esc_html__( 'Stranice programa', 'filmski-festival' ),
        )
    );
}

/**
 * Linkovi do svih žanrova. Trenutni žanr je označen.
 */
function ff_prikazi_zanrove() {
    $zanrovi = get_terms(
        array(
            'taxonomy'   => 'pf_zanr',
            'hide_empty' => false,
        )
    );
    if ( is_wp_error( $zanrovi ) || ! $zanrovi ) {
        return;
    }

    $trenutni = is_tax( 'pf_zanr' ) ? get_queried_object_id() : 0;
    ?>
    <nav aria-label="<?php esc_attr_e( 'Žanrovi', 'filmski-festival' ); ?>">
        <ul class="zanrovi">
            <li>
                <a href="<?php echo esc_url( ff_adresa_programa() ); ?>"<?php echo $trenutni ? '' : ' aria-current="page"'; ?>><?php esc_html_e( 'Svi filmovi', 'filmski-festival' ); ?></a>
            </li>
            <?php
            foreach ( $zanrovi as $zanr ) :
                $adresa = get_term_link( $zanr );
                if ( is_wp_error( $adresa ) ) {
                    continue;
                }
                ?>
                <li>
                    <a href="<?php echo esc_url( $adresa ); ?>"<?php echo $trenutni === $zanr->term_id ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $zanr->name ); ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
    <?php
}
