<?php
/**
 * Talent: one post type for Audaci artists and collaborators.
 * The post type key stays "artist" so existing pages, URLs and plugins keep working.
 */

add_filter( 'register_post_type_args', 'audaci_talent_labels', 10, 2 );
function audaci_talent_labels( $args, $post_type ) {
	if ( 'artist' === $post_type ) {
		$args['labels'] = array_merge( (array) ( $args['labels'] ?? array() ), array( 'name' => 'Talent', 'menu_name' => 'Talent', 'singular_name' => 'Talent', 'add_new_item' => 'Add Talent', 'edit_item' => 'Edit Talent', 'all_items' => 'All Talent' ) );
	}
	return $args;
}

add_action( 'acf/include_fields', 'audaci_talent_fields' );
function audaci_talent_fields() {
	acf_add_local_field_group( array(
		'key'          => 'group_audaci_talent',
		'title'        => 'Talent type',
		'position'     => 'side',
		'show_in_rest' => 1,
		'location'     => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'artist' ) ) ),
		'fields'       => array(
			array( 'key' => 'field_audaci_talent_type', 'name' => 'talent_type', 'label' => 'Type', 'type' => 'select', 'choices' => array( 'Audaci artist' => 'Audaci artist', 'Collaborator' => 'Collaborator' ), 'default_value' => 'Audaci artist', 'instructions' => 'Collaborators are always credited by name, and get a page only once they claim it.' ),
			array( 'key' => 'field_audaci_talent_claimed', 'name' => 'talent_claimed', 'label' => 'Profile claimed', 'type' => 'true_false', 'ui' => 1, 'message' => 'Give this collaborator a public page', 'conditional_logic' => array( array( array( 'field' => 'field_audaci_talent_type', 'operator' => '==', 'value' => 'Collaborator' ) ) ) ),
		),
	) );
}

// Anyone not marked as a collaborator counts as an Audaci artist.
function audaci_is_collaborator( $id ) {
	return 'Collaborator' === get_post_meta( $id, 'talent_type', true );
}

// Primary artist picker: Audaci artists only.
add_filter( 'acf/fields/post_object/query/key=field_audaci_release_primary_artist', 'audaci_only_roster' );
function audaci_only_roster( $args ) {
	$args['meta_query'] = array(
		'relation' => 'OR',
		array( 'key' => 'talent_type', 'compare' => 'NOT EXISTS' ),
		array( 'key' => 'talent_type', 'value' => 'Collaborator', 'compare' => '!=' ),
	);
	return $args;
}

add_filter( 'acf/validate_value/key=field_audaci_release_primary_artist', 'audaci_check_primary', 10, 2 );
function audaci_check_primary( $valid, $value ) {
	if ( true === $valid && $value && audaci_is_collaborator( (int) $value ) ) {
		return 'The primary artist must be an Audaci artist.';
	}
	return $valid;
}

// Audaci artists always have a page. Collaborators only after claiming it.
function audaci_has_page( $id ) {
	return 'publish' === get_post_status( $id ) && ( ! audaci_is_collaborator( $id ) || get_post_meta( $id, 'talent_claimed', true ) );
}

add_action( 'template_redirect', 'audaci_hide_unclaimed_pages' );
function audaci_hide_unclaimed_pages() {
	if ( is_singular( 'artist' ) && ! is_preview() && ! audaci_has_page( get_queried_object_id() ) ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
}

// Unclaimed collaborators stay out of search, the sitemap and the public API.
function audaci_unclaimed_ids() {
	return get_posts( array(
		'post_type'        => 'artist',
		'post_status'      => 'any',
		'numberposts'      => -1,
		'fields'           => 'ids',
		'suppress_filters' => true,
		'meta_query'       => array(
			array( 'key' => 'talent_type', 'value' => 'Collaborator' ),
			array( 'relation' => 'OR', array( 'key' => 'talent_claimed', 'compare' => 'NOT EXISTS' ), array( 'key' => 'talent_claimed', 'value' => '1', 'compare' => '!=' ) ),
		),
	) );
}
function audaci_without_unclaimed( $args ) {
	$args['post__not_in'] = array_merge( (array) ( $args['post__not_in'] ?? array() ), audaci_unclaimed_ids() );
	return $args;
}

add_action( 'pre_get_posts', 'audaci_search_skips_unclaimed' );
function audaci_search_skips_unclaimed( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_search() ) {
		$query->set( 'post__not_in', audaci_without_unclaimed( array( 'post__not_in' => $query->get( 'post__not_in' ) ?: array() ) )['post__not_in'] );
	}
}

add_filter( 'wp_sitemaps_posts_query_args', 'audaci_without_unclaimed' );
add_filter( 'rest_artist_query', 'audaci_rest_list' );
add_filter( 'rest_post_search_query', 'audaci_rest_list' );
function audaci_rest_list( $args ) {
	return current_user_can( 'edit_posts' ) ? $args : audaci_without_unclaimed( $args );
}
add_filter( 'rest_prepare_artist', 'audaci_rest_single', 10, 2 );
function audaci_rest_single( $response, $post ) {
	if ( current_user_can( 'edit_posts' ) || ! in_array( $post->ID, audaci_unclaimed_ids(), true ) ) {
		return $response;
	}
	return new WP_REST_Response( array( 'code' => 'rest_post_invalid_id', 'message' => 'Invalid post ID.' ), 404 );
}

// A name, linked only when that person has a page.
function audaci_person( $id ) {
	$title = esc_html( get_the_title( $id ) );
	return audaci_has_page( $id ) ? sprintf( '<a href="%s">%s</a>', esc_url( get_permalink( $id ) ), $title ) : $title;
}

// "Primary, Primary 2, Primary 3 - Song Title (feat. Featured)". $title is already escaped.
function audaci_attribution( $post_id, $type, $title ) {
	$people = function ( $key ) use ( $post_id ) {
		// Drop empty values first: get_post_status( 0 ) would report the current page.
		return array_filter( array_filter( array_map( 'intval', (array) get_post_meta( $post_id, $key, true ) ) ), 'get_post_status' );
	};
	$main = array_map( 'audaci_person', array_merge( $people( "{$type}_primary_artist" ), $people( "{$type}_additional_artists" ) ) );
	$feat = array_map( 'audaci_person', $people( "{$type}_featured_artists" ) );
	return ( $main ? implode( ', ', $main ) . ' - ' : '' ) . $title . ( $feat ? ' (feat. ' . implode( ', ', $feat ) . ')' : '' );
}

// Artists only, for album and EP headers.
function audaci_byline( $post_id, $type ) {
	return preg_replace( '/ - $/', '', str_replace( ' - (feat.', ' (feat.', audaci_attribution( $post_id, $type, '' ) ) );
}
