<?php
/**
 * Header: <head>, naslov sajta i glavni meni.
 *
 * @package ajsab-tema-ai
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="screen-reader-text" href="#sadrzaj"><?php esc_html_e( 'Preskoči na sadržaj', 'ajsab-tema-ai' ); ?></a>

<header class="site-header">
	<div class="kontejner">
		<div class="site-branding">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<p class="site-title">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
				</p>
				<?php if ( get_bloginfo( 'description' ) ) : ?>
					<p class="site-description"><?php bloginfo( 'description' ); ?></p>
				<?php endif; ?>
			<?php endif; ?>
		</div>

		<button class="hamburger" type="button" aria-controls="glavni-meni" aria-expanded="false">
			<span class="screen-reader-text"><?php esc_html_e( 'Meni', 'ajsab-tema-ai' ); ?></span>
			<span class="hamburger-linija"></span>
			<span class="hamburger-linija"></span>
			<span class="hamburger-linija"></span>
		</button>

		<nav id="glavni-meni" class="glavni-meni" aria-label="<?php esc_attr_e( 'Glavni meni', 'ajsab-tema-ai' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'glavni',
					'container'      => false,
					'menu_id'        => 'glavni-meni-lista',
					'fallback_cb'    => 'ajsab_rezervni_meni',
				)
			);
			?>
		</nav>
	</div>
</header>

<main id="sadrzaj" class="site-main">
	<div class="kontejner">
