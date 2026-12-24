<?php
/**
 * Fixed header menu, Artist HQ page, label socials and the contact form.
 */

// Header and footer menus come from code, so parts saved in the Site Editor cannot override them.
add_filter( 'render_block_data', 'audaci_header_menu' );
function audaci_header_menu( $block ) {
	$class = (string) ( $block['attrs']['className'] ?? '' );
	if ( 'core/navigation' !== $block['blockName'] || is_admin() ) {
		return $block;
	}
	$items = array();
	foreach ( array( 'Artists' => '/artists/', 'Music' => '/music/', 'Genres' => '/genres/', 'About Us' => '/about-us/', 'Contact' => '/contact/', 'Artist HQ' => '/artist-hq/' ) as $label => $url ) {
		$items[] = array( 'blockName' => 'core/navigation-link', 'attrs' => array( 'label' => $label, 'url' => $url, 'kind' => 'custom' ), 'innerBlocks' => array(), 'innerHTML' => '', 'innerContent' => array() );
	}
	unset( $block['attrs']['ref'] );
	$block['attrs']['className'] = preg_match( '/site-(footer__)?nav/', $class ) ? $class : trim( "$class site-nav" );
	$block['innerBlocks']        = $items;
	$block['innerContent']       = array_fill( 0, count( $items ), null );
	return $block;
}

// Adds the Artist HQ page once and retires the artist list on Contact.
add_action( 'init', 'audaci_seed_pages_v2', 40 );
function audaci_seed_pages_v2() {
	if ( get_option( 'audaci_pages_v2' ) ) {
		return;
	}
	update_option( 'audaci_pages_v2', 1 );
	wp_get_theme()->delete_pattern_cache();
	if ( ! get_page_by_path( 'artist-hq' ) ) {
		wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => 'artist-hq', 'post_title' => 'Artist HQ' ) );
	}
	$contact = get_page_by_path( 'contact' );
	if ( $contact && false !== strpos( $contact->post_content, 'Follow your favourite artists below.' ) ) {
		wp_update_post( array( 'ID' => $contact->ID, 'post_content' => "<!-- wp:paragraph -->\n<p>Bookings, press, licensing and general questions for Audaci Records.</p>\n<!-- /wp:paragraph -->" ) );
	}
}

// One-time rename for the page seeded as "Contact & Follow".
add_action( 'init', 'audaci_rename_contact', 41 );
function audaci_rename_contact() {
	if ( get_option( 'audaci_contact_renamed' ) ) {
		return;
	}
	update_option( 'audaci_contact_renamed', 1 );
	$page = get_page_by_path( 'contact' );
	if ( $page && false !== strpos( $page->post_title, 'Follow' ) ) {
		wp_update_post( array( 'ID' => $page->ID, 'post_title' => 'Contact' ) );
	}
}

function audaci_label_socials() {
	return array( 'instagram' => 'Instagram', 'tiktok' => 'TikTok', 'youtube' => 'YouTube', 'soundcloud' => 'SoundCloud', 'facebook' => 'Facebook' );
}
function audaci_label_social( $service ) {
	$page = get_page_by_path( 'contact' );
	return $page ? (string) get_post_meta( $page->ID, "label_{$service}_url", true ) : '';
}

// Edit these on Pages > Contact.
add_action( 'acf/include_fields', 'audaci_label_fields' );
function audaci_label_fields() {
	$page = get_page_by_path( 'contact' );
	if ( ! $page ) {
		return;
	}
	$fields = array();
	foreach ( audaci_label_socials() as $key => $label ) {
		$fields[] = array( 'key' => "field_audaci_label_{$key}", 'name' => "label_{$key}_url", 'label' => $label, 'type' => 'url' );
	}
	acf_add_local_field_group( array( 'key' => 'group_audaci_label', 'title' => 'Label socials', 'fields' => $fields, 'location' => array( array( array( 'param' => 'page', 'operator' => '==', 'value' => (string) $page->ID ) ) ) ) );
}

// Footer icons use the label links, and stay hidden until one is filled in.
add_filter( 'render_block_core/social-link', 'audaci_footer_social', 10, 2 );
function audaci_footer_social( $html, $block ) {
	if ( '#' !== ( $block['attrs']['url'] ?? '' ) ) {
		return $html;
	}
	$url = audaci_label_social( (string) ( $block['attrs']['service'] ?? '' ) );
	return $url ? str_replace( 'href="#"', 'href="' . esc_url( $url ) . '"', $html ) : '';
}

// Every message is saved under Messages, then emailed to the site admin.
add_action( 'init', 'audaci_register_messages' );
function audaci_register_messages() {
	register_post_type( 'audaci_message', array(
		'labels'       => array( 'name' => 'Messages', 'singular_name' => 'Message' ),
		'public'       => false,
		'show_ui'      => true,
		'menu_icon'    => 'dashicons-email',
		'supports'     => array( 'title', 'editor' ),
		'capabilities' => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap' => true,
	) );
}

add_action( 'admin_post_audaci_contact', 'audaci_handle_contact' );
add_action( 'admin_post_nopriv_audaci_contact', 'audaci_handle_contact' );
function audaci_handle_contact() {
	$name    = sanitize_text_field( wp_unslash( $_POST['your_name'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['your_email'] ?? '' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['your_message'] ?? '' ) );
	$valid   = wp_verify_nonce( sanitize_key( $_POST['_audaci'] ?? '' ), 'audaci_contact' )
		&& empty( $_POST['website'] ) // Hidden field only bots fill in.
		&& $name && is_email( $email ) && $message;
	$sent    = 0;
	if ( $valid ) {
		$sent = wp_insert_post( array( 'post_type' => 'audaci_message', 'post_status' => 'private', 'post_title' => "$name <$email>", 'post_content' => esc_html( $message ) ) ) ? 1 : 0;
		wp_mail( get_option( 'admin_email' ), "Website message from $name", "$message\n\n$name\n$email", array( "Reply-To: $email" ) );
	}
	wp_safe_redirect( add_query_arg( 'sent', $sent, home_url( '/contact/' ) ) . '#message' );
	exit;
}
