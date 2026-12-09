<?php
/**
 * Arhive: kategorije, oznake, autor, datum.
 *
 * @package Mirela_Tema_AI
 */

get_header();

get_template_part(
	'template-parts/page-header',
	null,
	array(
		'title'       => get_the_archive_title(),
		'description' => get_the_archive_description(),
	)
);
?>
<div class="container section-pad">
	<?php if ( have_posts() ) : ?>
		<div class="posts-grid">
			<?php
			while ( have_posts() ) {
				the_post();
				get_template_part( 'template-parts/content', 'card' );
			}
			?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/content', 'none' ); ?>
	<?php endif; ?>
</div>
<?php
get_footer();
