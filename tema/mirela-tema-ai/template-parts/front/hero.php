<?php
/**
 * Glavni baner u tri dela sa dijagonalnim ivicama.
 *
 * @package Mirela_Tema_AI
 */

$mirela_images = array(
	'left'   => mirela_mod( 'hero_img_left' ),
	'center' => mirela_mod( 'hero_img_center' ),
	'right'  => mirela_mod( 'hero_img_right' ),
);

$mirela_bg = static function ( $url ) {
	return $url ? ' style="background-image:url(\'' . esc_url( $url ) . '\')"' : '';
};

$mirela_buttons = array(
	array( mirela_mod( 'hero_btn1_text' ), mirela_mod( 'hero_btn1_url' ), 'btn--outline' ),
	array( mirela_mod( 'hero_btn2_text' ), mirela_mod( 'hero_btn2_url' ), 'btn--solid' ),
);
?>
<section class="hero">
	<div class="hero__bg<?php echo $mirela_images['center'] ? '' : ' is-empty'; ?>"<?php echo $mirela_bg( $mirela_images['center'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>></div>
	<div class="hero__side hero__side--left<?php echo $mirela_images['left'] ? '' : ' is-empty'; ?>"<?php echo $mirela_bg( $mirela_images['left'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>></div>
	<div class="hero__side hero__side--right<?php echo $mirela_images['right'] ? '' : ' is-empty'; ?>"<?php echo $mirela_bg( $mirela_images['right'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>></div>

	<div class="hero__content reveal">
		<?php if ( mirela_mod( 'hero_tagline' ) ) : ?>
			<p class="hero__tagline"><?php echo esc_html( mirela_mod( 'hero_tagline' ) ); ?></p>
		<?php endif; ?>

		<?php if ( mirela_mod( 'hero_title' ) ) : ?>
			<h1 class="hero__title"><?php echo esc_html( mirela_mod( 'hero_title' ) ); ?></h1>
		<?php endif; ?>

		<?php if ( mirela_mod( 'hero_subtitle' ) ) : ?>
			<p class="hero__subtitle"><?php echo esc_html( mirela_mod( 'hero_subtitle' ) ); ?></p>
		<?php endif; ?>

		<?php if ( mirela_mod( 'hero_text' ) ) : ?>
			<p class="hero__text"><?php echo esc_html( mirela_mod( 'hero_text' ) ); ?></p>
		<?php endif; ?>

		<div class="hero__buttons">
			<?php foreach ( $mirela_buttons as $mirela_button ) : ?>
				<?php if ( $mirela_button[0] ) : ?>
					<a class="btn <?php echo esc_attr( $mirela_button[2] ); ?>" href="<?php echo esc_url( $mirela_button[1] ); ?>"><?php echo esc_html( $mirela_button[0] ); ?></a>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>
