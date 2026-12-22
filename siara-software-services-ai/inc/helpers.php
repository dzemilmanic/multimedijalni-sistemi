<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Podrazumijevane vrijednosti za Customizer */
function siara_defaults() {
	return array(
		'header_btn_text' => __( 'Get Started', 'siara-ai' ),
		'header_btn_url'  => '#contact',

		'hero_eyebrow'    => __( 'INNOVATE. BUILD. SCALE.', 'siara-ai' ),
		'hero_title'      => __( 'Smart Software Solutions for Modern Business', 'siara-ai' ),
		'hero_text'       => __( 'We design and develop powerful digital solutions that streamline operations, enhance user experiences, and accelerate your business growth.', 'siara-ai' ),
		'hero_btn_text'   => __( 'Explore Services', 'siara-ai' ),
		'hero_btn_url'    => '#services',
		'hero_video_text' => __( 'Watch Intro', 'siara-ai' ),
		'hero_video_url'  => '',
		'hero_image'      => '',

		'cta_title'       => __( "Let's Build Something Amazing Together", 'siara-ai' ),
		'cta_text'        => __( 'Have a project in mind? Let\'s connect and turn your ideas into powerful digital solutions.', 'siara-ai' ),
		'cta_btn_text'    => __( 'Get in Touch', 'siara-ai' ),
		'cta_btn_url'     => '#contact',

		'stat1_value'     => 150, 'stat1_suffix' => '+', 'stat1_label' => __( 'Projects Completed', 'siara-ai' ),
		'stat2_value'     => 98,  'stat2_suffix' => '+', 'stat2_label' => __( 'Happy Clients', 'siara-ai' ),
		'stat3_value'     => 5,   'stat3_suffix' => '+', 'stat3_label' => __( 'Years of Experience', 'siara-ai' ),

		'services_label'  => __( 'SERVICES OFFER', 'siara-ai' ),
		'services_title'  => __( 'Solutions That Drive Success', 'siara-ai' ),
		'services_text'   => __( 'We offer end-to-end software services tailored to solve real business challenges and deliver measurable results.', 'siara-ai' ),
		'services_count'  => 3,

		'footer_text'     => '',
		'color_primary'   => '#5b5bff',
		'color_dark'      => '#000000',
	);
}

/** Vrati vrijednost iz Customizera (sa fallbackom na default) */
function siara_get( $key ) {
	$defaults = siara_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( $key, $default );
}

/** Pretvori YouTube/Vimeo link u embed URL (ili vrati prazno) */
function siara_video_embed_url( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) { return ''; }

	if ( preg_match( '~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $m ) ) {
		return 'https://www.youtube.com/embed/' . $m[1] . '?rel=0&autoplay=1';
	}
	if ( preg_match( '~vimeo\.com/(?:video/)?(\d+)~', $url, $m ) ) {
		return 'https://player.vimeo.com/video/' . $m[1] . '?autoplay=1';
	}
	return '';
}

/** Inline SVG ikone */
function siara_icon( $name ) {
	$icons = array(
		'arrow'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>',
		'play'    => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>',
		'plane'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 2 11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg>',
		'briefcase' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M10 3a2 2 0 0 0-2 2v1H5a2 2 0 0 0-2 2v3h18V8a2 2 0 0 0-2-2h-3V5a2 2 0 0 0-2-2h-4zm0 2h4v1h-4V5zM3 13v5a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-5h-7v1h-4v-1H3z"/></svg>',
		'users'   => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="12" cy="7" r="3.2"/><circle cx="5.5" cy="9" r="2.4"/><circle cx="18.5" cy="9" r="2.4"/><path d="M12 12c-3.3 0-6 1.8-6 4.2V19h12v-2.8C18 13.8 15.3 12 12 12zM5.5 12.5C3.5 12.7 2 13.9 2 15.5V18h3v-2.8c0-1 .4-1.9 1-2.7-.2 0-.3 0-.5 0zm13 0c-.2 0-.3 0-.5 0 .6.8 1 1.7 1 2.7V18h3v-2.5c0-1.6-1.5-2.8-3.5-3z"/></svg>',
		'trophy'  => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 3h10v2h3a1 1 0 0 1 1 1v2a4 4 0 0 1-4 4h-.3A5 5 0 0 1 13 14.9V17h3v3H8v-3h3v-2.1A5 5 0 0 1 7.3 12H7a4 4 0 0 1-4-4V6a1 1 0 0 1 1-1h3V3zM5 7v1a2 2 0 0 0 2 2V7H5zm14 0h-2v3a2 2 0 0 0 2-2V7z"/></svg>',
		'layers'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><ellipse cx="12" cy="9" rx="8" ry="4"/><path d="M4 9v4c0 2.2 3.6 4 8 4s8-1.8 8-4V9"/></svg>',
	);
	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/** Dugme sa strelicom */
function siara_button( $text, $url, $class = 'btn-dark' ) {
	if ( '' === trim( (string) $text ) ) { return; }
	printf(
		'<a class="btn %1$s" href="%2$s"><span>%3$s</span>%4$s</a>',
		esc_attr( $class ),
		esc_url( $url ),
		esc_html( $text ),
		siara_icon( 'arrow' ) // phpcs:ignore WordPress.Security.EscapeOutput
	);
}

/** Link ka sekciji: ako nismo na početnoj, prefiksiraj sa home URL */
function siara_section_url( $url ) {
	if ( 0 === strpos( $url, '#' ) && ! is_front_page() ) {
		return home_url( '/' . $url );
	}
	return $url;
}
