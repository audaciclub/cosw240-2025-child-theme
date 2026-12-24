<?php
/**
 * Site pages (artists, music, genres, about, contact, blog), the genre list, shared card and player pop-up.
 */

add_action( 'init', 'audaci_genres', 20 );
function audaci_genres() {
	if ( ! taxonomy_exists( 'genre' ) ) {
		register_taxonomy( 'genre', array( 'artist', 'release' ), array(
			'labels'            => array( 'name' => 'Genres', 'singular_name' => 'Genre', 'add_new_item' => 'Add Genre' ),
			'public'            => true,
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'genre' ),
		) );
	}
	register_taxonomy_for_object_type( 'genre', 'artist' );
	register_taxonomy_for_object_type( 'genre', 'release' );
}

// Runs once: starter genres and any missing page. Existing pages are left alone.
add_action( 'init', 'audaci_seed_pages', 30 );
function audaci_seed_pages() {
	if ( get_option( 'audaci_pages_seeded' ) ) {
		return;
	}
	update_option( 'audaci_pages_seeded', 1 );
	wp_get_theme()->delete_pattern_cache(); // So the new page layouts show straight away.
	foreach ( array( 'Amapiano', 'Afro House', 'Afrobeats', 'R&B / Soul' ) as $genre ) {
		if ( ! term_exists( $genre, 'genre' ) ) {
			wp_insert_term( $genre, 'genre' );
		}
	}
	$p     = function ( $text ) {
		return "<!-- wp:paragraph -->\n<p>$text</p>\n<!-- /wp:paragraph -->\n";
	};
	$pages = array(
		'artists'  => array( 'Artists', '' ),
		'music'    => array( 'Music', '' ),
		'genres'   => array( 'Genres', '' ),
		'blog'     => array( 'Blog', '' ),
		'about-us' => array( 'About Us', $p( 'Audaci Records is an independent music label connecting R&amp;B and contemporary African music: Amapiano, Afro House, Afrobeats and soul.' ) . $p( 'We develop voices, release records and build new pathways between artists and audiences, from Los Angeles to Gauteng.' ) ),
		'contact'  => array( 'Contact', $p( 'Label contact details are coming soon. Follow your favourite artists below.' ) ),
	);
	foreach ( $pages as $slug => $page ) {
		if ( ! get_page_by_path( $slug ) ) {
			wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $page[0], 'post_content' => $page[1] ) );
		}
	}
	flush_rewrite_rules( false );
}

// One card for archives and search: image (or initial), type, title.
function audaci_card( $post, $label = '' ) {
	$title = get_the_title( $post );
	$image = get_the_post_thumbnail( $post, 'medium_large', array( 'alt' => '', 'sizes' => '(min-width:700px) 25vw, 50vw' ) );
	if ( ! $image ) {
		$avatar = 'assets/img/avatar-' . get_post_field( 'post_name', $post ) . '.webp';
		$image  = 'artist' === get_post_type( $post ) && file_exists( get_theme_file_path( $avatar ) )
			? sprintf( '<img src="%s" alt="" loading="lazy">', esc_url( get_theme_file_uri( $avatar ) ) )
			: sprintf( '<span class="card__initial" aria-hidden="true">%s</span>', esc_html( mb_substr( html_entity_decode( $title ), 0, 1 ) ) );
	}
	printf( '<li><a class="card" href="%s"><span class="card__img">%s</span>%s<strong>%s</strong></a></li>', esc_url( get_permalink( $post ) ), $image, $label ? '<small>' . esc_html( $label ) . '</small>' : '', esc_html( html_entity_decode( $title ) ) ); // phpcs:ignore
}

function audaci_grid( $posts, $empty ) {
	if ( ! $posts ) {
		printf( '<p class="hub__empty">%s</p>', esc_html( $empty ) );
		return;
	}
	echo '<ul class="cards">';
	foreach ( $posts as $post ) {
		$type = get_post_type( $post );
		audaci_card( $post, 'release' === $type ? (string) get_post_meta( $post->ID, 'release_format', true ) : ( 'track' === $type ? 'Track' : ( 'artist' === $type ? 'Artist' : ( 'post' === $type ? get_the_date( 'M j, Y', $post ) : '' ) ) ) );
	}
	echo '</ul>';
}

// Audaci artists only, A to Z.
function audaci_artists( $args = array() ) {
	$all = get_posts( array_merge( array( 'post_type' => 'artist', 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC' ), $args ) );
	return array_values( array_filter( $all, function ( $a ) {
		return ! audaci_is_collaborator( $a->ID );
	} ) );
}

add_action( 'wp_enqueue_scripts', 'audaci_site_assets', 40 );
function audaci_site_assets() {
	foreach ( array( 'css/pages.css', 'js/site.js' ) as $file ) {
		$path = get_theme_file_path( "assets/$file" );
		if ( 'css/pages.css' === $file ) {
			wp_enqueue_style( 'audaci-pages', get_theme_file_uri( "assets/$file" ), array(), filemtime( $path ) );
		} else {
			wp_enqueue_script( 'audaci-site', get_theme_file_uri( "assets/$file" ), array(), filemtime( $path ), true );
		}
	}
}

// Phone previews: a phone cannot reach a ".local" name, so send file addresses without the host.
// Only ".local" addresses match, so this does nothing on a staging or live site.
add_action( 'template_redirect', 'audaci_relative_files', 0 );
function audaci_relative_files() {
	ob_start( function ( $html ) {
		return preg_replace( '~(?:https?:)?//[a-z0-9.-]+\.local(?::\d+)?(?=/wp-(?:content|includes)/)~i', '', $html );
	} );
}
