<?php
/**
 * Lista komentara i forma "Leave a Comment".
 *
 * @package ajsab-tema-ai
 */

if ( post_password_required() ) {
	return;
}
?>

<section id="comments" class="komentari">

	<?php if ( have_comments() ) : ?>
		<h2 class="komentari-naslov">
			<?php
			$broj = get_comments_number();
			/* translators: %s: broj komentara */
			printf( esc_html( _n( '%s komentar', '%s komentara', $broj, 'ajsab-tema-ai' ) ), esc_html( number_format_i18n( $broj ) ) );
			?>
		</h2>

		<ol class="lista-komentara">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 40,
				)
			);
			?>
		</ol>

		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p><?php esc_html_e( 'Komentari su zatvoreni.', 'ajsab-tema-ai' ); ?></p>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'title_reply'   => __( 'Leave a Comment', 'ajsab-tema-ai' ),
			'label_submit'  => __( 'Post Comment', 'ajsab-tema-ai' ),
			'comment_field' => '<p class="comment-form-comment"><label for="comment" class="screen-reader-text">' . esc_html__( 'Komentar', 'ajsab-tema-ai' ) . '</label><textarea id="comment" name="comment" rows="8" required placeholder="' . esc_attr__( 'Type here..', 'ajsab-tema-ai' ) . '"></textarea></p>',
		)
	);
	?>
</section>
