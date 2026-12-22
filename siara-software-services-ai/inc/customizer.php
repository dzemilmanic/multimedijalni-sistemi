<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

function siara_customize_register( $wp_customize ) {
	$d = siara_defaults();

	$add = function ( $section, $id, $label, $type = 'text', $sanitize = 'sanitize_text_field' ) use ( $wp_customize, $d ) {
		$wp_customize->add_setting( $id, array(
			'default'           => isset( $d[ $id ] ) ? $d[ $id ] : '',
			'sanitize_callback' => $sanitize,
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( $id, array(
			'label'   => $label,
			'section' => $section,
			'type'    => $type,
		) );
	};

	$wp_customize->add_panel( 'siara_panel', array(
		'title'    => __( 'Siara Theme Options', 'siara-ai' ),
		'priority' => 30,
	) );

	/* Header */
	$wp_customize->add_section( 'siara_header', array( 'title' => __( 'Header', 'siara-ai' ), 'panel' => 'siara_panel' ) );
	$add( 'siara_header', 'header_btn_text', __( 'Button text', 'siara-ai' ) );
	$add( 'siara_header', 'header_btn_url', __( 'Button URL', 'siara-ai' ), 'text', 'esc_url_raw_or_anchor' );

	/* Hero */
	$wp_customize->add_section( 'siara_hero', array( 'title' => __( 'Hero', 'siara-ai' ), 'panel' => 'siara_panel' ) );
	$add( 'siara_hero', 'hero_eyebrow', __( 'Small label', 'siara-ai' ) );
	$add( 'siara_hero', 'hero_title', __( 'Title', 'siara-ai' ), 'textarea' );
	$add( 'siara_hero', 'hero_text', __( 'Description', 'siara-ai' ), 'textarea' );
	$add( 'siara_hero', 'hero_btn_text', __( 'Button text', 'siara-ai' ) );
	$add( 'siara_hero', 'hero_btn_url', __( 'Button URL', 'siara-ai' ), 'text', 'esc_url_raw_or_anchor' );
	$add( 'siara_hero', 'hero_video_text', __( 'Video link text', 'siara-ai' ) );
	$add( 'siara_hero', 'hero_video_url', __( 'YouTube / Vimeo URL (empty = hide)', 'siara-ai' ), 'url', 'esc_url_raw' );
	$wp_customize->add_setting( 'hero_image', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'hero_image', array(
		'label'   => __( 'Hero image', 'siara-ai' ),
		'section' => 'siara_hero',
	) ) );

	/* CTA */
	$wp_customize->add_section( 'siara_cta', array( 'title' => __( 'CTA block', 'siara-ai' ), 'panel' => 'siara_panel' ) );
	$add( 'siara_cta', 'cta_title', __( 'Title', 'siara-ai' ), 'textarea' );
	$add( 'siara_cta', 'cta_text', __( 'Description', 'siara-ai' ), 'textarea' );
	$add( 'siara_cta', 'cta_btn_text', __( 'Button text', 'siara-ai' ) );
	$add( 'siara_cta', 'cta_btn_url', __( 'Button URL', 'siara-ai' ), 'text', 'esc_url_raw_or_anchor' );

	/* Stats */
	$wp_customize->add_section( 'siara_stats', array( 'title' => __( 'Statistics', 'siara-ai' ), 'panel' => 'siara_panel' ) );
	for ( $i = 1; $i <= 3; $i++ ) {
		$add( 'siara_stats', "stat{$i}_value", sprintf( __( 'Stat %d – number', 'siara-ai' ), $i ), 'number', 'absint' );
		$add( 'siara_stats', "stat{$i}_suffix", sprintf( __( 'Stat %d – suffix (+, %%, k)', 'siara-ai' ), $i ) );
		$add( 'siara_stats', "stat{$i}_label", sprintf( __( 'Stat %d – label', 'siara-ai' ), $i ) );
	}

	/* Services */
	$wp_customize->add_section( 'siara_services', array( 'title' => __( 'Services section', 'siara-ai' ), 'panel' => 'siara_panel' ) );
	$add( 'siara_services', 'services_label', __( 'Small label', 'siara-ai' ) );
	$add( 'siara_services', 'services_title', __( 'Title', 'siara-ai' ) );
	$add( 'siara_services', 'services_text', __( 'Description', 'siara-ai' ), 'textarea' );
	$add( 'siara_services', 'services_count', __( 'How many services to show', 'siara-ai' ), 'number', 'absint' );

	/* Colors + footer */
	$wp_customize->add_section( 'siara_style', array( 'title' => __( 'Colors & Footer', 'siara-ai' ), 'panel' => 'siara_panel' ) );
	$wp_customize->add_setting( 'color_primary', array( 'default' => $d['color_primary'], 'sanitize_callback' => 'sanitize_hex_color' ) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'color_primary', array( 'label' => __( 'Primary color', 'siara-ai' ), 'section' => 'siara_style' ) ) );
	$wp_customize->add_setting( 'color_dark', array( 'default' => $d['color_dark'], 'sanitize_callback' => 'sanitize_hex_color' ) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'color_dark', array( 'label' => __( 'Dark color (buttons, CTA)', 'siara-ai' ), 'section' => 'siara_style' ) ) );
	$add( 'siara_style', 'footer_text', __( 'Footer text (empty = default)', 'siara-ai' ) );
}
add_action( 'customize_register', 'siara_customize_register' );

/** Dozvoli i #sidro i pune URL-ove */
function esc_url_raw_or_anchor( $value ) {
	$value = trim( (string) $value );
	if ( 0 === strpos( $value, '#' ) ) {
		return '#' . sanitize_html_class( ltrim( $value, '#' ) );
	}
	return esc_url_raw( $value );
}
