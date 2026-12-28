<?php
/**
 * Plugin Name: MS Najnovije objave
 * Description: Prikazuje listu najnovijih objava pomoću shortcode-a [ms_najnovije broj="3"].
 * Version: 1.0.0
 * Author: Ajsa
 * License: GPL-2.0-or-later
 */

// Zabrana direktnog otvaranja fajla u browseru.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function ms_najnovije_prikazi( $atts ) {
    // 1. Čitanje atributa; ako "broj" nije naveden, koristi se 3.
    $atts = shortcode_atts(
        array( 'broj' => 3 ),
        $atts,
        'ms_najnovije'
    );

    // 2. Provjera: cijeli broj od 1 do 10, u suprotnom 3.
    $broj = filter_var(
        $atts['broj'],
        FILTER_VALIDATE_INT,
        array(
            'options' => array(
                'default'   => 3,
                'min_range' => 1,
                'max_range' => 10,
            ),
        )
    );

    // 3. Upit u bazu.
    $upit = new WP_Query(
        array(
            'post_type'           => 'post',
            'post_status'         => 'publish',
            'posts_per_page'      => $broj,
            'orderby'             => 'date',
            'order'               => 'DESC',
            'ignore_sticky_posts' => true,
            'no_found_rows'       => true,
        )
    );

    // 4. Poruka ako nema objava.
    if ( ! $upit->have_posts() ) {
        return '<p class="ms-najnovije-prazno">Trenutno nema objavljenih objava.</p>';
    }

    // 5. Pravljenje liste.
    $html = '<ul class="ms-najnovije">';

    while ( $upit->have_posts() ) {
        $upit->the_post();

        $naslov = get_the_title();
        if ( '' === $naslov ) {
            $naslov = '(Bez naslova)';
        }

        $html .= '<li><a href="' . esc_url( get_permalink() ) . '">' . esc_html( $naslov ) . '</a></li>';
    }

    $html .= '</ul>';

    // 6. Vraćanje prethodnog stanja objave.
    wp_reset_postdata();

    return $html;
}

add_shortcode( 'ms_najnovije', 'ms_najnovije_prikazi' );
