<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<div class="container page-wrap narrow" style="text-align:center">
	<h1 class="page-title">404</h1>
	<p><?php esc_html_e( 'The page you are looking for does not exist.', 'siara-ai' ); ?></p>
	<?php siara_button( __( 'Back to Home', 'siara-ai' ), home_url( '/' ), 'btn-dark' ); ?>
</div>
<?php get_footer(); ?>
