<?php
/**
 * Najnoviji članci sa bloga, kao kartice.
 *
 * @package Mirela_Tema_AI
 */

$mirela_posts = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => max( 1, absint( mirela_mod( 'posts_count' ) ) ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
?>
<section class="latest-posts">
	<?php mirela_section_heading( mirela_mod( 'posts_subtitle' ), mirela_mod( 'posts_title' ) ); ?>

	<div class="container">
		<?php if ( $mirela_posts->have_posts() ) : ?>
			<div class="posts-grid">
				<?php
				while ( $mirela_posts->have_posts() ) {
					$mirela_posts->the_post();
					get_template_part( 'template-parts/content', 'card' );
				}
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<p class="no-posts"><?php esc_html_e( 'Još nema objavljenih članaka.', 'mirela-tema-ai' ); ?></p>
		<?php endif; ?>
	</div>
</section>
