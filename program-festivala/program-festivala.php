<?php
/**
 * Plugin Name:       Program festivala
 * Description:       Filmovi, žanrovi i trajanje za festival kratkih filmova.
 * Version:           1.0.0
 * Author:            Ajsa
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * License:           GPL-2.0-or-later
 * Text Domain:       program-festivala
 */

// Zabrani direktno otvaranje fajla u browseru.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Nazivi koji će trebati i u temi. Ne mijenjaj ih kad jednom uneseš filmove.
const PF_POST_TYPE    = 'pf_film';
const PF_TAKSONOMIJA  = 'pf_zanr';
const PF_META_TRAJANJE = '_pf_trajanje';

// Najduže dozvoljeno trajanje, u minutima.
const PF_MAX_TRAJANJE = 600;

/* -------------------------------------------------------------------------
 * 1. Tip sadržaja (Filmovi) i taksonomija (Žanrovi)
 * ---------------------------------------------------------------------- */

function pf_registruj_sadrzaj() {
    register_taxonomy(
        PF_TAKSONOMIJA,
        PF_POST_TYPE,
        array(
            'labels'            => array(
                'name'          => __( 'Žanrovi', 'program-festivala' ),
                'singular_name' => __( 'Žanr', 'program-festivala' ),
                'menu_name'     => __( 'Žanrovi', 'program-festivala' ),
                'all_items'     => __( 'Svi žanrovi', 'program-festivala' ),
                'edit_item'     => __( 'Uredi žanr', 'program-festivala' ),
                'view_item'     => __( 'Pogledaj žanr', 'program-festivala' ),
                'update_item'   => __( 'Sačuvaj žanr', 'program-festivala' ),
                'add_new_item'  => __( 'Dodaj novi žanr', 'program-festivala' ),
                'new_item_name' => __( 'Naziv novog žanra', 'program-festivala' ),
                'parent_item'   => __( 'Nadređeni žanr', 'program-festivala' ),
                'search_items'  => __( 'Pretraži žanrove', 'program-festivala' ),
                'not_found'     => __( 'Nema žanrova.', 'program-festivala' ),
            ),
            'public'            => true,
            'hierarchical'      => true, // Izbor preko kućica, kao kod kategorija.
            'show_admin_column' => true, // Kolona „Žanrovi“ u listi filmova.
            'show_in_rest'      => true, // Potrebno za blok editor.
            'rewrite'           => array(
                'slug'       => 'zanr',
                'with_front' => false,
            ),
        )
    );

    register_post_type(
        PF_POST_TYPE,
        array(
            'labels'       => array(
                'name'                  => __( 'Filmovi', 'program-festivala' ),
                'singular_name'         => __( 'Film', 'program-festivala' ),
                'menu_name'             => __( 'Filmovi', 'program-festivala' ),
                'all_items'             => __( 'Svi filmovi', 'program-festivala' ),
                'add_new'               => __( 'Dodaj film', 'program-festivala' ),
                'add_new_item'          => __( 'Dodaj novi film', 'program-festivala' ),
                'new_item'              => __( 'Novi film', 'program-festivala' ),
                'edit_item'             => __( 'Uredi film', 'program-festivala' ),
                'view_item'             => __( 'Pogledaj film', 'program-festivala' ),
                'view_items'            => __( 'Pogledaj filmove', 'program-festivala' ),
                'search_items'          => __( 'Pretraži filmove', 'program-festivala' ),
                'not_found'             => __( 'Nema filmova.', 'program-festivala' ),
                'not_found_in_trash'    => __( 'Nema filmova u smeću.', 'program-festivala' ),
                'featured_image'        => __( 'Plakat filma', 'program-festivala' ),
                'set_featured_image'    => __( 'Postavi plakat', 'program-festivala' ),
                'remove_featured_image' => __( 'Ukloni plakat', 'program-festivala' ),
                'use_featured_image'    => __( 'Koristi kao plakat', 'program-festivala' ),
            ),
            'public'       => true,
            'has_archive'  => 'filmovi', // Stranica sa svim filmovima (program).
            'menu_icon'    => 'dashicons-video-alt2',
            'menu_position' => 5,
            'show_in_rest' => true, // Uključuje blok editor.
            'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
            'taxonomies'   => array( PF_TAKSONOMIJA ),
            'rewrite'      => array(
                'slug'       => 'filmovi',
                'with_front' => false,
            ),
        )
    );
}
add_action( 'init', 'pf_registruj_sadrzaj' );

/**
 * Uključi istaknutu sliku za filmove i kad je tema sama ne podržava.
 */
