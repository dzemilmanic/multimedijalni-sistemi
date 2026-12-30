<?php
/**
 * Strana nije pronađena.
 *
 * @package ajsab-tema-ai
 */

get_header();
?>

<div class="jedan-post">
	<div class="clanak">
		<h1 class="clanak-naslov"><?php esc_html_e( 'Stranica nije pronađena', 'ajsab-tema-ai' ); ?></h1>
		<p><?php esc_html_e( 'Ova stranica ne postoji. Probaj pretragu ili se vrati na početnu.', 'ajsab-tema-ai' ); ?></p>
		<?php get_search_form(); ?>
		<a class="dugme" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Početna strana', 'ajsab-tema-ai' ); ?></a>
	</div>
</div>

<?php
get_footer();
