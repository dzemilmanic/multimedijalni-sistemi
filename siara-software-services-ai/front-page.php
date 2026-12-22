<?php
/**
 * Početna stranica: Hero + CTA/Stats + Services
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();

$video_embed = siara_video_embed_url( siara_get( 'hero_video_url' ) );
$hero_image  = siara_get( 'hero_image' );
?>

<!-- HERO -->
<section class="hero" id="home">
	<div class="container hero-grid">
		<div class="hero-content reveal">
			<span class="eyebrow"><?php echo esc_html( siara_get( 'hero_eyebrow' ) ); ?></span>
			<h1><?php echo esc_html( siara_get( 'hero_title' ) ); ?></h1>
			<p class="hero-text"><?php echo esc_html( siara_get( 'hero_text' ) ); ?></p>

			<div class="hero-actions">
				<?php siara_button( siara_get( 'hero_btn_text' ), siara_get( 'hero_btn_url' ), 'btn-dark' ); ?>

				<?php if ( $video_embed ) : ?>
					<button type="button" class="watch-intro" data-video="<?php echo esc_url( $video_embed ); ?>">
						<span class="play-circle"><?php echo siara_icon( 'play' ); // phpcs:ignore ?></span>
						<span class="watch-text"><?php echo esc_html( siara_get( 'hero_video_text' ) ); ?></span>
					</button>
				<?php endif; ?>
			</div>
		</div>

		<div class="hero-visual reveal">
			<span class="deco-hex" aria-hidden="true"></span>
			<span class="deco-dots" aria-hidden="true"></span>
			<div class="hero-image">
				<?php if ( $hero_image ) : ?>
					<img src="<?php echo esc_url( $hero_image ); ?>" alt="<?php echo esc_attr( siara_get( 'hero_title' ) ); ?>">
				<?php else : ?>
					<div class="hero-image__placeholder" aria-hidden="true"></div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<!-- CTA + STATS -->
<section class="cta-stats" id="about">
	<div class="cta-stats__grid">
		<div class="cta-block reveal">
			<span class="cta-icon"><?php echo siara_icon( 'plane' ); // phpcs:ignore ?></span>
			<h2><?php echo esc_html( siara_get( 'cta_title' ) ); ?></h2>
			<p><?php echo esc_html( siara_get( 'cta_text' ) ); ?></p>
			<?php siara_button( siara_get( 'cta_btn_text' ), siara_section_url( siara_get( 'cta_btn_url' ) ), 'btn-light' ); ?>
		</div>

		<div class="stats reveal">
			<?php
			$stat_icons = array( 1 => 'briefcase', 2 => 'users', 3 => 'trophy' );
			$stat_tones = array( 1 => 'tone-purple', 2 => 'tone-blue', 3 => 'tone-green' );
			for ( $i = 1; $i <= 3; $i++ ) :
				?>
				<div class="stat">
					<span class="stat-icon <?php echo esc_attr( $stat_tones[ $i ] ); ?>"><?php echo siara_icon( $stat_icons[ $i ] ); // phpcs:ignore ?></span>
					<div class="stat-number">
						<span class="counter" data-target="<?php echo esc_attr( (int) siara_get( "stat{$i}_value" ) ); ?>">0</span><span class="suffix"><?php echo esc_html( siara_get( "stat{$i}_suffix" ) ); ?></span>
					</div>
					<div class="stat-label"><?php echo esc_html( siara_get( "stat{$i}_label" ) ); ?></div>
				</div>
			<?php endfor; ?>
		</div>
	</div>
</section>

<!-- SERVICES -->
<section class="services" id="services">
	<div class="container">
		<div class="section-head reveal">
			<span class="eyebrow"><?php echo esc_html( siara_get( 'services_label' ) ); ?></span>
			<h2><?php echo esc_html( siara_get( 'services_title' ) ); ?></h2>
			<p><?php echo esc_html( siara_get( 'services_text' ) ); ?></p>
		</div>

		<div class="services-grid">
			<?php
			$services = new WP_Query( array(
				'post_type'      => 'service',
				'posts_per_page' => max( 1, (int) siara_get( 'services_count' ) ),
				'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
			) );

			if ( $services->have_posts() ) :
				while ( $services->have_posts() ) :
					$services->the_post();
					get_template_part( 'template-parts/card', 'service' );
				endwhile;
				wp_reset_postdata();
			else :
				// Demo kartice dok se ne dodaju prave usluge (bez nasumičnih fotografija).
				$demo = array(
					array( __( 'Web Development', 'siara-ai' ), __( 'Professional website development for businesses and startups.', 'siara-ai' ) ),
					array( __( 'Digital Marketing', 'siara-ai' ), __( 'Boost your brand’s visibility and engagement online.', 'siara-ai' ) ),
					array( __( 'Graphic Design', 'siara-ai' ), __( 'Creative and custom designs for all your branding needs.', 'siara-ai' ) ),
				);
				foreach ( $demo as $n => $item ) :
					?>
					<article class="service-card reveal">
						<div class="service-card__media service-card__media--placeholder tone-<?php echo (int) $n + 1; ?>">
							<span class="service-card__icon"><?php echo siara_icon( 'layers' ); // phpcs:ignore ?></span>
						</div>
						<div class="service-card__body">
							<h3><?php echo esc_html( $item[0] ); ?></h3>
							<p><?php echo esc_html( $item[1] ); ?></p>
							<?php if ( current_user_can( 'edit_theme_options' ) ) : ?>
								<a class="learn-more" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=service' ) ); ?>"><?php esc_html_e( 'Add real service', 'siara-ai' ); ?> <?php echo siara_icon( 'arrow' ); // phpcs:ignore ?></a>
							<?php endif; ?>
						</div>
					</article>
					<?php
				endforeach;
			endif;
			?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
