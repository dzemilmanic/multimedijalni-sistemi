<?php
/**
 * Plugin Name: MS Pozdravna poruka
 * Description: Prikazuje pozdravnu poruku pomoću shortcode-a [ms_poruka].
 * Version: 1.0.0
 * Author: Tvoje Ime
 * Text Domain: ms-poruka
 */

// Sigurnosna zaštita: sprečava direktno otvaranje fajla u pregledaču.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Funkcija koja pravi sadržaj shortcode-a.
function ms_poruka_prikazi() {
    return '<p>Dobro došli na vežbe iz Multimedijalnih sistema!</p>';
}

// Registracija shortcode-a: [ms_poruka] poziva funkciju ms_poruka_prikazi.
add_shortcode( 'ms_poruka', 'ms_poruka_prikazi' );