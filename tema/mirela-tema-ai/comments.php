<?php
/**
 * Komentari.
 *
 * @package Mirela_Tema_AI
 */

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php
			$mirela_count = get_comments_number();
			/* translators: %s: broj komentara */
			printf( esc_html( _n( '%s komentar', '%s komentara', $mirela_count, 'mirela-tema-ai' ) ), esc_html( number_format_i18n( $mirela_count ) ) );
			?>
		</h2>

		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 48,
				)
			);
			?>
		</ol>

		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p class="no-comments"><?php esc_html_e( 'Komentari su zatvoreni.', 'mirela-tema-ai' ); ?></p>
	<?php endif; ?>

	<?php comment_form(); ?>
</section>
