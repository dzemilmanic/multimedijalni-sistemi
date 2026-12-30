<?php
/**
 * Arhive: kategorija, autor, datum, tag.
 *
 * @package ajsab-tema-ai
 */

get_header();
?>

<?php the_archive_title( '<h1 class="naslov-arhive">', '</h1>' ); ?>
<?php the_archive_description( '<div class="opis-arhive">', '</div>' ); ?>

<?php if ( have_posts() ) : ?>
	<div class="mreza-postova">
		<?php
		while ( have_posts() ) :
			the_post();
			ajsab_kartica();
		endwhile;
		?>
	</div>

	<?php
	the_posts_pagination(
		array(
			'prev_text' => '&larr;',
			'next_text' => '&rarr;',
		)
	);
	?>
<?php else : ?>
	<div class="nema-postova">
		<p><?php esc_html_e( 'Nema postova u ovoj arhivi.', 'ajsab-tema-ai' ); ?></p>
	</div>
<?php endif; ?>

<?php
get_footer();
