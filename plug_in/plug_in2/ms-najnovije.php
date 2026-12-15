<?php
/**
 * Plugin Name: MS Najnovije objave
 * Description: Prikazuje listu najnovijih objava pomoću shortcode-a [ms_najnovije broj="3"].
 * Version:     1.0.0
 * Author:      Vaše Ime
 * License:     GPL-2.0+
 * Text Domain: ms-najnovije
 * Update URI:  false
 */

// Sprečava direktan pristup fajlu.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Funkcija koja se poziva kada WordPress naiđe na [ms_najnovije].
 *
 * @param array $atts Atributi iz shortcode-a (npr. broj="2").
 * @return string HTML koji se prikazuje na mjestu shortcode-a.
 */
function msn_prikazi_najnovije( $atts ) {

	// 1) ČITANJE ATRIBUTA: ako broj nije naveden, podrazumijevana vrijednost je 3.
	$atts = shortcode_atts(
		array(
			'broj' => 3,
		),
		$atts,
		'ms_najnovije'
	);

	// Provjera: mora biti cijeli broj u rasponu 1-10, inače koristimo 3.
	$broj = 3;
	if ( is_numeric( $atts['broj'] ) && (int) $atts['broj'] == $atts['broj'] ) {
		$zadati = (int) $atts['broj'];
		if ( $zadati >= 1 && $zadati <= 10 ) {
			$broj = $zadati;
		}
	}

	// 2) UPIT: samo objavljene objave, od najnovije prema najstarijoj.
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

	// Ako nema objavljenih objava, prikaži razumljivu poruku.
	if ( ! $upit->have_posts() ) {
		wp_reset_postdata();
		return '<p class="ms-najnovije-prazno">Trenutno nema objavljenih objava.</p>';
	}

	// 3) PETLJA: za svaku objavu uzimamo naslov i link.
	$html = '<ul class="ms-najnovije">';
	while ( $upit->have_posts() ) {
		$upit->the_post();
		$html .= sprintf(
			'<li><a href="%s">%s</a></li>',
			esc_url( get_permalink() ),      // link do pune objave
			esc_html( get_the_title() )      // naslov, bezbjedno za ispis
		);
	}
	$html .= '</ul>';

	// Vraćamo prethodno stanje objave (da ne poremetimo ostatak stranice).
	wp_reset_postdata();

	return $html;
}

/**
 * Registracija shortcode-a [ms_najnovije].
 */
function msn_registruj_shortcode() {
	add_shortcode( 'ms_najnovije', 'msn_prikazi_najnovije' );
}
add_action( 'init', 'msn_registruj_shortcode' );
