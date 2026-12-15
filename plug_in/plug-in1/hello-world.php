<?php
/**
 * Plugin Name: Hello World
 * Plugin URI:  https://example.com/
 * Description: Jednostavan plugin koji prikazuje poruku pomoću shortcode-a [hello_world].
 * Version:     1.0.0
 * Author:      Vaše Ime
 * License:     GPL-2.0+
 * Text Domain: hello-world
 */

// Sprečava direktan pristup fajlu.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Funkcija koja vraća poruku kada se koristi shortcode.
 */
function hw_prikazi_poruku() {
	return '<p class="hello-world-poruka">Zdravo! Ovo je moj prvi WordPress plugin!</p>';
}

/**
 * Registrujemo shortcode [hello_world].
 */
function hw_registruj_shortcode() {
	add_shortcode( 'hello_world', 'hw_prikazi_poruku' );
}
add_action( 'init', 'hw_registruj_shortcode' );
