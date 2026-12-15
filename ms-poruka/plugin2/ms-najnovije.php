<?php
/**
 * Plugin Name: MS Najnovije objave
 * Description: Shortcode [ms_najnovije broj="3"] prikazuje listu najnovijih objavljenih objava.
 * Version:     1.0
 * Author:      Student
 * License:     GPL2
 * Text Domain: ms-najnovije
 */

// Zaštita: fajl se ne smije pokretati direktno, nego samo kroz WordPress.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Funkcija za shortcode [ms_najnovije broj="3"].
 *
 * @param array|string $atts Atributi napisani u shortcode-u.
 * @return string HTML koji WordPress ubacuje na mjesto shortcode-a.
 */
function ms_najnovije_prikaz( $atts ) {

	// 1. Čitanje atributa: ako "broj" nije zadat, uzima se 3.
	$atts = shortcode_atts(
		array(
			'broj' => 3,
		),
		$atts,
		'ms_najnovije'
	);

	// 2. Provjera: mora biti cijeli broj od 1 do 10, inače se koristi 3.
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

	// 3. Upit: samo objavljene objave, od najnovije prema najstarijoj.
	$upit = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => $broj,
			'orderby'             => 'date',
			'order'               => 'DESC',
			'ignore_sticky_posts' => true, // "zakačene" objave ne remete redoslijed i broj
			'no_found_rows'       => true, // ne treba paginacija, upit je brži
		)
	);

	// 4. Ako nema objava, vraća se razumljiva poruka.
	if ( ! $upit->have_posts() ) {
		return '<p class="ms-najnovije-prazno">' . esc_html__( 'Trenutno nema objavljenih objava.', 'ms-najnovije' ) . '</p>';
	}

	// 5. Pravljenje liste naslova s linkovima.
	$html = '<ul class="ms-najnovije">';

	while ( $upit->have_posts() ) {
		$upit->the_post(); // postavlja trenutnu objavu u petlji

		$naslov = get_the_title();
		if ( '' === $naslov ) {
			$naslov = __( '(bez naslova)', 'ms-najnovije' );
		}

		$html .= sprintf(
			'<li><a href="%s">%s</a></li>',
			esc_url( get_permalink() ),
			esc_html( $naslov )
		);
	}

	$html .= '</ul>';

	// 6. Vraćanje prethodnog stanja globalne objave ($post).
	wp_reset_postdata();

	return $html;
}

// Registracija shortcode-a: [ms_najnovije] -> funkcija ms_najnovije_prikaz
add_shortcode( 'ms_najnovije', 'ms_najnovije_prikaz' );
