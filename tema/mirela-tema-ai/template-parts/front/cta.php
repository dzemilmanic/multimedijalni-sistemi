<?php
/**
 * Sekcija „Poziv na akciju": slika levo, tekst i dugme desno.
 *
 * @package Mirela_Tema_AI
 */

$mirela_cta_image = mirela_mod( 'cta_image' );
?>
<section class="cta-section">
	<?php mirela_section_heading( mirela_mod( 'cta_section_subtitle' ), mirela_mod( 'cta_section_title' ) ); ?>

	<div class="cta">
		<div class="cta__media<?php echo $mirela_cta_image ? '' : ' is-empty'; ?>"<?php echo $mirela_cta_image ? ' style="background-image:url(\'' . esc_url( $mirela_cta_image ) . '\')"' : ''; ?>></div>

		<div class="cta__body reveal">
			<?php if ( mirela_mod( 'cta_title' ) ) : ?>
				<h3 class="cta__title"><?php echo esc_html( mirela_mod( 'cta_title' ) ); ?></h3>
			<?php endif; ?>

			<?php if ( mirela_mod( 'cta_text' ) ) : ?>
				<p class="cta__text"><?php echo esc_html( mirela_mod( 'cta_text' ) ); ?></p>
			<?php endif; ?>

			<?php if ( mirela_mod( 'cta_btn_text' ) ) : ?>
				<p><a class="btn btn--outline" href="<?php echo esc_url( mirela_mod( 'cta_btn_url' ) ); ?>"><?php echo esc_html( mirela_mod( 'cta_btn_text' ) ); ?></a></p>
			<?php endif; ?>
		</div>
	</div>
</section>
