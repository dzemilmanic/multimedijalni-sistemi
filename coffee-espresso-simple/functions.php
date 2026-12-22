<?php
/**
 * Coffee Espresso Simple - functions.php
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function coffee_simple_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ) );

    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'coffee-espresso-simple' ),
    ) );
}
add_action( 'after_setup_theme', 'coffee_simple_setup' );

function coffee_simple_scripts() {
    wp_enqueue_style(
        'coffee-espresso-simple-style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get( 'Version' )
    );
}
add_action( 'wp_enqueue_scripts', 'coffee_simple_scripts' );

function coffee_simple_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'Right Sidebar', 'coffee-espresso-simple' ),
        'id'            => 'main-sidebar',
        'description'   => __( 'Glavna desna bočna traka (tamni blokovi).', 'coffee-espresso-simple' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    for ( $i = 1; $i <= 4; $i++ ) {
        register_sidebar( array(
            'name'          => sprintf( __( 'Footer Column %d', 'coffee-espresso-simple' ), $i ),
            'id'            => 'footer-' . $i,
            'description'   => sprintf( __( 'Kolona %d u 4-kolonskom podnožju.', 'coffee-espresso-simple' ), $i ),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
        ) );
    }
}
add_action( 'widgets_init', 'coffee_simple_widgets_init' );

/**
 * Naslov za sivi Page Banner.
 */
function coffee_simple_banner_title() {
    if ( is_search() ) {
        return sprintf( __( 'Search Results for: %s', 'coffee-espresso-simple' ), get_search_query() );
    } elseif ( is_archive() ) {
        return get_the_archive_title();
    } elseif ( is_singular() ) {
        return get_the_title();
    } elseif ( is_404() ) {
        return __( 'Page Not Found', 'coffee-espresso-simple' );
    }
    return __( 'Archives', 'coffee-espresso-simple' );
}

/**
 * Jednostavna breadcrumb putanja.
 */
function coffee_simple_breadcrumbs() {
    if ( is_front_page() && is_home() ) {
        return;
    }

    echo '<nav class="breadcrumbs" aria-label="Breadcrumb">';
    echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'coffee-espresso-simple' ) . '</a> / ';

    if ( is_search() ) {
        echo esc_html__( 'Search results for: ', 'coffee-espresso-simple' ) . esc_html( get_search_query() );
    } elseif ( is_archive() ) {
        echo wp_kses_post( get_the_archive_title() );
    } elseif ( is_singular() ) {
        echo esc_html( get_the_title() );
    } elseif ( is_404() ) {
        echo esc_html__( '404', 'coffee-espresso-simple' );
    }

    echo '</nav>';
}

/**
 * Jednostavna forma za pretragu (koristi se u sidebar-u i footer-u).
 */
function coffee_simple_search_form_html() {
    ?>
    <form role="search" method="get" class="coffee-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
        <input type="search" placeholder="<?php esc_attr_e( 'Search ...', 'coffee-espresso-simple' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s" />
        <button type="submit"><?php esc_html_e( 'Search', 'coffee-espresso-simple' ); ?></button>
    </form>
    <?php
}
