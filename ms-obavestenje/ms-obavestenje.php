<?php
/**
 * Plugin Name: MS Obavjestenje
 * Description: Dodaje stranicu za podesavanja obavjestenja i shortcode [ms_obavjestenje] za prikaz na sajtu.
 * Version: 1.0
 * Author: Munevera
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Sprecava direktan pristup fajlu
}

/**
 * 1. Dodavanje stranice u meni: Podesavanja -> MS Obavjestenje
 */
function ms_obavjestenje_dodaj_meni() {
    add_options_page(
        'MS Obavjestenje',          // Naslov stranice (title tag)
        'MS Obavjestenje',          // Naziv u meniju Podesavanja
        'manage_options',           // Pravo pristupa (samo administratori)
        'ms-obavjestenje',          // Jedinstveni slug stranice
        'ms_obavjestenje_stranica'  // Funkcija koja iscrtava HTML forme
    );
}
add_action( 'admin_menu', 'ms_obavjestenje_dodaj_meni' );

/**
 * 2. Registracija podesavanja i sanitizacija pri unosu (Settings API)
 */
function ms_obavjestenje_registruj_podesavanja() {
    register_setting(
        'ms_obavjestenje_grupa',
        'ms_obavjestenje_naslov',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default'           => '',
        )
    );

    register_setting(
        'ms_obavjestenje_grupa',
        'ms_obavjestenje_poruka',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_textarea_field',
            'default'           => '',
        )
    );
}
add_action( 'admin_init', 'ms_obavjestenje_registruj_podesavanja' );

/**
 * 3. Prikaz forme na stranici Podesavanja -> MS Obavjestenje
 */
function ms_obavjestenje_stranica() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $naslov = get_option( 'ms_obavjestenje_naslov', '' );
    $poruka = get_option( 'ms_obavjestenje_poruka', '' );
    ?>
    <div class="wrap">
        <h1>MS Obavjestenje</h1>
        <form method="post" action="options.php">
            <?php
            // Generise sigurnosna skrivena polja (nonce, option_page, action)
            settings_fields( 'ms_obavjestenje_grupa' );
            ?>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row">
                        <label for="ms_obavjestenje_naslov">Naslov</label>
                    </th>
                    <td>
                        <input
                            type="text"
                            id="ms_obavjestenje_naslov"
                            name="ms_obavjestenje_naslov"
                            value="<?php echo esc_attr( $naslov ); ?>"
                            class="regular-text"
                        />
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="ms_obavjestenje_poruka">Poruka</label>
                    </th>
                    <td>
                        <textarea
                            id="ms_obavjestenje_poruka"
                            name="ms_obavjestenje_poruka"
                            rows="5"
                            class="large-text"
                        ><?php echo esc_textarea( $poruka ); ?></textarea>
                    </td>
                </tr>
            </table>
            <?php submit_button( 'Sacuvaj podesavanja' ); ?>
        </form>
    </div>
    <?php
}

/**
 * 4. Shortcode [ms_obavjestenje] za prikaz obavjestenja na javnoj stranici
 */
function ms_obavjestenje_shortcode() {
    $naslov = get_option( 'ms_obavjestenje_naslov', '' );
    $poruka = get_option( 'ms_obavjestenje_poruka', '' );

    // Ako je poruka prazna (ili sadrzi samo razmake), ne prikazuj nista
    if ( trim( $poruka ) === '' ) {
        return '';
    }

    $output = '<div class="ms-obavjestenje-box" style="padding: 15px 20px; margin: 15px 0; border-left: 4px solid #2271b1; background-color: #f0f6fc;">';

    if ( trim( $naslov ) !== '' ) {
        $output .= '<h3 style="margin-top: 0; margin-bottom: 8px;">' . esc_html( $naslov ) . '</h3>';
    }

    $output .= '<p style="margin: 0;">' . nl2br( esc_html( $poruka ) ) . '</p>';
    $output .= '</div>';

    return $output;
}
add_shortcode( 'ms_obavjestenje', 'ms_obavjestenje_shortcode' );