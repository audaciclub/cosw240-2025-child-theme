<?php
/**
 * Claim invites, sent from Artist HQ and tied to one collaborator record (the Talent post ID).
 */

// Contact details stay out of the REST API.
add_action( 'acf/include_fields', 'audaci_invite_fields' );
function audaci_invite_fields() {
	$only = array( array( array( 'field' => 'field_audaci_talent_type', 'operator' => '==', 'value' => 'Collaborator' ) ) );
	$field = function ( $name, $label, $type ) use ( $only ) {
		return array( 'key' => 'field_audaci_' . $name, 'name' => $name, 'label' => $label, 'type' => $type, 'conditional_logic' => $only );
	};
	acf_add_local_field_group( array(
		'key'      => 'group_audaci_invite',
		'title'    => 'Claim invite',
		'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'artist' ) ) ),
		'fields'   => array( $field( 'collab_whatsapp', 'WhatsApp number', 'text' ), $field( 'collab_email', 'Email', 'email' ), $field( 'collab_invited', 'Last invite', 'text' ) ),
	) );
}

// Until artist accounts exist, only the label team can send.
function audaci_can_invite() {
	return current_user_can( 'edit_others_posts' );
}

// Artist => songs => the unclaimed collaborators on that song, drafts included.
function audaci_invite_map() {
	$map  = array();
	$name = function ( $id ) {
		return html_entity_decode( get_the_title( $id ) );
	};
	foreach ( get_posts( array( 'post_type' => 'track', 'numberposts' => -1, 'post_status' => array( 'publish', 'draft', 'pending' ), 'orderby' => 'title', 'order' => 'ASC', 'fields' => 'ids' ) ) as $track ) {
		$credited = array();
		foreach ( array( 'track_primary_artist', 'track_additional_artists', 'track_featured_artists' ) as $key ) {
			$credited = array_merge( $credited, array_map( 'intval', (array) get_post_meta( $track, $key, true ) ) );
		}
		$artists = array();
		$collabs = array();
		foreach ( array_unique( array_filter( $credited ) ) as $id ) {
			if ( ! get_post_status( $id ) || 'trash' === get_post_status( $id ) ) {
				continue;
			}
			if ( ! audaci_is_collaborator( $id ) ) {
				$artists[] = $id;
			} elseif ( ! get_post_meta( $id, 'talent_claimed', true ) ) {
				$collabs[ $id ] = $name( $id );
			}
		}
		if ( ! $collabs ) {
			continue;
		}
		$song = html_entity_decode( wp_strip_all_tags( audaci_attribution( $track, 'track', esc_html( get_the_title( $track ) ) ) ) );
		foreach ( $artists as $artist ) {
			$map[ $artist ]['name']            = $name( $artist );
			$map[ $artist ]['songs'][ $track ] = array( 'title' => $name( $track ), 'credit' => $song, 'collabs' => $collabs );
		}
	}
	return $map;
}

// A number or email must agree with this record and belong to nobody else.
function audaci_contact_matches( $record, $key, $value ) {
	$saved = (string) get_post_meta( $record, $key, true );
	if ( $saved && 0 !== strcasecmp( $saved, $value ) ) {
		return false;
	}
	return ! get_posts( array( 'post_type' => 'artist', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids', 'post__not_in' => array( $record ), 'meta_key' => $key, 'meta_value' => $value ) );
}

// The link carries the record ID plus a private key, so IDs cannot be guessed.
function audaci_claim_link( $id ) {
	$key = get_post_meta( $id, '_audaci_claim_key', true );
	if ( ! $key ) {
		$key = wp_generate_password( 24, false );
		update_post_meta( $id, '_audaci_claim_key', $key );
	}
	return add_query_arg( array( 'claim' => $id, 'key' => $key ), home_url( '/artist-hq/' ) );
}

// The record a visitor was invited to claim, or 0.
function audaci_claim_record() {
	$id  = isset( $_GET['claim'] ) ? absint( $_GET['claim'] ) : 0; // phpcs:ignore
	$key = isset( $_GET['key'] ) ? sanitize_text_field( wp_unslash( $_GET['key'] ) ) : ''; // phpcs:ignore
	$saved = $id ? (string) get_post_meta( $id, '_audaci_claim_key', true ) : '';
	return $saved && hash_equals( $saved, $key ) && 'trash' !== get_post_status( $id ) ? $id : 0;
}

add_action( 'admin_post_audaci_invite', 'audaci_send_invite' );
function audaci_send_invite() {
	if ( ! audaci_can_invite() || ! check_admin_referer( 'audaci_invite' ) ) {
		wp_die( 'You cannot send invites.', '', array( 'response' => 403 ) );
	}
	$back = function ( $result ) {
		wp_safe_redirect( add_query_arg( 'invite', $result, home_url( '/artist-hq/' ) ) . '#invite' );
		exit;
	};
	$id   = absint( $_POST['record'] ?? 0 );
	$song = audaci_invite_map()[ absint( $_POST['artist'] ?? 0 ) ]['songs'][ absint( $_POST['track'] ?? 0 ) ] ?? null;
	// The person must be on that song, and the song must be that artist's.
	if ( ! $song || ! isset( $song['collabs'][ $id ] ) ) {
		$back( 'record' );
	}
	if ( empty( $_POST['confirm'] ) ) {
		$back( 'confirm' );
	}
	$name    = html_entity_decode( get_the_title( $id ) );
	$message = "Hi $name, you are credited on {$song['credit']} (Audaci Records). Claim your profile: " . audaci_claim_link( $id );
	if ( 'email' === ( $_POST['channel'] ?? '' ) ) {
		$email = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
		if ( is_email( $email ) && ! audaci_contact_matches( $id, 'collab_email', $email ) ) {
			$back( 'mismatch' );
		}
		if ( ! is_email( $email ) || ! wp_mail( $email, 'Claim your Audaci Records profile', $message ) ) {
			$back( 'email' );
		}
		update_post_meta( $id, 'collab_email', $email );
		update_post_meta( $id, 'collab_invited', current_time( 'Y-m-d H:i' ) . ' by email' );
		$back( 'sent' );
	}
	$phone = preg_replace( '/\D/', '', (string) wp_unslash( $_POST['phone'] ?? '' ) );
	if ( ! preg_match( '/^[1-9]\d{7,14}$/', $phone ) ) {
		$back( 'phone' );
	}
	if ( ! audaci_contact_matches( $id, 'collab_whatsapp', $phone ) ) {
		$back( 'mismatch' );
	}
	update_post_meta( $id, 'collab_whatsapp', $phone );
	update_post_meta( $id, 'collab_invited', current_time( 'Y-m-d H:i' ) . ' by WhatsApp' );
	// Opens WhatsApp with the message ready; the sender presses send.
	wp_redirect( "https://wa.me/$phone?text=" . rawurlencode( $message ) ); // phpcs:ignore
	exit;
}
