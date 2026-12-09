<?php
/**
 * Glavni šablon: lista članaka (blog), a i rezervni šablon za sve ostalo.
 *
 * @package Mirela_Tema_AI
 */

get_header();

if ( is_home() && ! is_front_page() ) {
	$mirela_title = single_post_title( '', false );
} else {
	$mirela_title = __( 'Blog', 'mirela-tema-ai' );
}

get_template_part( 'template-parts/page-header', null, array( 'title' => esc_html( $mirela_title ) ) );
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
		<?php
		the_posts_pagination(
			array(
				'prev_text' => __( '&larr; Novije', 'mirela-tema-ai' ),
				'next_text' => __( 'Starije &rarr;', 'mirela-tema-ai' ),
			)
		);
		?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/content', 'none' ); ?>
	<?php endif; ?>
</div>
<?php
get_footer();
