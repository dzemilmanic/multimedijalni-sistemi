<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'service-card reveal' ); ?>>
	<a class="service-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'siara-service', array( 'loading' => 'lazy' ) ); ?>
		<?php else : ?>
			<span class="service-card__placeholder"></span>
		<?php endif; ?>
		<span class="service-card__icon"><?php echo siara_icon( 'layers' ); // phpcs:ignore ?></span>
	</a>
	<div class="service-card__body">
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
		<a class="learn-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Learn More', 'siara-ai' ); ?> <?php echo siara_icon( 'arrow' ); // phpcs:ignore ?></a>
	</div>
</article>
