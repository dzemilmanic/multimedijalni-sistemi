<?php
/**
 * Plugin Name: Program festivala
 * Description: Dodaje Custom Post Type "Filmovi", taksonomiju "Žanr" i polje za trajanje filma u minutima.
 * Version: 1.0.0
 * Author: Munevera
 * Text Domain: program-festivala
 */

// Sigurnosna provjera: zabrana direktnog pristupa fajlu
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 1. Registracija Custom Post Type-a: film (meni "Filmovi")
 */
function pf_registruj_cpt_filmovi() {
    $labels = array(
        'name'                  => 'Filmovi',
        'singular_name'         => 'Film',
        'menu_name'             => 'Filmovi',
        'name_admin_bar'        => 'Film',
        'add_new'               => 'Dodaj novi',
        'add_new_item'          => 'Dodaj novi film',
        'new_item'              => 'Novi film',
        'edit_item'             => 'Uredi film',
        'view_item'             => 'Pogledaj film',
        'all_items'             => 'Svi filmovi',
        'search_items'          => 'Pretraži filmove',
        'not_found'             => 'Nema pronađenih filmova.',
        'not_found_in_trash'    => 'Nema filmova u korpi.',
        'featured_image'        => 'Plakat filma',
        'set_featured_image'    => 'Postavi plakat filma',
        'remove_featured_image' => 'Ukloni plakat filma',
        'use_featured_image'    => 'Koristi kao plakat filma',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'rewrite'            => array( 'slug' => 'filmovi' ),
        'menu_icon'          => 'dashicons-video-alt3',
        'menu_position'      => 5,
        'supports'           => array( 'title', 'editor', 'thumbnail' ),
        'show_in_rest'       => true, // Omogućava Block (Gutenberg) editor za lakši unos videa
    );

    register_post_type( 'film', $args );
}
add_action( 'init', 'pf_registruj_cpt_filmovi' );

/**
 * 2. Registracija taksonomije: zanr
 */
function pf_registruj_taksonomiju_zanr() {
    $labels = array(
        'name'              => 'Žanrovi',
        'singular_name'     => 'Žanr',
        'search_items'      => 'Pretraži žanrove',
        'all_items'         => 'Svi žanrovi',
        'parent_item'       => 'Nadređeni žanr',
        'parent_item_colon' => 'Nadređeni žanr:',
        'edit_item'         => 'Uredi žanr',
        'update_item'       => 'Ažuriraj žanr',
        'add_new_item'      => 'Dodaj novi žanr',
        'new_item_name'     => 'Naziv novog žanra',
        'menu_name'         => 'Žanrovi',
    );

    $args = array(
        'hierarchical'      => true, // Prikazuje se kao checkbox lista (poput kategorija)
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true, // Prikazuje kolonu "Žanrovi" u listi filmova
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'zanr' ),
        'show_in_rest'      => true, // Neophodno da bi se taksonomija vidjela u Block editoru
    );

    register_taxonomy( 'zanr', array( 'film' ), $args );
}
add_action( 'init', 'pf_registruj_taksonomiju_zanr' );

/**
 * 3. Dodavanje Meta Box-a za trajanje filma u minutima
 */
function pf_dodaj_meta_box_trajanje() {
    add_meta_box(
        'pf_trajanje_box',          // ID meta box-a
        'Detalji filma',            // Naslov meta box-a
        'pf_prikazi_meta_box_html', // Callback funkcija za prikaz HTML-a
        'film',                     // Post type na kojem se prikazuje
        'side',                     // Lokacija (desna traka)
        'default'                   // Prioritet
    );
}
add_action( 'add_meta_boxes', 'pf_dodaj_meta_box_trajanje' );

/**
 * HTML sadržaj Meta Box-a
 */
function pf_prikazi_meta_box_html( $post ) {
    // Nonce polje za sigurnosnu provjeru
    wp_nonce_field( 'pf_sacuvaj_trajanje_akcija', 'pf_trajanje_nonce' );

    // Dohvatanje postojeće vrijednosti iz baze
    $trajanje = get_post_meta( $post->ID, '_trajanje_minuta', true );
    ?>
    <p>
        <label for="pf_trajanje_minuta"><strong>Trajanje (u minutima):</strong></label>
    </p>
    <p>
        <input
            type="number"
            id="pf_trajanje_minuta"
            name="pf_trajanje_minuta"
            value="<?php echo esc_attr( $trajanje ); ?>"
            min="1"
            max="600"
            step="1"
            placeholder="npr. 95"
            style="width: 100%;"
        />
    </p>
    <?php
}

/**
 * 4. Sigurno čuvanje polja _trajanje_minuta
 */
function pf_sacuvaj_meta_trajanje( $post_id ) {
    // Provjera da li je nonce poslat i ispravan
    if ( ! isset( $_POST['pf_trajanje_nonce'] ) || ! wp_verify_nonce( $_POST['pf_trajanje_nonce'], 'pf_sacuvaj_trajanje_akcija' ) ) {
        return;
    }

    // Preskoči automatsko čuvanje (autosave)
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    // Provjera da li korisnik ima dozvolu za uređivanje ovog filma
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    // Sanitizacija i čuvanje vrijednosti
    if ( isset( $_POST['pf_trajanje_minuta'] ) ) {
        $trajanje_raw = trim( wp_unslash( $_POST['pf_trajanje_minuta'] ) );

        if ( $trajanje_raw === '' ) {
            delete_post_meta( $post_id, '_trajanje_minuta' );
        } else {
            $trajanje_cisto = absint( $trajanje_raw );
            if ( $trajanje_cisto > 0 ) {
                update_post_meta( $post_id, '_trajanje_minuta', $trajanje_cisto );
            } else {
                delete_post_meta( $post_id, '_trajanje_minuta' );
            }
        }
    }
}
add_action( 'save_post_film', 'pf_sacuvaj_meta_trajanje' );

/**
 * 5. Osvježavanje permalinkova pri aktivaciji i deaktivaciji plugina
 */
function pf_aktivacija_plugina() {
    pf_registruj_cpt_filmovi();
    pf_registruj_taksonomiju_zanr();
    flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'pf_aktivacija_plugina' );

function pf_deaktivacija_plugina() {
    flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'pf_deaktivacija_plugina' );


/**
 * 6. Osnovni stil za plakate filmova (da ne budu preveliki)
 */
function pf_stilovi_za_filmove() {
    if ( is_post_type_archive( 'film' ) || is_singular( 'film' ) || is_tax( 'zanr' ) ) {
        echo '<style>
            .post-type-archive-film img.wp-post-image,
            .single-film img.wp-post-image,
            .tax-zanr img.wp-post-image {
                max-width: 260px !important;
                width: 100% !important;
                height: auto !important;
                display: block;
                margin-bottom: 15px;
                border-radius: 6px;
            }
        </style>';
    }
}
add_action( 'wp_head', 'pf_stilovi_za_filmove' );