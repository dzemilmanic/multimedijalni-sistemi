<?php
/**
 * Plugin Name: MS Najnovije objave
 * Description: Prikazuje listu najnovijih objavljenih objava pomoću shortcode-a [ms_najnovije broj="3"].
 * Version: 1.0
 * Author: Munevera
 */

// Sprečavanje direktnog pristupa fajlu izvan WordPress-a
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Funkcija koja obrađuje shortcode [ms_najnovije]
 */
function ms_najnovije_shortcode( $atts ) {
    // 1. Čitanje atributa i postavljanje podrazumijevane vrijednosti
    $atts = shortcode_atts(
        array(
            'broj' => 3,
        ),
        $atts,
        'ms_najnovije'
    );

    // Validacija: provjera da li je unijet cijeli broj u rasponu od 1 do 10
    $broj = filter_var( $atts['broj'], FILTER_VALIDATE_INT );
    if ( false === $broj || $broj < 1 || $broj > 10 ) {
        $broj = 3;
    }

    // 2. Definisanje argumenata i izvršavanje WP_Query upita
    $args = array(
        'post_type'           => 'post',
        'post_status'         => 'publish',
        'posts_per_page'      => $broj,
        'orderby'             => 'date',
        'order'               => 'DESC',
        'ignore_sticky_posts' => true,
    );

    $upit = new WP_Query( $args );

    // Provjera da li ima objavljenih objava
    if ( ! $upit->have_posts() ) {
        return '<p class="ms-najnovije-prazno">' . esc_html( 'Trenutno nema objavljenih objava.' ) . '</p>';
    }

    // 3. Kreiranje HTML liste naslova s linkovima
    $output = '<ul class="ms-najnovije-lista">';

    while ( $upit->have_posts() ) {
        $upit->the_post();

        $naslov = get_the_title();
        $link   = get_permalink();

        $output .= '<li>';
        $output .= '<a href="' . esc_url( $link ) . '">' . esc_html( $naslov ) . '</a>';
        $output .= '</li>';
    }

    $output .= '</ul>';

    // 4. Vraćanje globalnog stanja objave na originalnu stranicu
    wp_reset_postdata();

    return $output;
}

// Registracija shortcode-a
add_shortcode( 'ms_najnovije', 'ms_najnovije_shortcode' );