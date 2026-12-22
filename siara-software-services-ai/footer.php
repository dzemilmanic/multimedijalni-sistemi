<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
</main>

<footer class="site-footer" id="contact">
	<div class="container footer-inner">
		<p class="footer-text">
			<?php
			$ft = siara_get( 'footer_text' );
			echo $ft ? esc_html( $ft ) : esc_html( sprintf( '© %1$s %2$s. %3$s', gmdate( 'Y' ), get_bloginfo( 'name' ), __( 'All rights reserved.', 'siara-ai' ) ) );
			?>
		</p>
		<?php
		wp_nav_menu( array(
			'theme_location' => 'footer',
			'container'      => false,
			'menu_class'     => 'footer-menu',
			'fallback_cb'    => false,
			'depth'          => 1,
		) );
		?>
	</div>
</footer>

<!-- Video modal -->
<div class="video-modal" id="video-modal" hidden aria-modal="true" role="dialog" aria-label="<?php esc_attr_e( 'Video', 'siara-ai' ); ?>">
	<div class="video-modal__backdrop" data-close-modal></div>
	<div class="video-modal__box">
		<button class="video-modal__close" data-close-modal aria-label="<?php esc_attr_e( 'Close', 'siara-ai' ); ?>">&times;</button>
		<div class="video-modal__frame" id="video-frame"></div>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
