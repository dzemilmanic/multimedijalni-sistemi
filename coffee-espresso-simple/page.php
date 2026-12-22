<?php
/**
 * Static Page template (npr. Sample Page)
 */
get_header();
?>

<main id="primary" class="site-main single-content-area">
    <?php
    while ( have_posts() ) :
        the_post();
        ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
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
