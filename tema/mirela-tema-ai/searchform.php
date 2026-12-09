<?php
/**
 * Forma za pretragu.
 *
 * @package Mirela_Tema_AI
 */

$mirela_id = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $mirela_id ); ?>"><?php esc_html_e( 'Pretraga:', 'mirela-tema-ai' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $mirela_id ); ?>" class="search-field" placeholder="<?php esc_attr_e( 'Pretraži sajt…', 'mirela-tema-ai' ); ?>" value="<?php echo get_search_query(); ?>" name="s">
	<button type="submit" class="search-submit">
		<?php echo mirela_get_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<span class="screen-reader-text"><?php esc_html_e( 'Traži', 'mirela-tema-ai' ); ?></span>
	</button>
</form>
