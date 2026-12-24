<?php
/**
 * Audaci artist pages: extra fields, video post type, tab script, roster seeding.
 */

// Fields the tabs need (the original "Artist" group stays as it is).
add_action( 'acf/include_fields', 'audaci_artist_fields' );
function audaci_artist_fields() {
	$field = function ( $name, $label, $type = 'url', $extra = array() ) {
		return array_merge( array( 'key' => 'field_audaci_' . $name, 'name' => $name, 'label' => $label, 'type' => $type ), $extra );
	};
	acf_add_local_field_group( array(
		'key'          => 'group_audaci_artist_links',
		'title'        => 'Artist: hero and links',
		'show_in_rest' => 1,
		'location'     => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'artist' ) ) ),
		'fields'       => array(
			$field( 'artist_hero_cutout', 'Hero cutout (transparent image)', 'image', array( 'return_format' => 'id' ) ),
			$field( 'artist_spotify_url', 'Spotify' ),
			$field( 'artist_apple_url', 'Apple Music' ),
			$field( 'artist_youtube_url', 'YouTube' ),
			$field( 'artist_beatport_url', 'Beatport' ),
			$field( 'artist_tiktok_url', 'TikTok' ),
			$field( 'artist_instagram_url', 'Instagram' ),
			$field( 'artist_facebook_url', 'Facebook' ),
			$field( 'artist_kick_url', 'Kick' ),
			$field( 'artist_snapchat_url', 'Snapchat' ),
			$field( 'artist_whatsapp_url', 'WhatsApp group link' ),
			$field( 'artist_signup_url', 'Email signup link' ),
		),
	) );
	acf_add_local_field_group( array(
		'key'          => 'group_audaci_video',
		'title'        => 'Video',
		'show_in_rest' => 1,
		'location'     => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'artist_video' ) ) ),
		'fields'       => array(
			$field( 'video_artist', 'Artist (shows on their Watch tab)', 'post_object', array( 'post_type' => array( 'artist' ), 'return_format' => 'id', 'allow_null' => 1 ) ),
			$field( 'video_release', 'Release (shows on its release page)', 'post_object', array( 'post_type' => array( 'release' ), 'return_format' => 'id', 'allow_null' => 1, 'instructions' => 'For fan videos, pick only the release.' ) ),
			$field( 'video_url', 'TikTok video URL', 'url', array( 'required' => 1 ) ),
		),
	) );
}

// One post per video. Thumbnail = featured image. Unpublish to hide it.
add_action( 'init', 'audaci_register_video_cpt' );
function audaci_register_video_cpt() {
	register_post_type( 'artist_video', array(
		'labels'       => array( 'name' => 'Videos', 'singular_name' => 'Video', 'add_new_item' => 'Add Video' ),
		'public'       => false,
		'show_ui'      => true,
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-video-alt3',
		'supports'     => array( 'title', 'thumbnail', 'custom-fields' ),
	) );
}

add_action( 'wp_enqueue_scripts', 'audaci_artist_script' );
function audaci_artist_script() {
	if ( is_singular( 'artist' ) ) {
		$path = get_theme_file_path( 'assets/js/artist.js' );
		wp_enqueue_script( 'audaci-artist', get_theme_file_uri( 'assets/js/artist.js' ), array(), filemtime( $path ), true );
	}
}

// Runs once: creates a page for any roster artist that has none.
add_action( 'admin_init', 'audaci_seed_roster' );
function audaci_seed_roster() {
	if ( get_option( 'audaci_roster_seeded' ) || ! post_type_exists( 'artist' ) || ! current_user_can( 'publish_posts' ) ) {
		return;
	}
	foreach ( audaci_roster() as $slug => $name ) {
		if ( ! get_page_by_path( $slug, OBJECT, 'artist' ) ) {
			wp_insert_post( array( 'post_type' => 'artist', 'post_title' => $name, 'post_name' => $slug, 'post_status' => 'publish' ) );
		}
	}
	update_option( 'audaci_roster_seeded', 1 );
}

add_filter( 'acf/validate_value/key=field_audaci_video_artist', 'audaci_check_video_home', 10, 2 );
function audaci_check_video_home( $valid, $value ) {
	if ( true === $valid && ! $value && empty( $_POST['acf']['field_audaci_video_release'] ) ) {
		return 'Pick an artist or a release.';
	}
	return $valid;
}
