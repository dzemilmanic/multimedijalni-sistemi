<?php
/**
 * SaaS Startup-ai – functions.
 *
 * @package saas-startup-ai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SAAS_STARTUP_AI_VERSION', '1.0.0' );

/**
 * Podrška teme.
 */
function saas_startup_ai_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'saas_startup_ai_setup' );

/**
 * Učitavanje stilova.
 */
function saas_startup_ai_enqueue() {
	wp_enqueue_style(
		'saas-startup-ai-style',
		get_stylesheet_uri(),
		array(),
		SAAS_STARTUP_AI_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'saas_startup_ai_enqueue' );

/**
 * Kategorija paterna.
 */
function saas_startup_ai_pattern_category() {
	register_block_pattern_category(
		'saas-startup-ai',
		array( 'label' => __( 'SaaS Startup-ai', 'saas-startup-ai' ) )
	);
}
add_action( 'init', 'saas_startup_ai_pattern_category' );
