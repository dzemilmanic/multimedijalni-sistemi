<?php
/**
 * Plugin Name: MS Najnovije objave
 * Description: Prikazuje listu najnovijih objava pomocu shortcode-a [ms_najnovije broj="3"].
 * Version: 1.0.0
 * Author: Mirela
 */

// Zabrana direktnog otvaranja fajla mimo WordPress-a.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ms_najnovije_prikazi( $atts ) {
	// 1. Citanje atributa. Ako broj nije naveden, koristi se 3.
	$atts = shortcode_atts( array( 'broj' => '3' ), $atts, 'ms_najnovije' );
	$broj = trim( $atts['broj'] );

	// 2. Provera: samo ceo broj od 1 do 10, u suprotnom 3.
	if ( ! ctype_digit( $broj ) || (int) $broj < 1 || (int) $broj > 10 ) {
		$broj = 3;
	}

	// 3. Upit: najnovije objavljene objave.
	$upit = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => (int) $broj,
			'orderby'             => 'date',
			'order'               => 'DESC',
			'ignore_sticky_posts' => true,
		)
	);

	// 4. Ako nema objava, vraca se poruka.
	if ( ! $upit->have_posts() ) {
		return '<p class="ms-najnovije-prazno">Trenutno nema objava.</p>';
	}

	// 5. Pravljenje liste naslova sa linkovima.
	$html = '<ul class="ms-najnovije">';

	while ( $upit->have_posts() ) {
		$upit->the_post();
		$html .= '<li><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></li>';
	}

	$html .= '</ul>';

	// 6. Vracanje podataka o glavnoj stranici posle naseg upita.
	wp_reset_postdata();

	return $html;
}

// Povezivanje shortcode-a [ms_najnovije] sa funkcijom iznad.
add_shortcode( 'ms_najnovije', 'ms_najnovije_prikazi' );