<?php
/**
 * Plugin Name: MS Pozdravna poruka
 * Description: Prikazuje pozdravnu poruku pomoću shortcode-a [ms_poruka].
 * Version:     1.0
 * Author:      Merva Rec
 * License:     GPL2
 * Text Domain: ms-poruka
 */

// Zaštita: ako se fajl otvori direktno (van WordPress-a), prekini izvršavanje.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Funkcija koja pravi sadržaj shortcode-a.
 * Vraća (return) HTML, a ne ispisuje ga (echo).
 */
function ms_poruka_shortcode() {
    return '<p class="ms-poruka">Dobro došli</p>';
}

// Registracija shortcode-a: [ms_poruka] -> poziva funkciju ms_poruka_shortcode
add_shortcode( 'ms_poruka', 'ms_poruka_shortcode' );
