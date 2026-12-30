<?php
/**
 * Početna strana bloga i rezervni šablon: postovi kao kartice.
 *
 * @package ajsab-tema-ai
 */

get_header();
?>

<?php if ( is_home() && ! is_front_page() ) : ?>
	<h1 class="naslov-arhive"><?php single_post_title(); ?></h1>
<?php endif; ?>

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
		<p><?php esc_html_e( 'Još nema objavljenih postova.', 'ajsab-tema-ai' ); ?></p>
	</div>
<?php endif; ?>

<?php
get_footer();
