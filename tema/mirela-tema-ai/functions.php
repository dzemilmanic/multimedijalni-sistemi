<?php
/**
 * Mirela Tema AI – glavne funkcije teme.
 *
 * @package Mirela_Tema_AI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MIRELA_VERSION', '1.0.0' );

if ( ! isset( $content_width ) ) {
	$content_width = 820;
}

/**
 * Osnovna podešavanja teme.
 */
function mirela_setup() {
	load_theme_textdomain( 'mirela-tema-ai', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 260,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_image_size( 'mirela-card', 760, 480, true );

	register_nav_menus(
		array(
			'primary' => __( 'Glavni meni', 'mirela-tema-ai' ),
			'footer'  => __( 'Meni u footeru', 'mirela-tema-ai' ),
		)
	);
}
add_action( 'after_setup_theme', 'mirela_setup' );

/**
 * Oblasti za widgete.
 */
function mirela_widgets_init() {
	$common = array(
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	);

	register_sidebar(
		array_merge(
			$common,
			array(
				'name'        => __( 'Bočna traka (članak)', 'mirela-tema-ai' ),
				'id'          => 'sidebar-1',
				'description' => __( 'Prikazuje se pored pojedinačnog članka.', 'mirela-tema-ai' ),
			)
		)
	);

	for ( $i = 1; $i <= 3; $i++ ) {
		register_sidebar(
			array_merge(
				$common,
				array(
					/* translators: %d: broj kolone u footeru */
					'name' => sprintf( __( 'Footer kolona %d', 'mirela-tema-ai' ), $i ),
					'id'   => 'footer-' . $i,
				)
			)
		);
	}
}
add_action( 'widgets_init', 'mirela_widgets_init' );

/**
 * CSS i JS fajlovi.
 */
function mirela_scripts() {
	wp_enqueue_style(
		'mirela-fonts',
		'https://fonts.googleapis.com/css2?family=Alegreya:ital,wght@0,400;0,500;0,700;1,400&display=swap',
		array(),
		null
	);

	wp_enqueue_style( 'mirela-style', get_stylesheet_uri(), array( 'mirela-fonts' ), MIRELA_VERSION );
	wp_add_inline_style( 'mirela-style', mirela_customizer_css() );

	wp_enqueue_script( 'mirela-main', get_template_directory_uri() . '/assets/js/main.js', array(), MIRELA_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'mirela_scripts' );

/**
 * Kraći izvod za kartice članaka.
 */
function mirela_excerpt_length() {
	return 22;
}
add_filter( 'excerpt_length', 'mirela_excerpt_length' );

function mirela_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'mirela_excerpt_more' );

require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/template-tags.php';
