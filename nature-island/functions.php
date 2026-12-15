<?php
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    register_nav_menus(['primary' => 'Glavni meni']);
});
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('ni-fonts', 'https://fonts.googleapis.com/css2?family=Prata&family=Work+Sans&display=swap', [], null);
    wp_enqueue_style('ni-style', get_stylesheet_uri(), [], '1.0');
});
// Vraća CSS pozadinu ako slika postoji u folderu assets.
function ni_bg($file) {
    if (file_exists(get_theme_file_path("assets/$file"))) {
        echo 'style="background-image:url(' . esc_url(get_theme_file_uri("assets/$file")) . ')"';
    }
}
