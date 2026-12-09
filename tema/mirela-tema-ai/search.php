<?php
/**
 * Rezultati pretrage.
 *
 * @package Mirela_Tema_AI
 */

get_header();

get_template_part(
	'template-parts/page-header',
	null,
	array(
		/* translators: %s: pojam pretrage */
		'title' => sprintf( esc_html__( 'Rezultati pretrage: %s', 'mirela-tema-ai' ), '<span>' . esc_html( get_search_query() ) . '</span>' ),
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
