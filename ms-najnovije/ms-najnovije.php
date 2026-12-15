<?php
/**
 * Plugin Name: MS Najnovije objave
 * Description: Prikazuje listu najnovijih objavljenih objava pomoću shortcode-a [ms_najnovije broj="3"].
 * Version:     1.0.0
 * Author:      Edina
 * License:     GPL2
 * Text Domain: ms-najnovije
 */

// Zaštita: fajl ne sme da se pokrene direktno, nego samo kroz WordPress.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Funkcija koja pravi sadržaj shortcode-a [ms_najnovije].
 *
 * @param array|string $atts Atributi iz shortcode-a.
 * @return string HTML koji zamenjuje shortcode na stranici.
 */
function ms_najnovije_shortcode( $atts ) {

    // 1. Čitanje atributa, sa podrazumevanom vrednošću 3.
    $atts = shortcode_atts(
        array(
            'broj' => 3,
        ),
        $atts,
        'ms_najnovije'
    );

    // 2. Provera: samo ceo broj od 1 do 10. Sve ostalo postaje 3.
    $broj = filter_var(
        $atts['broj'],
        FILTER_VALIDATE_INT,
        array(
            'options' => array(
                'min_range' => 1,
                'max_range' => 10,
                'default'   => 3,
            ),
        )
    );

    // 3. Upit: samo objavljene objave, od najnovije prema najstarijoj.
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

    // 4. Ako nema objava, vraća se poruka.
    if ( ! $upit->have_posts() ) {
        return '<p class="ms-najnovije-prazno">' . esc_html( 'Trenutno nema objavljenih objava.' ) . '</p>';
    }

    // 5. Pravljenje liste naslova sa linkovima.
    $html = '<ul class="ms-najnovije">';

    while ( $upit->have_posts() ) {
        $upit->the_post();

        $naslov = get_the_title();
        if ( '' === $naslov ) {
            $naslov = '(bez naslova)';
        }

        $html .= '<li><a href="' . esc_url( get_permalink() ) . '">' . esc_html( $naslov ) . '</a></li>';
    }

    $html .= '</ul>';

    // 6. Vraćanje prethodnog stanja globalne objave.
    wp_reset_postdata();

    return $html;
}

/**
 * Registracija shortcode-a kada se WordPress učita.
 */
function ms_najnovije_registruj_shortcode() {
    add_shortcode( 'ms_najnovije', 'ms_najnovije_shortcode' );
}
add_action( 'init', 'ms_najnovije_registruj_shortcode' );