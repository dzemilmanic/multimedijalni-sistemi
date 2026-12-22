<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<section class="services">
	<div class="container">
		<div class="section-head">
			<span class="eyebrow"><?php echo esc_html( siara_get( 'services_label' ) ); ?></span>
			<h1><?php echo esc_html( siara_get( 'services_title' ) ); ?></h1>
			<p><?php echo esc_html( siara_get( 'services_text' ) ); ?></p>
		</div>
		<div class="services-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/card', 'service' );
			endwhile;
			?>
		</div>
		<?php the_posts_pagination(); ?>
	</div>
</section>
<?php get_footer(); ?>
