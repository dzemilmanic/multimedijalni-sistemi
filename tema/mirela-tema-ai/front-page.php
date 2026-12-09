<?php
/**
 * Početna strana: glavni baner, sadržaj stranice, poziv na akciju, najnoviji članci.
 * Svaka sekcija se uključuje/isključuje u Customizeru.
 *
 * @package Mirela_Tema_AI
 */

get_header();

if ( mirela_mod( 'show_hero' ) ) {
	get_template_part( 'template-parts/front/hero' );
}

// Ako je kao početna izabrana statična stranica, prikaži i njen sadržaj.
if ( is_page() ) {
	while ( have_posts() ) {
		the_post();
		if ( '' !== trim( get_the_content() ) ) {
			echo '<section class="front-content"><div class="container container--narrow entry-content">';
			the_content();
			echo '</div></section>';
		}
	}
}

if ( mirela_mod( 'show_cta' ) ) {
	get_template_part( 'template-parts/front/cta' );
}

if ( mirela_mod( 'show_posts' ) ) {
	get_template_part( 'template-parts/front/latest-posts' );
}

get_footer();
