<?php
/**
 * F4F tab: email signup, follow rings, listen, group chat. Empty sections are hidden.
 */
function audaci_f4f_panel( $name, $get ) {
	$ext  = ' target="_blank" rel="noopener"';
	$html = '';

	$signup = $get( 'artist_signup_url' );
	if ( $signup ) {
		$html .= sprintf(
			'<section class="f4f__band f4f__signup"><h2>Join my<br>email list</h2><p>New music and news from %s, straight to your inbox.</p><a class="f4f__cta" href="%s"%s>Sign me up</a></section>',
			esc_html( $name ), esc_url( $signup ), $ext
		);
	}

	// The first three filled in become rings, the rest are text links.
	$follow = array( 'tiktok' => array( 'TikTok', 'TT' ), 'instagram' => array( 'Instagram', 'IG' ), 'youtube' => array( 'YouTube', 'YT' ), 'facebook' => array( 'Facebook', 'FB' ), 'kick' => array( 'Kick', 'KK' ), 'snapchat' => array( 'Snapchat', 'SC' ) );
	$rings  = '';
	$more   = '';
	$count  = 0;
	foreach ( $follow as $key => $item ) {
		$url = $get( "artist_{$key}_url" );
		if ( ! $url ) {
			continue;
		}
		if ( $count++ < 3 ) {
			$rings .= sprintf( '<li><a href="%s"%s><span aria-hidden="true">%s</span>%s</a></li>', esc_url( $url ), $ext, $item[1], $item[0] );
		} else {
			$more .= sprintf( '<li><a href="%s"%s>%s</a></li>', esc_url( $url ), $ext, $item[0] );
		}
	}
	$custom = $get( 'artist_f4f_url' );
	if ( $custom ) {
		$more .= sprintf( '<li><a href="%s"%s>%s</a></li>', esc_url( $custom ), $ext, esc_html( $get( 'artist_f4f_label' ) ?: 'Join F4F' ) );
	}
	if ( $rings || $more ) {
		$html .= '<section class="f4f__follow"><h2>Follow</h2>' . ( $rings ? '<ul class="f4f__rings">' . $rings . '</ul>' : '' ) . ( $more ? '<ul class="f4f__more">' . $more . '</ul>' : '' ) . '</section>';
	}

	$rows = '';
	foreach ( array( 'spotify' => 'Spotify', 'apple' => 'Apple Music' ) as $key => $label ) {
		$url = $get( "artist_{$key}_url" );
		if ( $url ) {
			$rows .= sprintf( '<li><a class="ar" href="%s"%s>%s</a></li>', esc_url( $url ), $ext, $label );
		}
	}
	if ( $rows ) {
		$html .= '<section class="f4f__band f4f__listen"><h2>Listen</h2><ul>' . $rows . '</ul></section>';
	}

	$chat = $get( 'artist_whatsapp_url' );
	if ( $chat ) {
		$html .= sprintf( '<a class="f4f__band f4f__chat" href="%s"%s><h2>Join the<br>group chat</h2><p>Drops and links on WhatsApp.</p><span class="f4f__go ar">Open WhatsApp</span></a>', esc_url( $chat ), $ext );
	}

	return $html ? '<div class="f4f">' . $html . '</div>' : '<p class="panel__empty">Follow links coming soon.</p>';
}
