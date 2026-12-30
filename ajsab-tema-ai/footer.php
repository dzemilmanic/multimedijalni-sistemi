<?php
/**
 * Footer: copyright i dugme za povratak na vrh.
 *
 * @package ajsab-tema-ai
 */
?>
	</div><!-- .kontejner -->
</main>

<footer class="site-footer">
	<div class="kontejner">
		<p>
			Copyright &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
			| <?php esc_html_e( 'Tema: Ajsab Tema AI', 'ajsab-tema-ai' ); ?>
		</p>
	</div>
</footer>

<button class="na-vrh" type="button" aria-label="<?php esc_attr_e( 'Nazad na vrh', 'ajsab-tema-ai' ); ?>">
	<svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true">
		<path d="M2 11 L8 5 L14 11" fill="none" stroke="currentColor" stroke-width="2"/>
	</svg>
</button>

<?php wp_footer(); ?>
</body>
</html>
