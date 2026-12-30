<?php
/**
 * Stranica jednog filma (/filmovi/naziv-filma/).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>
<main id="sadrzaj" class="sadrzaj okvir">
    <?php
    while ( have_posts() ) :
        the_post();
        $ima_plakat = has_post_thumbnail();
        ?>
        <article class="film<?php echo $ima_plakat ? ' ima-plakat' : ''; ?>">
            <?php if ( $ima_plakat ) : ?>
                <div class="film-plakat">
                    <?php
                    the_post_thumbnail(
                        'large',
                        array(
                            /* translators: %s: naslov filma */
                            'alt'   => sprintf( __( 'Plakat filma %s', 'filmski-festival' ), wp_strip_all_tags( ff_naslov_filma() ) ),
                            'sizes' => '(min-width: 760px) 33vw, 384px',
                        )
                    );
                    ?>
                </div>
            <?php endif; ?>

            <header class="film-zaglavlje">
                <h1><?php echo esc_html( ff_naslov_filma() ); ?></h1>
                <?php ff_prikazi_podatke( true ); ?>
            </header>

            <?php if ( '' !== trim( get_the_content() ) ) : ?>
                <div class="film-opis">
                    <?php the_content(); // Opis i video iz editora. ?>
                </div>
            <?php endif; ?>
        </article>
    <?php endwhile; ?>

    <p class="nazad"><a href="<?php echo esc_url( ff_adresa_programa() ); ?>"><?php esc_html_e( 'Nazad na program', 'filmski-festival' ); ?></a></p>
</main>
<?php
get_footer();
