<?php
/**
 * Plugin Name: MS Pozdravna poruka
 * Description: Prikazuje pozdravnu poruku pomoću shortcode-a [ms_poruka].
 * Version:     1.0.0
 * Author:      Tvoje Ime
 * License:     GPL2
 * Text Domain: ms-poruka
 */

// Zaštita: fajl ne sme da se pokrene direktno, nego samo kroz WordPress.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Funkcija koja pravi sadržaj shortcode-a.
 * Vraća HTML kao string. Ne ispisuje ga.
 */
function ms_poruka_shortcode() {
    $poruka = 'Dobro došli na vežbe iz Multimedijalnih sistema!';

    return '<p class="ms-poruka">' . esc_html( $poruka ) . '</p>';
}

/**
 * Registracija shortcode-a kada se WordPress učita.
 */
function ms_poruka_registruj_shortcode() {
    add_shortcode( 'ms_poruka', 'ms_poruka_shortcode' );
}
add_action( 'init', 'ms_poruka_registruj_shortcode' );