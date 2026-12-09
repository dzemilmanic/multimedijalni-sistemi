<?php
/**
 * Pojedinačni članak.
 *
 * @package Mirela_Tema_AI
 */

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part(
		'template-parts/page-header',
		null,
		array(
			'title' => esc_html( get_the_title() ),
			'meta'  => true,
		)
	);

	$mirela_sidebar = is_active_sidebar( 'sidebar-1' );
	?>
	<div class="container section-pad <?php echo $mirela_sidebar ? 'layout-sidebar' : 'container--narrow'; ?>">
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="entry-thumbnail"><?php the_post_thumbnail( 'large' ); ?></figure>
			<?php endif; ?>

			<div class="entry-content">
				<?php
				the_content();
				wp_link_pages(
					array(
						'before' => '<div class="page-links">' . esc_html__( 'Strane:', 'mirela-tema-ai' ),
						'after'  => '</div>',
					)
				);
				?>
			</div>

			<?php
			$mirela_tags = get_the_tag_list( '', '' );
			if ( $mirela_tags ) {
				echo '<div class="entry-tags">' . $mirela_tags . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}

			the_post_navigation(
				array(
					'prev_text' => '<span class="nav-label">' . esc_html__( 'Prethodni članak', 'mirela-tema-ai' ) . '</span><span class="nav-title">%title</span>',
					'next_text' => '<span class="nav-label">' . esc_html__( 'Sledeći članak', 'mirela-tema-ai' ) . '</span><span class="nav-title">%title</span>',
				)
			);

			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</article>

		<?php if ( $mirela_sidebar ) : ?>
			<aside class="sidebar" aria-label="<?php esc_attr_e( 'Bočna traka', 'mirela-tema-ai' ); ?>">
				<?php dynamic_sidebar( 'sidebar-1' ); ?>
			</aside>
		<?php endif; ?>
	</div>
	<?php
endwhile;

get_footer();
