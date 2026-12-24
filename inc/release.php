<?php
/**
 * Releases: one post per single, EP or album. Cover art = featured image.
 */

add_action( 'init', 'audaci_register_release_cpt' );
function audaci_register_release_cpt() {
	register_post_type( 'release', array(
		'labels'       => array( 'name' => 'Releases', 'singular_name' => 'Release', 'add_new_item' => 'Add Release', 'featured_image' => 'Cover art', 'set_featured_image' => 'Set cover art' ),
		'public'       => true,
		'rewrite'      => array( 'slug' => 'release' ),
		'show_ui'      => true,
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-album',
		'supports'     => array( 'title', 'thumbnail', 'custom-fields' ),
	) );
}

add_action( 'acf/include_fields', 'audaci_release_fields' );
function audaci_release_fields() {
	$field = function ( $name, $label, $type = 'url', $extra = array() ) {
		return array_merge( array( 'key' => 'field_audaci_' . $name, 'name' => $name, 'label' => $label, 'type' => $type ), $extra );
	};
	acf_add_local_field_group( array(
		'key'          => 'group_audaci_release',
		'title'        => 'Release details',
		'show_in_rest' => 1,
		'location'     => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'release' ) ) ),
		'fields'       => array(
			$field( 'release_primary_artist', 'Primary artist (Audaci)', 'post_object', array( 'post_type' => array( 'artist' ), 'return_format' => 'id', 'required' => 1, 'allow_null' => 1 ) ),
			$field( 'release_additional_artists', 'Additional primary artists (max 2)', 'relationship', array( 'post_type' => array( 'artist' ), 'return_format' => 'id', 'filters' => array( 'search' ), 'max' => 2 ) ),
			$field( 'release_featured_artists', 'Featured artists', 'relationship', array( 'post_type' => array( 'artist' ), 'return_format' => 'id', 'filters' => array( 'search' ) ) ),
			$field( 'release_format', 'Format', 'select', array( 'choices' => array( 'Single' => 'Single', 'EP' => 'EP', 'Album' => 'Album' ) ) ),
			$field( 'release_date', 'Release date', 'date_picker', array( 'return_format' => 'Ymd' ) ),
			$field( 'release_upc', 'UPC', 'text' ),
			$field( 'release_tracks', 'Tracklist (drag into order)', 'relationship', array( 'required' => 1, 'min' => 1, 'post_type' => array( 'track' ), 'return_format' => 'id', 'filters' => array( 'search' ) ) ),
			$field( 'release_lead_track', 'Featured track (EP or album)', 'post_object', array( 'post_type' => array( 'track' ), 'return_format' => 'id', 'allow_null' => 1, 'instructions' => 'Highlighted at the top. Leave empty to use the first track.' ) ),
			$field( 'release_promo_reel', 'Promo reel (9:16 MP4)', 'file', array( 'return_format' => 'id', 'mime_types' => 'mp4,webm', 'instructions' => 'Short clip, ideally under 6 MB. Leave empty to show the full cover art instead.' ) ),
			$field( 'release_tiktok_sound_url', 'TikTok sound link' ),
			$field( 'release_spotify_url', 'Spotify' ),
			$field( 'release_audiomack_url', 'Audiomack' ),
			$field( 'release_apple_url', 'Apple Music' ),
			$field( 'release_youtube_url', 'YouTube' ),
			$field( 'release_beatport_url', 'Beatport' ),
		),
	) );
}

