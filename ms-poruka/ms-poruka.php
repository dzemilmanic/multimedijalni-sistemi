<?php
/**
 * Plugin Name: MS pozdravna poruka
 * Description: Prikazuje pozdravnu poruku pomoću shortcode-a [ms_poruka].
 * Version: 1.0
 * Author: Mirela
 */

// Zaštita: fajl ne sme da se pokrene direktno, samo kroz WordPress.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Funkcija koja pravi sadržaj shortcode-a.
function ms_poruka_shortcode() {
	return '<p class="ms-poruka">Dobro dosli na vezbe iz Multimedijalnih sistema!</p>';
}

// Registracija shortcode-a [ms_poruka].
add_shortcode( 'ms_poruka', 'ms_poruka_shortcode' );