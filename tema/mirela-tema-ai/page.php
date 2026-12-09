<?php
/**
 * Obična stranica.
 *
 * @package Mirela_Tema_AI
 */

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part( 'template-parts/page-header', null, array( 'title' => esc_html( get_the_title() ) ) );
	?>
	<div class="container container--narrow section-pad">
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="entry-thumbnail"><?php the_post_thumbnail( 'large' ); ?></figure>
			<?php endif; ?>

			<div class="entry-content">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>

			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</article>
	</div>
	<?php
endwhile;

get_footer();
