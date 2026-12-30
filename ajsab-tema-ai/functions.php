<?php
/**
 * Funkcije teme Ajsab Tema AI.
 *
 * @package ajsab-tema-ai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Osnovna podešavanja teme.
 */
function ajsab_setup() {
	// WordPress sam ubacuje <title> u <head>.
	add_theme_support( 'title-tag' );

	// Istaknuta slika (featured image) za postove.
	add_theme_support( 'post-thumbnails' );

	// RSS linkovi u <head>.
	add_theme_support( 'automatic-feed-links' );

	// HTML5 markup za forme, komentare, galerije.
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	// Gutenberg: široke slike i stilovi blokova.
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );

	// Logo umesto naslova sajta (opciono, iz Customizera).
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 200,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// Lokacija menija u headeru.
	register_nav_menus(
		array(
			'glavni' => __( 'Glavni meni', 'ajsab-tema-ai' ),
		)
	);
}
add_action( 'after_setup_theme', 'ajsab_setup' );

/**
 * Učitavanje CSS i JS fajlova.
 */
function ajsab_skripte() {
	$verzija = wp_get_theme()->get( 'Version' );

	wp_enqueue_style( 'ajsab-stil', get_stylesheet_uri(), array(), $verzija );

	wp_enqueue_script(
		'ajsab-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		$verzija,
		true
	);

	// Skripta za odgovaranje na komentare (dugme "Reply").
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'ajsab_skripte' );

/**
 * Kraći izvod na karticama i "[...]" na kraju.
 */
function ajsab_duzina_izvoda() {
	return 25;
}
add_filter( 'excerpt_length', 'ajsab_duzina_izvoda' );

function ajsab_kraj_izvoda() {
	return ' [&hellip;]';
}
add_filter( 'excerpt_more', 'ajsab_kraj_izvoda' );

/**
 * Ispis kategorija posta kao linkova.
 */
function ajsab_kategorije() {
	$kategorije = get_the_category_list( ', ' );
	if ( $kategorije ) {
		echo '<div class="kategorije">' . $kategorije . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}

/**
 * Ispis meta podataka: autor / datum.
 *
 * @param bool $sa_by Da li da ispiše "By" ispred autora (na pojedinačnom postu).
 */
function ajsab_meta( $sa_by = false ) {
	$autor = sprintf(
		'<a href="%1$s">%2$s</a>',
		esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ),
		esc_html( get_the_author() )
	);

	$datum = sprintf(
		'<time datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() )
	);

	echo '<div class="meta">';
	if ( $sa_by ) {
		echo esc_html__( 'By', 'ajsab-tema-ai' ) . ' ';
	}
	echo $autor . ' / ' . $datum; // phpcs:ignore WordPress.Security.EscapeOutput
	echo '</div>';
}

/**
 * Prikaz jedne kartice posta (koristi se na početnoj, arhivama i pretrazi).
 */
function ajsab_kartica() {
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'kartica' ); ?>>
		<?php if ( has_post_thumbnail() ) : ?>
			<a class="kartica-slika" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
				<?php the_post_thumbnail( 'medium_large' ); ?>
			</a>
		<?php endif; ?>

		<?php ajsab_kategorije(); ?>

		<h2 class="kartica-naslov">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>

		<?php ajsab_meta(); ?>

		<div class="kartica-izvod">
			<?php the_excerpt(); ?>
		</div>
	</article>
	<?php
}

/**
 * Rezervni meni: ako meni nije napravljen u Appearance → Menus,
 * prikazuju se sve objavljene stranice.
 */
function ajsab_rezervni_meni() {
	echo '<ul id="glavni-meni-lista">';
	wp_list_pages(
		array(
			'title_li' => '',
			'depth'    => 2,
		)
	);
	echo '</ul>';
}
