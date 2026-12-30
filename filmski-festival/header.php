<?php
/**
 * Početak svake stranice: <head> i zaglavlje.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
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
<a class="preskoci" href="#sadrzaj"><?php esc_html_e( 'Preskoči na sadržaj', 'filmski-festival' ); ?></a>

<header class="zaglavlje">
    <div class="okvir">
        <a class="naziv-sajta" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></a>
        <nav aria-label="<?php esc_attr_e( 'Glavna navigacija', 'filmski-festival' ); ?>">
            <a href="<?php echo esc_url( ff_adresa_programa() ); ?>"><?php esc_html_e( 'Program', 'filmski-festival' ); ?></a>
        </nav>
    </div>
</header>
