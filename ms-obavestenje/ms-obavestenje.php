<?php
/**
 * Plugin Name: MS Obaveštenje
 * Description: Stranica Podešavanja → MS Obavještenje sa naslovom i porukom, i shortcode [ms_obavestenje] za prikaz na sajtu.
 * Version:     1.0.0
 * Author:      Edina
 * License:     GPL2
 * Text Domain: ms-obavestenje
 */

// Zaštita: fajl ne sme da se pokrene direktno, nego samo kroz WordPress.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* =========================================================
 * 1. STRANICA S PODEŠAVANJIMA (meni u administraciji)
 * ========================================================= */

/**
 * Dodaje stavku Podešavanja → MS Obavještenje.
 */
function ms_obavestenje_dodaj_stranicu() {
    add_options_page(
        'MS Obavještenje',             // Naslov u kartici browsera
        'MS Obavještenje',             // Naziv u meniju
        'manage_options',              // Ko sme da vidi stranicu
        'ms-obavestenje',              // Slug stranice
        'ms_obavestenje_prikazi_stranicu' // Funkcija koja crta stranicu
    );
}
add_action( 'admin_menu', 'ms_obavestenje_dodaj_stranicu' );

/**
 * Crta formu na stranici s podešavanjima.
 */
function ms_obavestenje_prikazi_stranicu() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    ?>
    <div class="wrap">
        <h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

        <form action="options.php" method="post">
            <?php
            // Skrivena polja: grupa postavki, nonce zaštita i povratna adresa.
            settings_fields( 'ms_obavestenje_grupa' );

            // Sekcije i polja registrovani za ovu stranicu.
            do_settings_sections( 'ms-obavestenje' );

            submit_button( 'Sačuvaj promene' );
            ?>
        </form>
    </div>
    <?php
}

/* =========================================================
 * 2. REGISTRACIJA I ČUVANJE VREDNOSTI (Settings API)
 * ========================================================= */

/**
 * Registruje postavke, sekciju i polja.
 */
function ms_obavestenje_registruj_postavke() {

    // Naslov: jedan red teksta, bez HTML-a.
    register_setting(
        'ms_obavestenje_grupa',
        'ms_obavestenje_naslov',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default'           => '',
        )
    );

    // Poruka: više redova teksta, bez HTML-a, prelomi redova ostaju.
    register_setting(
        'ms_obavestenje_grupa',
        'ms_obavestenje_poruka',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_textarea_field',
            'default'           => '',
        )
    );

    add_settings_section(
        'ms_obavestenje_sekcija',
        'Sadržaj obaveštenja',
        'ms_obavestenje_opis_sekcije',
        'ms-obavestenje'
    );

    add_settings_field(
        'ms_obavestenje_naslov',
        'Naslov',
        'ms_obavestenje_polje_naslov',
        'ms-obavestenje',
        'ms_obavestenje_sekcija',
        array( 'label_for' => 'ms_obavestenje_naslov' )
    );

    add_settings_field(
        'ms_obavestenje_poruka',
        'Poruka',
        'ms_obavestenje_polje_poruka',
        'ms-obavestenje',
        'ms_obavestenje_sekcija',
        array( 'label_for' => 'ms_obavestenje_poruka' )
    );
}
add_action( 'admin_init', 'ms_obavestenje_registruj_postavke' );

/**
 * Kratak opis ispod naslova sekcije.
 */
function ms_obavestenje_opis_sekcije() {
    echo '<p>' . esc_html( 'Obaveštenje se prikazuje na stranici na kojoj je shortcode [ms_obavestenje].' ) . '</p>';
}

/**
 * Polje za naslov.
 */
function ms_obavestenje_polje_naslov() {
    $naslov = get_option( 'ms_obavestenje_naslov', '' );
    ?>
    <input type="text"
           id="ms_obavestenje_naslov"
           name="ms_obavestenje_naslov"
           value="<?php echo esc_attr( $naslov ); ?>"
           class="regular-text">
    <?php
}

/**
 * Polje za poruku.
 */
function ms_obavestenje_polje_poruka() {
    $poruka = get_option( 'ms_obavestenje_poruka', '' );
    ?>
    <textarea id="ms_obavestenje_poruka"
              name="ms_obavestenje_poruka"
              rows="5"
              class="large-text"><?php echo esc_textarea( $poruka ); ?></textarea>
    <p class="description">Ako je poruka prazna, obaveštenje se ne prikazuje.</p>
    <?php
}

/* =========================================================
 * 3. PRIKAZ NA JAVNOJ STRANICI (shortcode)
 * ========================================================= */

/**
 * Sadržaj shortcode-a [ms_obavestenje].
 *
 * @return string HTML obaveštenja ili prazan string.
 */
function ms_obavestenje_shortcode() {
    $naslov = trim( (string) get_option( 'ms_obavestenje_naslov', '' ) );
    $poruka = trim( (string) get_option( 'ms_obavestenje_poruka', '' ) );

    // Prazna poruka znači da nema šta da se prikaže.
    if ( '' === $poruka ) {
        return '';
    }

    $html = '<div class="ms-obavestenje" role="note">';

    if ( '' !== $naslov ) {
        $html .= '<h3 class="ms-obavestenje-naslov">' . esc_html( $naslov ) . '</h3>';
    }

    // Prvo esc_html, pa nl2br: prelomi redova postaju <br>, a HTML iz poruke ostaje običan tekst.
    $html .= '<p class="ms-obavestenje-poruka">' . nl2br( esc_html( $poruka ) ) . '</p>';
    $html .= '</div>';

    return $html;
}

/**
 * Registracija shortcode-a.
 */
function ms_obavestenje_registruj_shortcode() {
    add_shortcode( 'ms_obavestenje', 'ms_obavestenje_shortcode' );
}
add_action( 'init', 'ms_obavestenje_registruj_shortcode' );