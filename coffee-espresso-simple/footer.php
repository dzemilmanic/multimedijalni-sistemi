<?php
/**
 * Footer template (4-column black footer + credit bar & social links)
 */
?>
    </div><!-- .content-layout -->
</div><!-- .site-content -->

<footer class="site-footer">
    <div class="container footer-widgets-area">
        <div class="footer-grid">
            <!-- Column 1: Search Here -->
            <div class="footer-column">
                <?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
                    <?php dynamic_sidebar( 'footer-1' ); ?>
                <?php else : ?>
                    <h3 class="widget-title"><?php esc_html_e( 'Search Here', 'coffee-espresso-simple' ); ?></h3>
                    <?php coffee_simple_search_form_html(); ?>
                <?php endif; ?>
            </div>

            <!-- Column 2: Recent Posts -->
            <div class="footer-column">
                <?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
                    <?php dynamic_sidebar( 'footer-2' ); ?>
                <?php else : ?>
                    <h3 class="widget-title"><?php esc_html_e( 'Recent Posts', 'coffee-espresso-simple' ); ?></h3>
                    <ul>
                        <?php
                        $footer_posts = wp_get_recent_posts( array(
                            'numberposts' => 5,
                            'post_status' => 'publish',
                        ) );
                        foreach ( $footer_posts as $post_item ) :
                            ?>
                            <li>
                                <a href="<?php echo esc_url( get_permalink( $post_item['ID'] ) ); ?>">
                                    <?php echo esc_html( $post_item['post_title'] ); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>

            <!-- Column 3: Recent Comments -->
            <div class="footer-column">
                <?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
                    <?php dynamic_sidebar( 'footer-3' ); ?>
                <?php else : ?>
                    <h3 class="widget-title"><?php esc_html_e( 'Recent Comments', 'coffee-espresso-simple' ); ?></h3>
                    <ul>
                        <?php
                        $footer_comments = get_comments( array(
                            'number' => 5,
                            'status' => 'approve',
                        ) );
                        if ( $footer_comments ) :
                            foreach ( $footer_comments as $comment ) :
                                ?>
                                <li>
                                    <?php esc_html_e( 'Comment on', 'coffee-espresso-simple' ); ?>
                                    <a href="<?php echo esc_url( get_comment_link( $comment ) ); ?>">
                                        <?php echo esc_html( get_the_title( $comment->comment_post_ID ) ); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <li><?php esc_html_e( 'No comments yet.', 'coffee-espresso-simple' ); ?></li>
                        <?php endif; ?>
                    </ul>
                <?php endif; ?>
            </div>

            <!-- Column 4: Categories -->
            <div class="footer-column">
                <?php if ( is_active_sidebar( 'footer-4' ) ) : ?>
                    <?php dynamic_sidebar( 'footer-4' ); ?>
                <?php else : ?>
                    <h3 class="widget-title"><?php esc_html_e( 'Categories', 'coffee-espresso-simple' ); ?></h3>
                    <ul>
                        <?php
                        wp_list_categories( array(
                            'title_li' => '',
                        ) );
                        ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            <p>
                <?php echo esc_html( get_bloginfo( 'name' ) ); ?> |
                <?php esc_html_e( 'Powered by WordPress.', 'coffee-espresso-simple' ); ?>
            </p>
            <div class="footer-social" aria-label="<?php esc_attr_e( 'Social Links', 'coffee-espresso-simple' ); ?>">
                <a href="#" aria-label="Facebook">FB</a>
                <a href="#" aria-label="Twitter">TW</a>
                <a href="#" aria-label="Instagram">IG</a>
                <a href="#" aria-label="LinkedIn">IN</a>
                <a href="#" aria-label="YouTube">YT</a>
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
