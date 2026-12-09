<?php
/**
 * Podešavanja teme u Customizeru (Izgled → Prilagodi).
 *
 * @package Mirela_Tema_AI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Podrazumevane vrednosti svih podešavanja.
 *
 * @return array
 */
function mirela_defaults() {
	return array(
		// Gornja traka.
		'phone'                => '(555) 555-1234',
		'email'                => 'info@example.com',
		'social_x'             => '#',
		'social_facebook'      => '#',
		'social_linkedin'      => '#',
		'social_youtube'       => '#',
		'social_instagram'     => '#',
		'social_tiktok'        => '#',
		'social_pinterest'     => '#',
		// Header.
		'header_btn_text'      => __( 'Zakaži konsultacije', 'mirela-tema-ai' ),
		'header_btn_url'       => '#',
		'sticky_header'        => true,
		// Hero.
		'show_hero'            => true,
		'hero_tagline'         => __( 'Gde bolji automobili sreću bolju uslugu!', 'mirela-tema-ai' ),
		'hero_title'           => __( 'Prestige Motors', 'mirela-tema-ai' ),
		'hero_subtitle'        => __( 'Transparentne cene', 'mirela-tema-ai' ),
		'hero_text'            => __( 'Otkrijte kvalitetna vozila, odličnu vrednost i kupovinu prilagođenu vama. Pregledajte našu pažljivo odabranu ponudu novih i polovnih automobila, uporedite opcije i pronađite vozilo koje odgovara vašem stilu života, potrebama i budžetu.', 'mirela-tema-ai' ),
		'hero_btn1_text'       => __( 'Naše usluge', 'mirela-tema-ai' ),
		'hero_btn1_url'        => '#',
		'hero_btn2_text'       => __( 'O nama', 'mirela-tema-ai' ),
		'hero_btn2_url'        => '#',
		'hero_img_left'        => '',
		'hero_img_center'      => '',
		'hero_img_right'       => '',
		// Poziv na akciju.
		'show_cta'             => true,
		'cta_section_subtitle' => __( 'Kratak opis sekcije ispod.', 'mirela-tema-ai' ),
		'cta_section_title'    => __( 'Poziv na akciju', 'mirela-tema-ai' ),
		'cta_image'            => '',
		'cta_title'            => __( 'Naslov poziva na akciju', 'mirela-tema-ai' ),
		'cta_text'             => __( 'Ovo je važna objava ili događaj na koji posetioci treba da obrate pažnju. Ovde možete dodati bilo koji važan sadržaj. Ako vas zanima više detalja, kliknite na dugme ispod.', 'mirela-tema-ai' ),
		'cta_btn_text'         => __( 'Saznaj više', 'mirela-tema-ai' ),
		'cta_btn_url'          => '#',
		// Najnoviji članci.
		'show_posts'           => true,
		'posts_subtitle'       => __( 'Najnoviji tekstovi sa našeg bloga', 'mirela-tema-ai' ),
		'posts_title'          => __( 'Najnoviji članci', 'mirela-tema-ai' ),
		'posts_count'          => 3,
		// Boje.
		'accent_color'         => '#e23c13',
		'gold_color'           => '#f0a020',
		// Footer.
		'footer_text'          => __( 'Sva prava zadržana.', 'mirela-tema-ai' ),
		'show_credit'          => true,
	);
}

/**
 * Čitanje podešavanja sa podrazumevanom vrednošću.
 *
 * @param string $key Ključ podešavanja.
 * @return mixed
 */
function mirela_mod( $key ) {
	$defaults = mirela_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( $key, $default );
}

/**
 * Čišćenje checkbox vrednosti.
 *
 * @param mixed $value Vrednost.
 * @return bool
 */
function mirela_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/**
 * Registracija sekcija, podešavanja i kontrola.
 *
 * @param WP_Customize_Manager $wp_customize Customizer objekat.
 */
