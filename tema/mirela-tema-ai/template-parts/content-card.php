<?php
/**
 * Kartica članka (početna strana, blog, arhive, pretraga).
 *
 * @package Mirela_Tema_AI
 */

?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card reveal' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="post-card__thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( 'mirela-card', array( 'loading' => 'lazy' ) ); ?>
		</a>
	<?php endif; ?>

	<div class="post-card__body">
		<h3 class="post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<time class="post-card__date" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
		<div class="post-card__excerpt"><?php the_excerpt(); ?></div>
		<a class="post-card__more" href="<?php the_permalink(); ?>">
			<?php esc_html_e( 'Pročitaj više', 'mirela-tema-ai' ); ?>
			<span class="screen-reader-text"><?php the_title(); ?></span>
			<?php echo mirela_get_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</a>
	</div>
</article>
