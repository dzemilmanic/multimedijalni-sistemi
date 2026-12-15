<?php
/**
 * Plugin Name: MS Najnovije objave
 * Description: Prikazuje listu najnovijih objava pomoću shortcode-a [ms_najnovije broj="3"].
 * Version:     1.0
 * Author:      Merva Rec
 * License:     GPL2
 * Text Domain: ms-najnovije
 */

// Zaštita: fajl se ne može pokrenuti direktno, samo kroz WordPress.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Funkcija shortcode-a [ms_najnovije].
 *
 * @param array $atts Atributi iz shortcode-a, npr. broj="2".
 * @return string HTML lista naslova sa linkovima.
 */
function ms_najnovije_shortcode( $atts ) {

    // 1) ČITANJE ATRIBUTA
    // Ako atribut broj nije zadat, koristi se 3.
    $atts = shortcode_atts(
        array(
            'broj' => 3,
        ),
        $atts,
        'ms_najnovije'
    );

    // Provera: broj mora biti ceo broj od 1 do 10, inače se koristi 3.
    $broj = filter_var(
        $atts['broj'],
        FILTER_VALIDATE_INT,
        array(
            'options' => array(
                'min_range' => 1,
                'max_range' => 10,
            ),
        )
    );

    if ( false === $broj ) {
        $broj = 3;
    }

    // 2) UPIT PREMA BAZI (WP_Query)
    $upit = new WP_Query(
        array(
            'post_type'           => 'post',    // samo objave (ne stranice)
            'post_status'         => 'publish', // samo objavljene
            'posts_per_page'      => $broj,     // koliko objava
            'orderby'             => 'date',    // po datumu
            'order'               => 'DESC',    // od najnovije prema najstarijoj
            'ignore_sticky_posts' => true,      // "zakačene" objave ne remete redosled
            'no_found_rows'       => true,      // ne treba nam brojanje stranica (brže)
        )
    );

    // Ako nema objavljenih objava, vrati razumljivu poruku.
    if ( ! $upit->have_posts() ) {
        return '<p class="ms-najnovije-prazno">' . esc_html( 'Trenutno nema objavljenih objava.' ) . '</p>';
    }

    // 3) PRAVLJENJE LISTE
    $html = '<ul class="ms-najnovije">';

    while ( $upit->have_posts() ) {
        $upit->the_post(); // postavlja trenutnu objavu u petlji

        $link   = get_permalink();   // link do pune objave
        $naslov = get_the_title();   // naslov objave

        $html .= '<li><a href="' . esc_url( $link ) . '">' . esc_html( $naslov ) . '</a></li>';
    }

    $html .= '</ul>';

    // Vraćamo WordPress na objavu/stranicu na kojoj je bio pre našeg upita.
    wp_reset_postdata();

    // Vraćamo (return) HTML, a WordPress ga prikazuje na mestu shortcode-a.
    return $html;
}

// Registracija shortcode-a: [ms_najnovije] -> poziva ms_najnovije_shortcode
add_shortcode( 'ms_najnovije', 'ms_najnovije_shortcode' );
