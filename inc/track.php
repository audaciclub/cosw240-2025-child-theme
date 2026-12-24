<?php
/**
 * Tracks: one post per recording. A track is live only while it is on a published release. A release lists its tracks in order, so one track can sit on several releases.
 */

add_action( 'init', 'audaci_register_track_cpt' );
function audaci_register_track_cpt() {
	register_post_type( 'track', array(
		'labels'       => array( 'name' => 'Tracks', 'singular_name' => 'Track', 'add_new_item' => 'Add Track' ),
		'public'       => true,
		'rewrite'      => array( 'slug' => 'track' ),
		'show_ui'      => true,
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-format-audio',
		'supports'     => array( 'title', 'custom-fields' ),
	) );
}

add_action( 'acf/include_fields', 'audaci_track_fields' );
function audaci_track_fields() {
	$field = function ( $name, $label, $type = 'text', $extra = array() ) {
		return array_merge( array( 'key' => 'field_audaci_' . $name, 'name' => $name, 'label' => $label, 'type' => $type ), $extra );
	};
	// Camelot code => musical key.
	$keys = array(
		'1A' => 'A♭ minor', '1B' => 'B major', '2A' => 'E♭ minor', '2B' => 'F♯ major', '3A' => 'B♭ minor', '3B' => 'D♭ major',
		'4A' => 'F minor', '4B' => 'A♭ major', '5A' => 'C minor', '5B' => 'E♭ major', '6A' => 'G minor', '6B' => 'B♭ major',
		'7A' => 'D minor', '7B' => 'F major', '8A' => 'A minor', '8B' => 'C major', '9A' => 'E minor', '9B' => 'G major',
		'10A' => 'B minor', '10B' => 'D major', '11A' => 'F♯ minor', '11B' => 'A major', '12A' => 'D♭ minor', '12B' => 'E major',
	);
	foreach ( $keys as $code => $key ) {
		$keys[ $code ] = "$code · $key";
	}
	acf_add_local_field_group( array(
		'key'          => 'group_audaci_track',
		'title'        => 'Track details',
		'show_in_rest' => 1,
		'location'     => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'track' ) ) ),
		'fields'       => array(
			$field( 'track_primary_artist', 'Primary artist (Audaci)', 'post_object', array( 'post_type' => array( 'artist' ), 'return_format' => 'id', 'required' => 1, 'allow_null' => 1 ) ),
			$field( 'track_additional_artists', 'Additional primary artists (max 2)', 'relationship', array( 'post_type' => array( 'artist' ), 'return_format' => 'id', 'filters' => array( 'search' ), 'max' => 2 ) ),
			$field( 'track_featured_artists', 'Featured artists', 'relationship', array( 'post_type' => array( 'artist' ), 'return_format' => 'id', 'filters' => array( 'search' ) ) ),
			$field( 'track_new_collaborator', 'Add a new collaborator', 'text', array( 'instructions' => 'Not in the lists above? Type the name and update the track. Their profile is saved as a draft and credited here.' ) ),
			$field( 'track_new_collaborator_role', 'Credit them as', 'select', array( 'choices' => array( 'featured' => 'Featured artist', 'additional' => 'Additional primary artist' ) ) ),
			$field( 'track_isrc', 'ISRC' ),
			$field( 'track_beatport_url', 'Beatport', 'url' ),
			$field( 'track_preview', 'Preview clip (MP3)', 'file', array( 'return_format' => 'url', 'mime_types' => 'mp3', 'instructions' => 'A short clip, not the full track.' ) ),
			$field( 'track_bpm', 'BPM', 'number', array( 'min' => 40, 'max' => 250, 'step' => 'any' ) ),
			$field( 'track_key', 'Musical key (Camelot)', 'select', array( 'choices' => $keys, 'allow_null' => 1 ) ),
			$field( 'track_duration', 'Duration', 'text', array( 'placeholder' => '5:42', 'instructions' => 'Minutes:seconds' ) ),
		),
	) );
}

add_filter( 'acf/validate_value/key=field_audaci_track_duration', 'audaci_check_duration', 10, 2 );
function audaci_check_duration( $valid, $value ) {
	if ( true === $valid && '' !== $value && ! preg_match( '/^\d{1,2}:[0-5]\d$/', $value ) ) {
		return 'Use minutes:seconds, for example 5:42.';
	}
	return $valid;
}

// Business rule: publish tracks that are on a published release, hold the rest as drafts.
add_action( 'acf/save_post', 'audaci_sync_after_save', 30 );
add_action( 'trashed_post', 'audaci_sync_after_save' );
add_action( 'untrashed_post', 'audaci_sync_after_save' );
add_action( 'deleted_post', 'audaci_sync_after_save' );
function audaci_sync_after_save( $post_id ) {
	if ( in_array( get_post_type( $post_id ), array( 'release', 'track' ), true ) || 'deleted_post' === current_action() ) {
		audaci_sync_track_status();
	}
}

