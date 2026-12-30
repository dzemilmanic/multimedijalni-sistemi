<?php
/**
 * Pojedinačni post: sadržaj, prethodni/sledeći, komentari.
 *
 * @package ajsab-tema-ai
 */

get_header();
?>

<div class="jedan-post">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'clanak' ); ?>>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="clanak-slika"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>

			<h1 class="clanak-naslov"><?php the_title(); ?></h1>

			<?php ajsab_meta( true ); ?>

			<div class="clanak-sadrzaj">
				<?php
				the_content();

				wp_link_pages(
					array(
						'before' => '<div class="strane-posta">' . esc_html__( 'Strane:', 'ajsab-tema-ai' ),
						'after'  => '</div>',
					)
				);
				?>
			</div>

			<?php
			$tagovi = get_the_tag_list( '', ', ' );
			if ( $tagovi ) :
				?>
				<div class="clanak-tagovi"><?php echo esc_html__( 'Tagovi:', 'ajsab-tema-ai' ) . ' ' . $tagovi; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<?php endif; ?>
		</article>

		<?php
		the_post_navigation(
			array(
				'prev_text' => '<span class="nav-oznaka">&larr; ' . esc_html__( 'Previous', 'ajsab-tema-ai' ) . '</span><span class="nav-naslov">%title</span>',
				'next_text' => '<span class="nav-oznaka">' . esc_html__( 'Next', 'ajsab-tema-ai' ) . ' &rarr;</span><span class="nav-naslov">%title</span>',
			)
		);

		if ( comments_open() || get_comments_number() ) :
			comments_template();
		endif;

	endwhile;
	?>
</div>

<?php
get_footer();
