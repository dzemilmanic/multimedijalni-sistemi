<?php
/**
 * Plugin Name: MS Najnovije objave
 * Description: Prikazuje listu najnovijih objavljenih objava pomoću shortcode-a [ms_najnovije broj="3"].
 * Version: 1.0.0
 * Author: Tvoje Ime
 * Text Domain: ms-najnovije
 */

// Sigurnosna zaštita: sprečava direktno otvaranje fajla u pregledaču.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function ms_najnovije_prikazi( $atts ) {

    // 1) Čitanje atributa: shortcode_atts spaja ono što je korisnik upisao
    //    sa podrazumijevanim vrijednostima (broj = 3).
    $atts = shortcode_atts(
        array( 'broj' => 3 ),
        $atts,
        'ms_najnovije'
    );

    // 2) Provjera: prihvata se samo cijeli broj od 1 do 10, inače ostaje 3.
    $broj       = 3;
    $vrijednost = trim( (string) $atts['broj'] );
    if ( ctype_digit( $vrijednost ) ) {
        $n = (int) $vrijednost;
        if ( $n >= 1 && $n <= 10 ) {
            $broj = $n;
        }
    }

    // 3) Upit: samo objavljene objave, od najnovije prema najstarijoj.
    $upit = new WP_Query( array(
        'post_type'           => 'post',
        'post_status'         => 'publish',
        'posts_per_page'      => $broj,
        'orderby'             => 'date',
        'order'               => 'DESC',
        'ignore_sticky_posts' => true,
        'no_found_rows'       => true,
    ) );

    // 4) Nema objavljenih objava: vrati razumljivu poruku.
    if ( ! $upit->have_posts() ) {
        wp_reset_postdata();
        return '<p>' . esc_html( 'Trenutno nema objavljenih objava.' ) . '</p>';
    }

    // 5) Petlja: za svaku objavu pravi se stavka liste sa linkom.
    $html = '<ul class="ms-najnovije">';
    while ( $upit->have_posts() ) {
        $upit->the_post();

        $naslov = get_the_title();
        if ( '' === $naslov ) {
            $naslov = '(bez naslova)';
        }

        $html .= '<li><a href="' . esc_url( get_permalink() ) . '">'
              . esc_html( $naslov ) . '</a></li>';
    }
    $html .= '</ul>';

    // 6) Vraćanje globalne objave u stanje prije upita.
    wp_reset_postdata();

    return $html;
}

// Registracija shortcode-a [ms_najnovije].
add_shortcode( 'ms_najnovije', 'ms_najnovije_prikazi' );