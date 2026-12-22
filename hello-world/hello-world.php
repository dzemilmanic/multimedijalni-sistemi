<?php
/**
 * Plugin Name: Hello World
 * Description: Jednostavan WordPress plugin koji prikazuje poruku pomocu shortcode-a [hello_world].
 * Version: 1.0
 * Author: Munevera
 */

// Sprecava direktan pristup fajlu van WordPress-a
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Funkcija koja vraca tekst poruke
function hello_world_poruka() {
	return '<p>Zdravo! Ovo je moj prvi WordPress plugin!</p>';
}

// Registracija shortcode-a [hello_world]
add_shortcode( 'hello_world', 'hello_world_poruka' );