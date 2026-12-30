<?php
/**
 * Stranica (npr. "O meni").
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

			<div class="clanak-sadrzaj">
				<?php the_content(); ?>
			</div>
		</article>

		<?php
		if ( comments_open() || get_comments_number() ) :
			echo '<div style="margin-top:40px">';
			comments_template();
			echo '</div>';
		endif;

	endwhile;
	?>
</div>

<?php
get_footer();
