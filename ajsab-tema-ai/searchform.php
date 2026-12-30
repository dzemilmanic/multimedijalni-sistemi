<?php
/**
 * Forma za pretragu.
 *
 * @package ajsab-tema-ai
 */
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label>
		<span class="screen-reader-text"><?php esc_html_e( 'Pretraga:', 'ajsab-tema-ai' ); ?></span>
		<input type="search" class="search-field" placeholder="<?php esc_attr_e( 'Pretraži sajt…', 'ajsab-tema-ai' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s">
	</label>
	<button type="submit" class="search-submit"><?php esc_html_e( 'Traži', 'ajsab-tema-ai' ); ?></button>
</form>
