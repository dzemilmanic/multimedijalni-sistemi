<?php
/**
 * Početna stranica: naziv festivala, uvod i dugme za program.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$uvod = get_theme_mod( 'ff_uvod', ff_zadani_uvod() );

get_header();
?>
<main id="sadrzaj" class="pocetna">
    <div class="okvir">
        <h1><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h1>
        <div class="uvod">
            <?php echo wp_kses_post( wpautop( esc_html( $uvod ) ) ); ?>
        </div>
        <a class="dugme" href="<?php echo esc_url( ff_adresa_programa() ); ?>"><?php esc_html_e( 'Pogledaj program', 'filmski-festival' ); ?></a>
    </div>
</main>
<?php
get_footer();
