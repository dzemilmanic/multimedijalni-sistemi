<?php
/**
 * Single Post template
 */
get_header();
?>

<main id="primary" class="site-main single-content-area">
    <?php
    while ( have_posts() ) :
        the_post();
        ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
            <?php if ( has_post_thumbnail() ) : ?>
                <div class="post-card-thumbnail">
                    <?php the_post_thumbnail( 'large' ); ?>
                </div>
            <?php endif; ?>

            <div class="post-meta">
                <span><?php echo esc_html( get_the_date() ); ?></span>
                <span><?php echo esc_html( get_the_author() ); ?></span>
                <span><?php comments_number( '0 Comments', '1 Comment', '% Comments' ); ?></span>
                <span><?php printf( esc_html__( 'Posted at %s', 'coffee-espresso-simple' ), esc_html( get_the_time() ) ); ?></span>
            </div>

            <div class="entry-content">
                <?php the_content(); ?>
            </div>
        </article>
        <?php
        if ( comments_open() || get_comments_number() ) {
            comments_template();
        }
    endwhile;
    ?>
</main>

<?php
get_sidebar();
get_footer();
