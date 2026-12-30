<?php
/**
 * Program festivala: svi filmovi (/filmovi/).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>
<main id="sadrzaj" class="sadrzaj okvir">
    <h1><?php esc_html_e( 'Program festivala', 'filmski-festival' ); ?></h1>
    <?php
    ff_prikazi_zanrove();
    ff_prikazi_kartice();
    ?>
</main>
<?php
get_footer();
