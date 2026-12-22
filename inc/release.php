<?php
/**
 * Releases: one post per single, EP or album. Cover art = featured image.
 */

add_action( 'init', 'audaci_register_release_cpt' );
function audaci_register_release_cpt() {
	register_post_type( 'release', array(
		'labels'       => array( 'name' => 'Releases', 'singular_name' => 'Release', 'add_new_item' => 'Add Release', 'featured_image' => 'Cover art', 'set_featured_image' => 'Set cover art' ),
		'public'       => false, // Switch on when the release page is built.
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
			$field( 'release_artists', 'Artists', 'relationship', array( 'post_type' => array( 'artist' ), 'return_format' => 'id', 'required' => 1 ) ),
			$field( 'release_format', 'Format', 'select', array( 'choices' => array( 'Single' => 'Single', 'EP' => 'EP', 'Album' => 'Album' ) ) ),
			$field( 'release_date', 'Release date', 'date_picker', array( 'return_format' => 'Ymd' ) ),
			$field( 'release_upc', 'UPC', 'text' ),
			$field( 'release_spotify_url', 'Spotify' ),
			$field( 'release_apple_url', 'Apple Music' ),
			$field( 'release_youtube_url', 'YouTube' ),
			$field( 'release_beatport_url', 'Beatport' ),
		),
	) );
}

// An artist's releases, newest first.
function audaci_artist_releases( $artist_id ) {
	$releases = get_posts( array(
		'post_type'   => 'release',
		'numberposts' => -1,
		'meta_query'  => array( array( 'key' => 'release_artists', 'value' => '"' . (int) $artist_id . '"', 'compare' => 'LIKE' ) ),
	) );
	usort( $releases, function ( $a, $b ) {
		return strcmp( (string) get_post_meta( $b->ID, 'release_date', true ), (string) get_post_meta( $a->ID, 'release_date', true ) );
	} );
	return $releases;
}
