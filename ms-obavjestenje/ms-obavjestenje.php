<?php
/**
 * Plugin Name: MS Obavještenje
 * Description: Obavještenje koje se mijenja iz administracije. Shortcode [ms_obavjestenje].
 * Version: 1.0.0
 * Author: Mirela
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// 1. Stranica Podesavanja -> MS Obavjestenje
function ms_obavjestenje_meni() {
	add_options_page(
		'MS Obavještenje',
		'MS Obavještenje',
		'manage_options',
		'ms-obavjestenje',
		'ms_obavjestenje_stranica'
	);
}
add_action( 'admin_menu', 'ms_obavjestenje_meni' );

// 2. Registracija i cuvanje opcija (Settings API)
function ms_obavjestenje_registruj() {
	register_setting( 'ms_obavjestenje_grupa', 'ms_obavjestenje_naslov', array(
		'type'              => 'string',
		'sanitize_callback' => 'sanitize_text_field',
		'default'           => '',
	) );
	register_setting( 'ms_obavjestenje_grupa', 'ms_obavjestenje_poruka', array(
		'type'              => 'string',
		'sanitize_callback' => 'sanitize_textarea_field',
		'default'           => '',
	) );
}
add_action( 'admin_init', 'ms_obavjestenje_registruj' );

// 3. Izgled stranice sa podesavanjima
function ms_obavjestenje_stranica() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1>MS Obavještenje</h1>
		<form method="post" action="options.php">
			<?php settings_fields( 'ms_obavjestenje_grupa' ); ?>
			<table class="form-table">
				<tr>
					<th scope="row"><label for="ms_obavjestenje_naslov">Naslov</label></th>
					<td><input type="text" id="ms_obavjestenje_naslov" name="ms_obavjestenje_naslov" class="regular-text" value="<?php echo esc_attr( get_option( 'ms_obavjestenje_naslov', '' ) ); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="ms_obavjestenje_poruka">Poruka</label></th>
					<td><textarea id="ms_obavjestenje_poruka" name="ms_obavjestenje_poruka" rows="5" class="large-text"><?php echo esc_textarea( get_option( 'ms_obavjestenje_poruka', '' ) ); ?></textarea></td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

// 4. Shortcode [ms_obavjestenje] - prikaz na sajtu
function ms_obavjestenje_shortcode() {
	$naslov = get_option( 'ms_obavjestenje_naslov', '' );
	$poruka = get_option( 'ms_obavjestenje_poruka', '' );

	if ( '' === trim( $poruka ) ) {
		return '';
	}

	$html = '<div class="ms-obavjestenje" style="border-left:4px solid #d63638;padding:12px 16px;margin:16px 0;">';
	if ( '' !== trim( $naslov ) ) {
		$html .= '<strong>' . esc_html( $naslov ) . '</strong><br>';
	}
	$html .= nl2br( esc_html( $poruka ) );
	$html .= '</div>';

	return $html;
}
add_shortcode( 'ms_obavjestenje', 'ms_obavjestenje_shortcode' );