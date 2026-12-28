<?php
/**
 * Plugin Name: MS Obavještenje
 * Description: Prikazuje obavještenje iz podešavanja pomoću shortcode-a [ms_obavjestenje].
 * Version: 1.0.0
 * Author: Ajsa
 * License: GPL-2.0-or-later
 */

// Zabrana direktnog otvaranja fajla u browseru.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// 1. Registracija postavki i obrada pri unosu.
function ms_obavjestenje_registruj_postavke() {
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
add_action( 'admin_init', 'ms_obavjestenje_registruj_postavke' );

// 2. Dodavanje stranice u meni Podešavanja.
function ms_obavjestenje_dodaj_stranicu() {
    add_options_page(
        'MS Obavještenje',
        'MS Obavještenje',
        'manage_options',
        'ms-obavjestenje',
        'ms_obavjestenje_prikazi_stranicu'
    );
}
add_action( 'admin_menu', 'ms_obavjestenje_dodaj_stranicu' );

// 3. Sadržaj stranice s podešavanjima.
function ms_obavjestenje_prikazi_stranicu() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $naslov = get_option( 'ms_obavjestenje_naslov', '' );
    $poruka = get_option( 'ms_obavjestenje_poruka', '' );
    ?>
    <div class="wrap">
        <h1>MS Obavještenje</h1>

        <form action="options.php" method="post">
            <?php settings_fields( 'ms_obavjestenje_grupa' ); ?>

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
                            class="regular-text"
                            value="<?php echo esc_attr( $naslov ); ?>"
                        >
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
                            class="large-text"
                            rows="5"
                        ><?php echo esc_textarea( $poruka ); ?></textarea>
                        <p class="description">Ako je poruka prazna, obavještenje se ne prikazuje.</p>
                    </td>
                </tr>
            </table>

            <?php submit_button( 'Sačuvaj' ); ?>
        </form>
    </div>
    <?php
}

// 4. Prikaz obavještenja na javnoj stranici.
function ms_obavjestenje_shortcode() {
    $naslov = get_option( 'ms_obavjestenje_naslov', '' );
    $poruka = get_option( 'ms_obavjestenje_poruka', '' );

    if ( '' === trim( $poruka ) ) {
        return '';
    }

    $html = '<div class="ms-obavjestenje" style="padding:16px;border:1px solid #2271b1;background:#f0f6fc;color:#1d2327;">';

    if ( '' !== $naslov ) {
        $html .= '<p><strong>' . esc_html( $naslov ) . '</strong></p>';
    }

    $html .= '<p>' . nl2br( esc_html( $poruka ) ) . '</p>';
    $html .= '</div>';

    return $html;
}
add_shortcode( 'ms_obavjestenje', 'ms_obavjestenje_shortcode' );
