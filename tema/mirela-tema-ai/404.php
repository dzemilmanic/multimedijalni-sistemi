<?php
/**
 * Stranica nije pronađena.
 *
 * @package Mirela_Tema_AI
 */

get_header();

get_template_part( 'template-parts/page-header', null, array( 'title' => esc_html__( 'Stranica nije pronađena', 'mirela-tema-ai' ) ) );
?>
<div class="container container--narrow section-pad error-404">
	<p class="error-404__code">404</p>
	<p><?php esc_html_e( 'Stranica koju tražite ne postoji ili je premeštena. Probajte pretragu ili se vratite na početnu.', 'mirela-tema-ai' ); ?></p>
	<?php get_search_form(); ?>
	<p><a class="btn btn--solid" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Na početnu', 'mirela-tema-ai' ); ?></a></p>
</div>
<?php
get_footer();
