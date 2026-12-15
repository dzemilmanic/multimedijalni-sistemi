<?php
function nt_setup() {
    load_theme_textdomain('nejla-tema', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-header', array('width' => 1920, 'height' => 1080));
    register_nav_menus(array('primary' => __('Glavni meni', 'nejla-tema')));
}
add_action('after_setup_theme', 'nt_setup');

function nt_widgets() {
    foreach (array('sidebar' => 'Bočna traka', 'panel' => 'Izvlačni panel') as $id => $name) {
        register_sidebar(array('id' => $id, 'name' => $name));
    }
}
add_action('widgets_init', 'nt_widgets');

function nt_assets() {
    wp_enqueue_style('nt-style', get_stylesheet_uri(), array(), '1.0');
    $css = ':root{--accent:' . sanitize_hex_color(get_theme_mod('nt_accent', '#e8b44c')) .
           ';--dark:' . sanitize_hex_color(get_theme_mod('nt_dark', '#1d3130')) . '}';
    wp_add_inline_style('nt-style', $css);
    wp_enqueue_script('nt-js', get_template_directory_uri() . '/theme.js', array(), '1.0', true);
}
add_action('wp_enqueue_scripts', 'nt_assets');

function nt_customize($wp) {
    foreach (array('nt_accent' => array('Boja isticanja', '#e8b44c'), 'nt_dark' => array('Tamna boja', '#1d3130')) as $id => $o) {
        $wp->add_setting($id, array('default' => $o[1], 'sanitize_callback' => 'sanitize_hex_color'));
        $wp->add_control(new WP_Customize_Color_Control($wp, $id, array('label' => $o[0], 'section' => 'colors')));
    }
    $wp->add_section('nt_meta', array('title' => 'Podaci o objavi'));
    foreach (array('nt_author' => 'Prikaži autora', 'nt_date' => 'Prikaži datum') as $id => $label) {
        $wp->add_setting($id, array('default' => true, 'sanitize_callback' => 'wp_validate_boolean'));
        $wp->add_control($id, array('label' => $label, 'section' => 'nt_meta', 'type' => 'checkbox'));
    }
}
add_action('customize_register', 'nt_customize');

function nt_meta() {
    echo '<div class="meta"><span>';
    the_category(', ');
    echo '</span>';
    if (get_theme_mod('nt_author', true)) echo '<span>' . esc_html(get_the_author()) . '</span>';
    if (get_theme_mod('nt_date', true)) echo '<span>' . esc_html(get_the_date()) . '</span>';
    echo '<span>';
    comments_popup_link();
    echo '</span></div>';
}
