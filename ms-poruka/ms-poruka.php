<?php
/**
 * Plugin Name: MS Pozdravna poruka
 * Description: Prikazuje pozdravnu poruku pomoću shortcode-a [ms_poruka].
 * Version: 1.0.0
 * Author: Ajsa
 * License: GPL-2.0-or-later
 */

// Zabrana direktnog otvaranja fajla u browseru.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Funkcija koja pravi sadržaj shortcode-a.
function ms_poruka_prikazi() {
    return '<p class="ms-poruka">Dobro došli na vježbe iz Multimedijalnih sistema!</p>';
}

// Registracija shortcode-a [ms_poruka].
add_shortcode( 'ms_poruka', 'ms_poruka_prikazi' );
