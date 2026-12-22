<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post();
	?>
	<div class="container page-wrap narrow">
		<span class="eyebrow"><?php esc_html_e( 'SERVICE', 'siara-ai' ); ?></span>
		<h1 class="page-title"><?php the_title(); ?></h1>
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="entry-thumb"><?php the_post_thumbnail( 'large' ); ?></div>
		<?php endif; ?>
		<div class="entry-content"><?php the_content(); ?></div>
		<p><?php siara_button( __( 'Get in Touch', 'siara-ai' ), siara_section_url( siara_get( 'cta_btn_url' ) ), 'btn-dark' ); ?></p>
	</div>
	<?php
endwhile;
get_footer();
