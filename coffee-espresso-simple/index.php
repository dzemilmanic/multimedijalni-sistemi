<?php
/**
 * Main template file (Index, Archives, Search)
 */
get_header();
?>

<main id="primary" class="site-main">
    <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="post-card-thumbnail">
                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail( 'large' ); ?>
                        </a>
                    </div>
                <?php endif; ?>

                <?php if ( has_category() ) : ?>
                    <div class="post-card-categories">
                        <?php the_category( ', ' ); ?>
                    </div>
                <?php endif; ?>

                <h3 class="post-card-title">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h3>

                <div class="post-meta">
                    <span><?php echo esc_html( get_the_date() ); ?></span>
                    <span><?php echo esc_html( get_the_author() ); ?></span>
                    <span><?php comments_number( '0 Comments', '1 Comment', '% Comments' ); ?></span>
                    <span><?php printf( esc_html__( 'Posted at %s', 'coffee-espresso-simple' ), esc_html( get_the_time() ) ); ?></span>
                </div>

                <div class="post-excerpt">
                    <?php the_excerpt(); ?>
                </div>

                <a class="read-more-btn" href="<?php the_permalink(); ?>">
                    <?php esc_html_e( 'Read More >', 'coffee-espresso-simple' ); ?>
                </a>
            </article>
        <?php endwhile; ?>

        <?php
        the_posts_pagination( array(
            'prev_text' => __( '&laquo; Previous', 'coffee-espresso-simple' ),
            'next_text' => __( 'Next &raquo;', 'coffee-espresso-simple' ),
        ) );
        ?>
    <?php else : ?>
        <div class="post-card">
            <h3><?php esc_html_e( 'Nema pronađenih objava.', 'coffee-espresso-simple' ); ?></h3>
            <p><?php esc_html_e( 'Pokušajte sa drugom pretragom ili se vratite na početnu stranicu.', 'coffee-espresso-simple' ); ?></p>
        </div>
    <?php endif; ?>
</main>

<?php
get_sidebar();
get_footer();
