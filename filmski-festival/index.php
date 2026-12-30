<?php
/**
 * Rezervni prikaz: obične stranice, objave, pretraga i greška 404.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>
<main id="sadrzaj" class="sadrzaj okvir">
    <?php if ( have_posts() ) : ?>
        <?php
        while ( have_posts() ) :
            the_post();
            ?>
            <article class="objava">
                <?php if ( is_singular() ) : ?>
                    <h1><?php echo esc_html( get_the_title() ); ?></h1>
                    <div class="tekst"><?php the_content(); ?></div>
                <?php else : ?>
                    <h2><a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a></h2>
                    <div class="tekst"><?php the_excerpt(); ?></div>
                <?php endif; ?>
            </article>
        <?php endwhile; ?>
        <?php the_posts_pagination(); ?>
    <?php else : ?>
        <h1><?php is_404() ? esc_html_e( 'Stranica nije pronađena', 'filmski-festival' ) : esc_html_e( 'Nema rezultata', 'filmski-festival' ); ?></h1>
        <p><a href="<?php echo esc_url( ff_adresa_programa() ); ?>"><?php esc_html_e( 'Pogledaj program festivala', 'filmski-festival' ); ?></a></p>
    <?php endif; ?>
</main>
<?php
get_footer();
