<?php
/**
 * Footer: dijagonalni prelaz, widgeti, meni i autorska prava.
 *
 * @package Mirela_Tema_AI
 */

$mirela_has_widgets = is_active_sidebar( 'footer-1' ) || is_active_sidebar( 'footer-2' ) || is_active_sidebar( 'footer-3' );
?>
</main>

<footer class="site-footer">
	<div class="footer-divider" aria-hidden="true">
		<svg viewBox="0 0 100 100" preserveAspectRatio="none"><polygon points="0,0 50,100 100,0 100,100 0,100"/></svg>
	</div>

	<div class="site-footer__body">
		<div class="container">
			<?php if ( $mirela_has_widgets ) : ?>
				<div class="footer-widgets">
					<?php
					for ( $i = 1; $i <= 3; $i++ ) {
						if ( is_active_sidebar( 'footer-' . $i ) ) {
							echo '<div class="footer-widgets__col">';
							dynamic_sidebar( 'footer-' . $i );
							echo '</div>';
						}
					}
					?>
				</div>
			<?php endif; ?>

			<?php
			if ( has_nav_menu( 'footer' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => 'nav',
						'container_class' => 'footer-menu',
						'depth'          => 1,
					)
				);
			}
			?>

			<p class="site-info">
				&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>.
				<?php echo esc_html( mirela_mod( 'footer_text' ) ); ?>
				<?php if ( mirela_mod( 'show_credit' ) ) : ?>
					<span class="site-info__credit">
						<?php
						printf(
							/* translators: 1: naziv teme, 2: WordPress link */
							esc_html__( 'Tema: %1$s · Pokreće %2$s', 'mirela-tema-ai' ),
							'Mirela Tema AI',
							'<a href="https://wordpress.org/">WordPress</a>'
						);
						?>
					</span>
				<?php endif; ?>
			</p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
