<?php
/**
 * Poruka kada nema rezultata.
 *
 * @package Mirela_Tema_AI
 */

?>
<div class="no-results">
	<?php if ( is_search() ) : ?>
		<p><?php esc_html_e( 'Nema rezultata za ovu pretragu. Pokušajte sa drugim rečima.', 'mirela-tema-ai' ); ?></p>
		<?php get_search_form(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Ovde još nema sadržaja.', 'mirela-tema-ai' ); ?></p>
	<?php endif; ?>
</div>
