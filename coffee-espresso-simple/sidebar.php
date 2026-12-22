<?php
/**
 * Right Sidebar template
 */
?>
<aside id="secondary" class="site-sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'coffee-espresso-simple' ); ?>">
    <?php if ( is_active_sidebar( 'main-sidebar' ) ) : ?>
        <?php dynamic_sidebar( 'main-sidebar' ); ?>
    <?php else : ?>
        <section class="widget widget_search">
            <?php coffee_simple_search_form_html(); ?>
        </section>

        <section class="widget widget_recent_entries">
            <h3 class="widget-title"><?php esc_html_e( 'Recent Posts', 'coffee-espresso-simple' ); ?></h3>
            <ul>
                <?php
                $recent_posts = wp_get_recent_posts( array(
                    'numberposts' => 5,
                    'post_status' => 'publish',
                ) );
                foreach ( $recent_posts as $post_item ) :
                    ?>
                    <li>
                        <a href="<?php echo esc_url( get_permalink( $post_item['ID'] ) ); ?>">
                            <?php echo esc_html( $post_item['post_title'] ); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="widget widget_recent_comments">
            <h3 class="widget-title"><?php esc_html_e( 'Recent Comments', 'coffee-espresso-simple' ); ?></h3>
            <ul>
                <?php
                $recent_comments = get_comments( array(
                    'number' => 5,
                    'status' => 'approve',
                ) );
                if ( $recent_comments ) :
                    foreach ( $recent_comments as $comment ) :
                        ?>
                        <li>
                            <?php echo esc_html( $comment->comment_author ); ?>
                            <?php esc_html_e( 'on', 'coffee-espresso-simple' ); ?>
                            <a href="<?php echo esc_url( get_comment_link( $comment ) ); ?>">
                                <?php echo esc_html( get_the_title( $comment->comment_post_ID ) ); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                <?php else : ?>
                    <li><?php esc_html_e( 'No comments yet.', 'coffee-espresso-simple' ); ?></li>
                <?php endif; ?>
            </ul>
        </section>
    <?php endif; ?>
</aside>