function pf_ukljuci_plakat() {
    add_theme_support( 'post-thumbnails', array( PF_POST_TYPE ) );
}
add_action( 'after_setup_theme', 'pf_ukljuci_plakat', 20 );

/* -------------------------------------------------------------------------
 * 2. Meta box za trajanje
 * ---------------------------------------------------------------------- */

function pf_dodaj_meta_box() {
    add_meta_box(
        'pf_trajanje_box',
        __( 'Trajanje filma', 'program-festivala' ),
        'pf_prikazi_meta_box',
        PF_POST_TYPE,
        'side'
    );
}
add_action( 'add_meta_boxes_' . PF_POST_TYPE, 'pf_dodaj_meta_box' );

function pf_prikazi_meta_box( $post ) {
    $trajanje = get_post_meta( $post->ID, PF_META_TRAJANJE, true );
    $greska   = sprintf(
        /* translators: %d: najveći dozvoljeni broj minuta */
        __( 'Unesi cijeli broj od 1 do %d. Neispravna vrijednost neće biti sačuvana.', 'program-festivala' ),
        PF_MAX_TRAJANJE
    );

    wp_nonce_field( 'pf_sacuvaj_trajanje', 'pf_trajanje_nonce' );
    ?>
    <p>
        <label for="pf_trajanje"><?php esc_html_e( 'Trajanje u minutima', 'program-festivala' ); ?></label>
        <input type="number" id="pf_trajanje" name="pf_trajanje" class="widefat"
            min="1" max="<?php echo esc_attr( PF_MAX_TRAJANJE ); ?>" step="1"
            value="<?php echo esc_attr( $trajanje ); ?>">
    </p>
    <p id="pf_trajanje_greska" role="alert" style="color:#b32d2e" hidden><?php echo esc_html( $greska ); ?></p>
    <script>
        ( function () {
            var polje  = document.getElementById( 'pf_trajanje' );
            var greska = document.getElementById( 'pf_trajanje_greska' );
            polje.addEventListener( 'input', function () {
                greska.hidden = polje.validity.valid;
            } );
        } )();
    </script>
    <?php
}

/* -------------------------------------------------------------------------
 * 3. Provjera i čuvanje trajanja
 * ---------------------------------------------------------------------- */

function pf_sacuvaj_trajanje( $post_id ) {
    // Automatsko čuvanje ne šalje naš meta box.
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    // Nonce: zahtjev mora doći iz naše forme.
    if ( ! isset( $_POST['pf_trajanje_nonce'] ) || ! is_string( $_POST['pf_trajanje_nonce'] ) ) {
        return;
    }
    $nonce = sanitize_text_field( wp_unslash( $_POST['pf_trajanje_nonce'] ) );
    if ( ! wp_verify_nonce( $nonce, 'pf_sacuvaj_trajanje' ) ) {
        return;
    }

    // Prava: korisnik mora smjeti uređivati baš ovaj film.
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    if ( ! isset( $_POST['pf_trajanje'] ) || ! is_string( $_POST['pf_trajanje'] ) ) {
        return;
    }
    $unos = trim( sanitize_text_field( wp_unslash( $_POST['pf_trajanje'] ) ) );

    // Prazno polje znači: obriši trajanje.
    if ( '' === $unos ) {
        delete_post_meta( $post_id, PF_META_TRAJANJE );
        return;
    }

    // Samo cijeli broj od 1 do PF_MAX_TRAJANJE. Inače ostaje stara vrijednost.
    $trajanje = filter_var(
        $unos,
        FILTER_VALIDATE_INT,
        array(
            'options' => array(
                'min_range' => 1,
                'max_range' => PF_MAX_TRAJANJE,
            ),
        )
    );
    if ( false === $trajanje ) {
        return;
    }

    update_post_meta( $post_id, PF_META_TRAJANJE, $trajanje );
}
add_action( 'save_post_' . PF_POST_TYPE, 'pf_sacuvaj_trajanje' );

/* -------------------------------------------------------------------------
 * 4. Aktivacija i deaktivacija: osvježi pravila za adrese
 * ---------------------------------------------------------------------- */

function pf_aktivacija() {
    // Tip i taksonomija moraju postojati prije osvježavanja pravila.
    pf_registruj_sadrzaj();
    flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'pf_aktivacija' );

function pf_deaktivacija() {
    // Filmovi ostaju u bazi, uklanjaju se samo pravila za njihove adrese.
    unregister_post_type( PF_POST_TYPE );
    unregister_taxonomy( PF_TAKSONOMIJA );
    flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'pf_deaktivacija' );
