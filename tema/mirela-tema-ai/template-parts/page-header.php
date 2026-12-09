<?php
/**
 * Traka sa naslovom na unutrašnjim stranicama.
 *
 * Argumenti: title (string, HTML dozvoljen), description (string), meta (bool).
 *
 * @package Mirela_Tema_AI
 */

$mirela_args = wp_parse_args(
	$args,
	array(
		'title'       => '',
		'description' => '',
		'meta'        => false,
	)
);
?>
<header class="page-header">
	<div class="container container--narrow">
		<h1 class="page-header__title"><?php echo wp_kses_post( $mirela_args['title'] ); ?></h1>
		<?php if ( $mirela_args['meta'] ) : ?>
			<?php mirela_entry_meta(); ?>
		<?php endif; ?>
		<?php if ( $mirela_args['description'] ) : ?>
			<div class="page-header__desc"><?php echo wp_kses_post( $mirela_args['description'] ); ?></div>
		<?php endif; ?>
	</div>
</header>
