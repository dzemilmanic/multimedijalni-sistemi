<?php
/**
 * Rezultati pretrage.
 *
 * @package ajsab-tema-ai
 */

get_header();
?>

<h1 class="naslov-arhive">
	<?php
	/* translators: %s: pojam pretrage */
	printf( esc_html__( 'Rezultati pretrage za: %s', 'ajsab-tema-ai' ), '<span>' . esc_html( get_search_query() ) . '</span>' );
	?>
</h1>

<?php get_search_form(); ?>

<?php if ( have_posts() ) : ?>
	<div class="mreza-postova">
		<?php
		while ( have_posts() ) :
			the_post();
			ajsab_kartica();
		endwhile;
		?>
	</div>

	<?php the_posts_pagination(); ?>
<?php else : ?>
	<div class="nema-postova">
		<p><?php esc_html_e( 'Ništa nije pronađeno. Probaj sa drugim pojmom.', 'ajsab-tema-ai' ); ?></p>
	</div>
<?php endif; ?>

<?php
get_footer();