function audaci_sync_track_status() {
	$live = array();
	foreach ( get_posts( array( 'post_type' => 'release', 'numberposts' => -1, 'fields' => 'ids' ) ) as $release_id ) {
		$live = array_merge( $live, array_map( 'intval', (array) get_post_meta( $release_id, 'release_tracks', true ) ) );
	}
	foreach ( get_posts( array( 'post_type' => 'track', 'numberposts' => -1, 'post_status' => array( 'publish', 'draft' ) ) ) as $track ) {
		$status = in_array( $track->ID, $live, true ) ? 'publish' : 'draft';
		if ( $track->post_status !== $status ) {
			wp_update_post( array( 'ID' => $track->ID, 'post_status' => $status ) );
		}
	}
}

// Same rules as releases: an Audaci artist leads, and each person holds one role.
add_filter( 'acf/fields/post_object/query/key=field_audaci_track_primary_artist', 'audaci_only_roster' );
add_filter( 'acf/validate_value/key=field_audaci_track_primary_artist', 'audaci_check_primary', 10, 2 );
add_filter( 'acf/validate_value/key=field_audaci_track_featured_artists', 'audaci_check_track_roles', 10, 2 );
add_filter( 'acf/validate_value/key=field_audaci_track_additional_artists', 'audaci_check_track_roles', 10, 2 );
function audaci_check_track_roles( $valid, $value ) {
	$acf     = isset( $_POST['acf'] ) ? (array) $_POST['acf'] : array();
	$taken   = (array) ( $acf['field_audaci_track_primary_artist'] ?? array() );
	$current = current_filter();
	if ( false !== strpos( $current, 'featured' ) ) {
		$taken = array_merge( $taken, (array) ( $acf['field_audaci_track_additional_artists'] ?? array() ) );
	}
	if ( true === $valid && array_intersect( array_map( 'intval', (array) $value ), array_filter( array_map( 'intval', $taken ) ) ) ) {
		return 'This person is already credited on this track.';
	}
	return $valid;
}

// Creates (or reuses) the typed collaborator and credits them on the track.
add_action( 'acf/save_post', 'audaci_add_collaborator', 15 );
function audaci_add_collaborator( $post_id ) {
	if ( 'track' !== get_post_type( $post_id ) ) {
		return;
	}
	$name = trim( sanitize_text_field( (string) get_post_meta( $post_id, 'track_new_collaborator', true ) ) );
	$role = get_post_meta( $post_id, 'track_new_collaborator_role', true );
	update_post_meta( $post_id, 'track_new_collaborator', '' );
	if ( '' === $name ) {
		return;
	}
	$found = get_posts( array( 'post_type' => 'artist', 'title' => $name, 'post_status' => array( 'publish', 'draft', 'pending', 'private' ), 'numberposts' => 1, 'fields' => 'ids' ) );
	$id    = $found ? $found[0] : wp_insert_post( array( 'post_type' => 'artist', 'post_status' => 'draft', 'post_title' => $name, 'meta_input' => array( 'talent_type' => 'Collaborator' ) ) );
	if ( ! $id ) {
		return;
	}
	$additional = array_filter( (array) get_post_meta( $post_id, 'track_additional_artists', true ) );
	$featured   = array_filter( (array) get_post_meta( $post_id, 'track_featured_artists', true ) );
	if ( in_array( (string) $id, array_map( 'strval', array_merge( array( get_post_meta( $post_id, 'track_primary_artist', true ) ), $additional, $featured ) ), true ) ) {
		return;
	}
	// A third additional primary artist is not allowed, so they become featured.
	if ( 'additional' === $role && count( $additional ) < 2 ) {
		$additional[] = (string) $id;
		update_field( 'field_audaci_track_additional_artists', $additional, $post_id );
	} else {
		$featured[] = (string) $id;
		update_field( 'field_audaci_track_featured_artists', $featured, $post_id );
	}
}

// Shared by the release and track pages.
function audaci_preview_button( $track, $label, $class ) {
	$file = $track ? (int) get_post_meta( $track, 'track_preview', true ) : 0;
	$src  = $file ? wp_get_attachment_url( $file ) : '';
	if ( ! $src ) {
		return '';
	}
	return sprintf(
		'<button type="button" class="%s" data-preview="%s" aria-pressed="false" aria-label="Preview %s"><svg viewBox="0 0 16 16" aria-hidden="true"><path class="i-play" d="M3 1l12 7-12 7z"/><path class="i-pause" d="M3 1h4v14H3zM9 1h4v14H9z"/></svg>%s</button>',
		esc_attr( $class ), esc_url( $src ), esc_attr( get_the_title( $track ) ), $label ? '<span>' . esc_html( $label ) . '</span>' : ''
	);
}
function audaci_track_specs( $track ) {
	$bpm = get_post_meta( $track, 'track_bpm', true );
	return implode( ' · ', array_filter( array( $bpm ? "$bpm BPM" : '', get_post_meta( $track, 'track_key', true ), get_post_meta( $track, 'track_duration', true ) ) ) );
}

// Runs once, so /track/ addresses work without re-saving Permalinks.
add_action( 'init', 'audaci_flush_track_rules', 99 );
function audaci_flush_track_rules() {
	if ( ! get_option( 'audaci_track_rules' ) ) {
		wp_get_theme()->delete_pattern_cache();
		flush_rewrite_rules( false );
		update_option( 'audaci_track_rules', 1 );
	}
}
