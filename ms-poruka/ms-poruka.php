<?php
/**
 * Plugin Name: MS Pozdravna poruka
 * Description: Prikazuje pozdravnu poruku pomoću shortcode-a [ms_poruka].
 * Version:     1.0
 * Author:      Student
 * License:     GPL2
 * Text Domain: ms-poruka
 */

// Zaštita: fajl se ne smije pokretati direktno, nego samo kroz WordPress.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Funkcija koja pravi HTML poruke za shortcode [ms_poruka].
 * Vraća tekst (return), a ne ispisuje ga (echo).
 */
function ms_poruka_prikaz() {
	return '<p class="ms-poruka">Dobro došli na vježbe iz Multimedijalnih sistema!</p>';
}

// Registracija shortcode-a: [ms_poruka] -> funkcija ms_poruka_prikaz
add_shortcode( 'ms_poruka', 'ms_poruka_prikaz' );
