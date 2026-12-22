<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search…', 'siara-ai' ); ?>">
	<button type="submit" class="btn btn-dark btn-sm"><?php esc_html_e( 'Search', 'siara-ai' ); ?></button>
</form>
