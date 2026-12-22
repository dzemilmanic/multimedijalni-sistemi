<?php
/**
 * Siara software Services - AI : functions
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'SIARA_AI_VERSION', '1.0.0' );

require_once get_template_directory() . '/inc/helpers.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/post-types.php';

/** Podešavanja teme */
function siara_ai_setup() {
	load_theme_textdomain( 'siara-ai', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 60,
		'width'       => 240,
		'flex-width'  => true,
		'flex-height' => true,
	) );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'siara-ai' ),
		'footer'  => __( 'Footer Menu', 'siara-ai' ),
	) );

	add_image_size( 'siara-service', 840, 440, true );
	add_image_size( 'siara-hero', 1000, 800, true );
}
add_action( 'after_setup_theme', 'siara_ai_setup' );

/** CSS i JS */
function siara_ai_assets() {
	wp_enqueue_style(
		'siara-ai-fonts',
		'https://fonts.googleapis.com/css2?family=Lora:wght@600;700&family=Work+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'siara-ai-main', get_template_directory_uri() . '/assets/css/main.css', array( 'siara-ai-fonts' ), SIARA_AI_VERSION );
	wp_enqueue_style( 'siara-ai-style', get_stylesheet_uri(), array( 'siara-ai-main' ), SIARA_AI_VERSION );
	wp_enqueue_script( 'siara-ai-main', get_template_directory_uri() . '/assets/js/main.js', array(), SIARA_AI_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'siara_ai_assets' );

/** Boje iz Customizera kao CSS varijable */
function siara_ai_inline_colors() {
	$primary = sanitize_hex_color( siara_get( 'color_primary' ) );
	$dark    = sanitize_hex_color( siara_get( 'color_dark' ) );
	$css     = ':root{';
	if ( $primary ) { $css .= '--primary:' . $primary . ';'; }
	if ( $dark )    { $css .= '--dark:' . $dark . ';'; }
	$css    .= '}';
	wp_add_inline_style( 'siara-ai-main', $css );
}
add_action( 'wp_enqueue_scripts', 'siara_ai_inline_colors', 20 );
