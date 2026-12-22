<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Custom post type: Services */
function siara_register_service_cpt() {
	register_post_type( 'service', array(
		'labels' => array(
			'name'          => __( 'Services', 'siara-ai' ),
			'singular_name' => __( 'Service', 'siara-ai' ),
			'add_new_item'  => __( 'Add New Service', 'siara-ai' ),
			'edit_item'     => __( 'Edit Service', 'siara-ai' ),
			'all_items'     => __( 'All Services', 'siara-ai' ),
			'menu_name'     => __( 'Services', 'siara-ai' ),
		),
		'public'       => true,
		'has_archive'  => 'services',
		'rewrite'      => array( 'slug' => 'services' ),
		'menu_icon'    => 'dashicons-portfolio',
		'menu_position'=> 21,
		'show_in_rest' => true,
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
	) );
}
add_action( 'init', 'siara_register_service_cpt' );

/** Osvježi permalinke pri aktivaciji teme */
function siara_flush_on_switch() {
	siara_register_service_cpt();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'siara_flush_on_switch' );