function mirela_customize_register( $wp_customize ) {
	$defaults = mirela_defaults();

	$wp_customize->add_panel(
		'mirela_panel',
		array(
			'title'    => __( 'Mirela Tema – opcije', 'mirela-tema-ai' ),
			'priority' => 30,
		)
	);

	$sections = array(
		'mirela_topbar' => __( 'Gornja traka', 'mirela-tema-ai' ),
		'mirela_header' => __( 'Header', 'mirela-tema-ai' ),
		'mirela_hero'   => __( 'Početna: glavni baner', 'mirela-tema-ai' ),
		'mirela_cta'    => __( 'Početna: poziv na akciju', 'mirela-tema-ai' ),
		'mirela_posts'  => __( 'Početna: najnoviji članci', 'mirela-tema-ai' ),
		'mirela_footer' => __( 'Footer', 'mirela-tema-ai' ),
	);
	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section( $id, array( 'title' => $title, 'panel' => 'mirela_panel' ) );
	}

	/*
	 * Spisak kontrola: ključ => array( sekcija, tip, natpis ).
	 * Tipovi: text, textarea, url, email, checkbox, number, image, color.
	 */
	$fields = array(
		'phone'                => array( 'mirela_topbar', 'text', __( 'Telefon', 'mirela-tema-ai' ) ),
		'email'                => array( 'mirela_topbar', 'email', __( 'Email', 'mirela-tema-ai' ) ),
		'social_x'             => array( 'mirela_topbar', 'url', 'X (Twitter)' ),
		'social_facebook'      => array( 'mirela_topbar', 'url', 'Facebook' ),
		'social_linkedin'      => array( 'mirela_topbar', 'url', 'LinkedIn' ),
		'social_youtube'       => array( 'mirela_topbar', 'url', 'YouTube' ),
		'social_instagram'     => array( 'mirela_topbar', 'url', 'Instagram' ),
		'social_tiktok'        => array( 'mirela_topbar', 'url', 'TikTok' ),
		'social_pinterest'     => array( 'mirela_topbar', 'url', 'Pinterest' ),

		'header_btn_text'      => array( 'mirela_header', 'text', __( 'Tekst dugmeta u headeru', 'mirela-tema-ai' ) ),
		'header_btn_url'       => array( 'mirela_header', 'url', __( 'Link dugmeta u headeru', 'mirela-tema-ai' ) ),
		'sticky_header'        => array( 'mirela_header', 'checkbox', __( 'Header ostaje na vrhu pri skrolovanju', 'mirela-tema-ai' ) ),

		'show_hero'            => array( 'mirela_hero', 'checkbox', __( 'Prikaži glavni baner', 'mirela-tema-ai' ) ),
		'hero_tagline'         => array( 'mirela_hero', 'text', __( 'Mali natpis (kurziv)', 'mirela-tema-ai' ) ),
		'hero_title'           => array( 'mirela_hero', 'text', __( 'Naslov', 'mirela-tema-ai' ) ),
		'hero_subtitle'        => array( 'mirela_hero', 'text', __( 'Podnaslov (akcentna boja)', 'mirela-tema-ai' ) ),
		'hero_text'            => array( 'mirela_hero', 'textarea', __( 'Opis', 'mirela-tema-ai' ) ),
		'hero_btn1_text'       => array( 'mirela_hero', 'text', __( 'Prvo dugme – tekst', 'mirela-tema-ai' ) ),
		'hero_btn1_url'        => array( 'mirela_hero', 'url', __( 'Prvo dugme – link', 'mirela-tema-ai' ) ),
		'hero_btn2_text'       => array( 'mirela_hero', 'text', __( 'Drugo dugme – tekst', 'mirela-tema-ai' ) ),
		'hero_btn2_url'        => array( 'mirela_hero', 'url', __( 'Drugo dugme – link', 'mirela-tema-ai' ) ),
		'hero_img_left'        => array( 'mirela_hero', 'image', __( 'Slika levo', 'mirela-tema-ai' ) ),
		'hero_img_center'      => array( 'mirela_hero', 'image', __( 'Pozadina u sredini', 'mirela-tema-ai' ) ),
		'hero_img_right'       => array( 'mirela_hero', 'image', __( 'Slika desno', 'mirela-tema-ai' ) ),

		'show_cta'             => array( 'mirela_cta', 'checkbox', __( 'Prikaži sekciju', 'mirela-tema-ai' ) ),
		'cta_section_subtitle' => array( 'mirela_cta', 'text', __( 'Mali natpis iznad naslova sekcije', 'mirela-tema-ai' ) ),
		'cta_section_title'    => array( 'mirela_cta', 'text', __( 'Naslov sekcije', 'mirela-tema-ai' ) ),
		'cta_image'            => array( 'mirela_cta', 'image', __( 'Slika', 'mirela-tema-ai' ) ),
		'cta_title'            => array( 'mirela_cta', 'text', __( 'Naslov u bloku', 'mirela-tema-ai' ) ),
		'cta_text'             => array( 'mirela_cta', 'textarea', __( 'Tekst', 'mirela-tema-ai' ) ),
		'cta_btn_text'         => array( 'mirela_cta', 'text', __( 'Dugme – tekst', 'mirela-tema-ai' ) ),
		'cta_btn_url'          => array( 'mirela_cta', 'url', __( 'Dugme – link', 'mirela-tema-ai' ) ),

		'show_posts'           => array( 'mirela_posts', 'checkbox', __( 'Prikaži sekciju', 'mirela-tema-ai' ) ),
		'posts_subtitle'       => array( 'mirela_posts', 'text', __( 'Mali natpis', 'mirela-tema-ai' ) ),
		'posts_title'          => array( 'mirela_posts', 'text', __( 'Naslov sekcije', 'mirela-tema-ai' ) ),
		'posts_count'          => array( 'mirela_posts', 'number', __( 'Broj članaka', 'mirela-tema-ai' ) ),

		'accent_color'         => array( 'colors', 'color', __( 'Akcentna boja (dugmad, naslovi)', 'mirela-tema-ai' ) ),
		'gold_color'           => array( 'colors', 'color', __( 'Druga boja (naslovi članaka, kurziv)', 'mirela-tema-ai' ) ),

		'footer_text'          => array( 'mirela_footer', 'text', __( 'Tekst autorskih prava', 'mirela-tema-ai' ) ),
		'show_credit'          => array( 'mirela_footer', 'checkbox', __( 'Prikaži naziv teme i WordPress', 'mirela-tema-ai' ) ),
	);

	$sanitizers = array(
		'text'     => 'sanitize_text_field',
		'textarea' => 'sanitize_textarea_field',
		'url'      => 'esc_url_raw',
		'email'    => 'sanitize_email',
		'checkbox' => 'mirela_sanitize_checkbox',
		'number'   => 'absint',
		'image'    => 'esc_url_raw',
		'color'    => 'sanitize_hex_color',
	);

	foreach ( $fields as $key => $field ) {
		list( $section, $type, $label ) = $field;

		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => $sanitizers[ $type ],
			)
		);

		if ( 'image' === $type ) {
			$wp_customize->add_control(
				new WP_Customize_Image_Control( $wp_customize, $key, array( 'label' => $label, 'section' => $section ) )
			);
		} elseif ( 'color' === $type ) {
			$wp_customize->add_control(
				new WP_Customize_Color_Control( $wp_customize, $key, array( 'label' => $label, 'section' => $section ) )
			);
		} else {
			$args = array(
				'label'   => $label,
				'section' => $section,
				'type'    => $type,
			);
			if ( 'number' === $type ) {
				$args['input_attrs'] = array( 'min' => 1, 'max' => 12 );
			}
			$wp_customize->add_control( $key, $args );
		}
	}

	$wp_customize->get_section( 'mirela_topbar' )->description = __( 'Ostavite polje prazno da se ikonica ne prikazuje.', 'mirela-tema-ai' );
}
add_action( 'customize_register', 'mirela_customize_register' );

/**
 * CSS promenljive iz izabranih boja.
 *
 * @return string
 */
function mirela_customizer_css() {
	$accent = sanitize_hex_color( mirela_mod( 'accent_color' ) );
	$gold   = sanitize_hex_color( mirela_mod( 'gold_color' ) );
	$css    = ':root{';
	if ( $accent ) {
		$css .= '--mt-accent:' . $accent . ';';
	}
	if ( $gold ) {
		$css .= '--mt-gold:' . $gold . ';';
	}
	return $css . '}';
}
