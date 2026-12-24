<?php
/**
 * COSW240 child theme functions and Audaci foundation assets.
 */

// COSW240: preserve Bio Page setup and editor stylesheet.
add_action( 'after_setup_theme', 'cosw240_bio_setup' );
function cosw240_bio_setup() {
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/bio-page.css' );
}

// COSW240: preserve the metadata binding used by templates/bio-page.html.
add_action( 'init', 'cosw240_register_bio_title' );
function cosw240_register_bio_title() {
	add_post_type_support( 'page', 'custom-fields' );
	register_post_meta(
		'page',
		'cosw240_bio_title',
		array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
}

// COSW240: preserve conditional loading of Bio Page styles.
add_action( 'wp_enqueue_scripts', 'cosw240_enqueue_bio_styles' );
function cosw240_enqueue_bio_styles() {
	if ( ! is_page_template( 'bio-page' ) ) {
		return;
	}
	$relative_path = 'assets/css/bio-page.css';
	$path = get_theme_file_path( $relative_path );
	if ( ! file_exists( $path ) ) {
		return;
	}
	wp_enqueue_style(
		'cosw240-bio-page',
		get_theme_file_uri( $relative_path ),
		array( 'audaci-foundation' ),
		filemtime( $path )
	);
}

// Audaci: enqueue the child theme's foundational CSS on the front end.
add_action( 'wp_enqueue_scripts', 'audaci_enqueue_foundation', 20 );
function audaci_enqueue_foundation() {
	$relative_path = 'style.css';
	$path = get_stylesheet_directory() . '/' . $relative_path;
	wp_enqueue_style(
		'audaci-foundation',
		get_stylesheet_directory_uri() . '/' . $relative_path,
		array(),
		file_exists( $path ) ? filemtime( $path ) : wp_get_theme()->get( 'Version' )
	);
}

// Audaci v2: global tokens/base/wp adapters, plus per-template CSS.
add_action( 'wp_enqueue_scripts', 'audaci_enqueue_v2', 30 );
function audaci_enqueue_v2() {
	$files = array( 'tokens', 'base', 'wp' );
	if ( is_front_page() ) {
		$files = array_merge( $files, array( 'hero', 'home' ) );
	} elseif ( is_singular( 'artist' ) ) {
		$files = array_merge( $files, array( 'hero', 'artist' ) );
	} elseif ( is_singular( array( 'release', 'track' ) ) ) {
		$files[] = 'release';
	} elseif ( is_404() ) {
		$files[] = 'legacy-404';
	}
	$prev = 'audaci-foundation';
	foreach ( $files as $f ) {
		$rel  = "assets/css/{$f}.css";
		$path = get_theme_file_path( $rel );
		if ( ! file_exists( $path ) ) {
			continue;
		}
		wp_enqueue_style( "audaci-{$f}", get_theme_file_uri( $rel ), array( $prev ), filemtime( $path ) );
		$prev = "audaci-{$f}";
	}
}
function audaci_register_portfolio_cpt() {
    register_post_type( 'portfolio', array(
        'labels' => array(
            'name'          => 'Portfolio',
            'singular_name' => 'Portfolio Item',
            'add_new_item'  => 'Add New Portfolio Item',
            'edit_item'     => 'Edit Portfolio Item',
            'all_items'     => 'All Portfolio Items',
        ),
        'public'       => true,
        'has_archive'  => 'portfolios',
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-portfolio',
        'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'rewrite'      => array( 'slug' => 'portfolio' ),
    ) );
}
add_action( 'init', 'audaci_register_portfolio_cpt' );

// Audaci: roster for the artist menus. Swap for a CPT query once Airtable sync is in place.
function audaci_roster() {
	return array(
		'casanova'          => 'Casanova',
		'chris-melo'        => 'Chris Melo',
		'elle-b'            => 'Elle B',
		'kaythedj'          => 'KaytheDJ',
		'keaevo'            => 'KeaEvo',
		'nathi501'          => 'Nathi501',
		'sbo-da-musical-chef' => 'Sbo Da Musical Chef',
		'smash-keys'        => 'Smash Keys',
		'teekay-rsa'        => 'Teekay RSA',
	);
}
function audaci_artist_links() {
	foreach ( audaci_roster() as $slug => $name ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( home_url( "/artist/{$slug}/" ) ), esc_html( $name ) );
	}
}

require_once get_theme_file_path( 'inc/artist.php' );
require_once get_theme_file_path( 'inc/talent.php' );
require_once get_theme_file_path( 'inc/release.php' );
require_once get_theme_file_path( 'inc/track.php' );
require_once get_theme_file_path( 'inc/f4f.php' );
require_once get_theme_file_path( 'inc/pages.php' );
require_once get_theme_file_path( 'inc/contact.php' );
require_once get_theme_file_path( 'inc/invite.php' );