// An artist's releases, newest first.
function audaci_artist_releases( $artist_id ) {
	// Releases also count when the person is credited on one of their tracks.
	$credited = array(
		'relation' => 'OR',
		array( 'key' => 'track_primary_artist', 'value' => (int) $artist_id ),
		array( 'key' => 'track_additional_artists', 'value' => '"' . (int) $artist_id . '"', 'compare' => 'LIKE' ),
		array( 'key' => 'track_featured_artists', 'value' => '"' . (int) $artist_id . '"', 'compare' => 'LIKE' ),
	);
	$by_track = array();
	foreach ( get_posts( array( 'post_type' => 'track', 'numberposts' => -1, 'fields' => 'ids', 'meta_query' => $credited ) ) as $track_id ) {
		$by_track[] = array( 'key' => 'release_tracks', 'value' => '"' . $track_id . '"', 'compare' => 'LIKE' );
	}
	$releases = get_posts( array(
		'post_type'   => 'release',
		'numberposts' => -1,
		'meta_query'  => array(
			'relation' => 'OR',
			array( 'key' => 'release_primary_artist', 'value' => (int) $artist_id ),
			array( 'key' => 'release_additional_artists', 'value' => '"' . (int) $artist_id . '"', 'compare' => 'LIKE' ),
			array( 'key' => 'release_featured_artists', 'value' => '"' . (int) $artist_id . '"', 'compare' => 'LIKE' ),
			// Releases saved before the artist fields were split.
			array( 'key' => 'release_artists', 'value' => '"' . (int) $artist_id . '"', 'compare' => 'LIKE' ),
			...$by_track,
		),
	) );
	usort( $releases, function ( $a, $b ) {
		return strcmp( (string) get_post_meta( $b->ID, 'release_date', true ), (string) get_post_meta( $a->ID, 'release_date', true ) );
	} );
	return $releases;
}

// Each artist can hold only one role on a release.
add_filter( 'acf/validate_value/key=field_audaci_release_additional_artists', 'audaci_check_additional', 10, 2 );
function audaci_check_additional( $valid, $value ) {
	$primary = isset( $_POST['acf']['field_audaci_release_primary_artist'] ) ? (int) $_POST['acf']['field_audaci_release_primary_artist'] : 0;
	if ( true === $valid && $primary && in_array( $primary, array_map( 'intval', (array) $value ), true ) ) {
		return 'The primary artist is already credited. Remove them here.';
	}
	return $valid;
}

add_filter( 'acf/validate_value/key=field_audaci_release_featured_artists', 'audaci_check_featured', 10, 2 );
function audaci_check_featured( $valid, $value ) {
	$acf   = isset( $_POST['acf'] ) ? (array) $_POST['acf'] : array();
	$taken = array_merge( (array) ( $acf['field_audaci_release_primary_artist'] ?? array() ), (array) ( $acf['field_audaci_release_additional_artists'] ?? array() ) );
	if ( true === $valid && array_intersect( array_map( 'intval', (array) $value ), array_filter( array_map( 'intval', $taken ) ) ) ) {
		return 'A primary artist cannot also be featured.';
	}
	return $valid;
}

// Once the new fields are saved, drop the old combined list.
add_action( 'acf/save_post', 'audaci_clear_old_release_artists', 20 );
function audaci_clear_old_release_artists( $post_id ) {
	if ( 'release' === get_post_type( $post_id ) && get_post_meta( $post_id, 'release_primary_artist', true ) ) {
		delete_post_meta( $post_id, 'release_artists' );
	}
}

add_filter( 'acf/validate_value/key=field_audaci_release_lead_track', 'audaci_check_lead_track', 10, 2 );
function audaci_check_lead_track( $valid, $value ) {
	$tracks = isset( $_POST['acf']['field_audaci_release_tracks'] ) ? array_map( 'intval', (array) $_POST['acf']['field_audaci_release_tracks'] ) : array();
	if ( true === $valid && $value && ! in_array( (int) $value, $tracks, true ) ) {
		return 'Pick a featured track from this tracklist.';
	}
	return $valid;
}

add_action( 'wp_enqueue_scripts', 'audaci_release_script' );
function audaci_release_script() {
	if ( is_singular( array( 'release', 'track' ) ) ) {
		$path = get_theme_file_path( 'assets/js/release.js' );
		wp_enqueue_script( 'audaci-release', get_theme_file_uri( 'assets/js/release.js' ), array(), filemtime( $path ), true );
	}
}

// Runs once, so /release/ addresses work without re-saving Permalinks.
add_action( 'init', 'audaci_flush_release_rules', 99 );
function audaci_flush_release_rules() {
	if ( ! get_option( 'audaci_release_rules' ) ) {
		flush_rewrite_rules( false );
		update_option( 'audaci_release_rules', 1 );
	}
}
