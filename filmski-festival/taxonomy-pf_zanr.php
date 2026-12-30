<?php
/**
 * Stranica žanra: filmovi iz jednog žanra (/zanr/naziv/).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>
<main id="sadrzaj" class="sadrzaj okvir">
    <h1><?php echo esc_html( single_term_title( '', false ) ); ?></h1>
    <?php
    ff_prikazi_zanrove();
    ff_prikazi_kartice();
    ?>
</main>
<?php
get_footer();
