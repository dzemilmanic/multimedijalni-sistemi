<?php
/**
 * Header: gornja traka, logo, meni, pretraga i dugme.
 *
 * @package Mirela_Tema_AI
 */

$mirela_sticky = mirela_mod( 'sticky_header' );
$mirela_btn    = mirela_mod( 'header_btn_text' );
?>
<!doctype html>
<html <?php language_attributes(); ?> class="no-js">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script>document.documentElement.className = document.documentElement.className.replace('no-js', 'js');</script>
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Preskoči na sadržaj', 'mirela-tema-ai' ); ?></a>

<div class="topbar">
	<div class="container topbar__inner">
		<div class="topbar__contact"><?php mirela_contact_info(); ?></div>
		<?php mirela_social_icons(); ?>
	</div>
</div>

<header id="masthead" class="site-header<?php echo $mirela_sticky ? ' is-sticky' : ''; ?>">
	<div class="container site-header__inner">
		<div class="site-branding">
			<?php
			if ( has_custom_logo() ) {
				the_custom_logo();
			} else {
				?>
				<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
				<?php
			}
			?>
		</div>

		<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Glavni meni', 'mirela-tema-ai' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_id'        => 'primary-menu',
					'container'      => false,
					'fallback_cb'    => 'mirela_menu_fallback',
				)
			);
			?>
		</nav>

		<div class="header-actions">
			<button class="search-toggle" type="button" aria-controls="search-overlay" aria-expanded="false">
				<?php echo mirela_get_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Pretraga', 'mirela-tema-ai' ); ?></span>
			</button>

			<?php if ( $mirela_btn ) : ?>
				<a class="btn btn--outline header-btn" href="<?php echo esc_url( mirela_mod( 'header_btn_url' ) ); ?>"><?php echo esc_html( $mirela_btn ); ?></a>
			<?php endif; ?>

			<button class="menu-toggle" type="button" aria-controls="site-navigation" aria-expanded="false">
				<span class="menu-toggle__bar"></span>
				<span class="menu-toggle__bar"></span>
				<span class="menu-toggle__bar"></span>
				<span class="screen-reader-text"><?php esc_html_e( 'Meni', 'mirela-tema-ai' ); ?></span>
			</button>
		</div>
	</div>
</header>

<div id="search-overlay" class="search-overlay" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Pretraga sajta', 'mirela-tema-ai' ); ?>" hidden>
	<button class="search-overlay__close" type="button">
		<?php echo mirela_get_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<span class="screen-reader-text"><?php esc_html_e( 'Zatvori pretragu', 'mirela-tema-ai' ); ?></span>
	</button>
	<div class="search-overlay__inner">
		<?php get_search_form(); ?>
	</div>
</div>

<main id="primary" class="site-main">
