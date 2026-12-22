<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<div class="container page-wrap">
	<?php if ( have_posts() ) : ?>
		<?php if ( is_home() && ! is_front_page() ) : ?>
			<h1 class="page-title"><?php single_post_title(); ?></h1>
		<?php elseif ( is_archive() ) : ?>
			<h1 class="page-title"><?php the_archive_title(); ?></h1>
		<?php elseif ( is_search() ) : ?>
			<h1 class="page-title"><?php printf( esc_html__( 'Search: %s', 'siara-ai' ), esc_html( get_search_query() ) ); ?></h1>
		<?php endif; ?>

		<div class="post-list">
			<?php while ( have_posts() ) : the_post(); ?>
				<article <?php post_class( 'post-item' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<a href="<?php the_permalink(); ?>" class="post-item__thumb"><?php the_post_thumbnail( 'siara-service' ); ?></a>
					<?php endif; ?>
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<div class="entry-meta"><?php echo esc_html( get_the_date() ); ?></div>
					<div class="entry-summary"><?php the_excerpt(); ?></div>
					<a class="learn-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'siara-ai' ); ?> <?php echo siara_icon( 'arrow' ); // phpcs:ignore ?></a>
				</article>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<h1 class="page-title"><?php esc_html_e( 'Nothing found', 'siara-ai' ); ?></h1>
		<?php get_search_form(); ?>
	<?php endif; ?>
</div>
<?php get_footer(); ?>
