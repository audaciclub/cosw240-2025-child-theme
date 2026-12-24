<?php
/**
 * Title: Audaci Release Page
 * Slug: audaci/release-page
 * Inserter: no
 */
if ( ! is_singular( 'release' ) ) {
	return;
}
$id    = get_queried_object_id();
$meta  = function ( $key, $post = 0 ) use ( $id ) {
	return get_post_meta( $post ?: $id, $key, true );
};
$ids   = function ( $key ) use ( $meta ) {
	return array_filter( array_map( 'intval', (array) $meta( $key ) ) );
};
$file  = function ( $value ) {
	// ACF stores uploads as attachment IDs.
	return $value ? (string) wp_get_attachment_url( (int) $value ) : '';
};
$primary = (int) $meta( 'release_primary_artist' );

$tracks = array_values( array_filter( $ids( 'release_tracks' ), function ( $t ) {
	return get_post_status( $t ) && 'trash' !== get_post_status( $t );
} ) );
$lead   = (int) $meta( 'release_lead_track' );
$lead   = in_array( $lead, $tracks, true ) ? $lead : ( $tracks[0] ?? 0 );
$format = $meta( 'release_format' ) ?: ( count( $tracks ) > 1 ? 'EP' : 'Single' );
$single = 'Single' === $format;

$date   = (string) $meta( 'release_date' ); // Ymd.
$when   = $date && $date > current_time( 'Ymd' ) ? 'Out ' . mysql2date( 'M j', $date ) : 'Out now';

$specs = 'audaci_track_specs';
$play  = 'audaci_preview_button';
// Track titles link once the track is live.
$title = function ( $t ) {
	$text = esc_html( get_the_title( $t ) );
	return 'publish' === get_post_status( $t ) ? sprintf( '<a href="%s">%s</a>', esc_url( get_permalink( $t ) ), $text ) : $text;
};

$buy      = $meta( 'release_beatport_url' ) ?: ( $lead ? $meta( 'track_beatport_url', $lead ) : '' );
$reel     = $file( $meta( 'release_promo_reel' ) );
$cover    = get_the_post_thumbnail( $id, 'large', array( 'alt' => get_the_title( $id ) . ' cover art', 'fetchpriority' => 'high' ) );
$preview  = $play( $lead, 'Preview', 'rel__preview' );

$videos = get_posts( array( 'post_type' => 'artist_video', 'numberposts' => 6, 'meta_key' => 'video_release', 'meta_value' => $id ) );
$sound  = $meta( 'release_tiktok_sound_url' );
$listen = array_filter( array(
	'YouTube'     => $meta( 'release_youtube_url' ),
	'Spotify'     => $meta( 'release_spotify_url' ),
	'Audiomack'   => $meta( 'release_audiomack_url' ),
	'Apple Music' => $meta( 'release_apple_url' ),
) );
$more = $primary ? array_slice( array_filter( audaci_artist_releases( $primary ), function ( $r ) use ( $id ) {
	return $r->ID !== $id;
} ), 0, 3 ) : array();
?>
<article class="rel">
  <header class="rel__head<?php echo $reel ? ' rel__head--reel' : ''; ?>">
    <?php if ( $reel ) : ?>
    <div class="rel__reel">
      <video src="<?php echo esc_url( $reel ); ?>" poster="<?php echo esc_url( (string) get_the_post_thumbnail_url( $id, 'large' ) ); ?>" autoplay muted loop playsinline preload="metadata"></video>
      <button type="button" class="rel__sound" aria-pressed="false">Sound on</button>
    </div>
    <?php endif; ?>
    <div class="rel__cover"><?php echo $cover; // phpcs:ignore ?></div>
    <div class="rel__id">
      <p class="rel__kicker"><?php echo esc_html( "$format · $when" ); ?></p>
      <?php if ( $single ) : ?>
      <h1 class="rel__song"><?php echo audaci_attribution( $id, 'release', esc_html( get_the_title( $id ) ) ); // phpcs:ignore ?></h1>
      <?php else : ?>
      <h1><?php echo esc_html( get_the_title( $id ) ); ?></h1>
      <p class="rel__credit"><?php echo audaci_byline( $id, 'release' ); // phpcs:ignore ?></p>
      <?php endif; ?>
    </div>
    <div class="rel__cta">
      <?php if ( $preview || $buy ) : ?>
      <div class="rel__pair">
        <?php echo $preview; // phpcs:ignore ?>
        <?php if ( $buy ) : ?><a class="rel__buy" href="<?php echo esc_url( $buy ); ?>" target="_blank" rel="noopener">Buy on Beatport</a><?php endif; ?>
      </div>
      <?php endif; ?>
      <?php if ( $lead ) : ?>
      <?php if ( ! $single ) : ?><p class="rel__kicker">Featured track</p><?php endif; ?>
      <p class="rel__lead"><?php echo implode( ' · ', array_filter( array( $single ? '' : audaci_attribution( $lead, 'track', $title( $lead ) ), esc_html( $specs( $lead ) ) ) ) ); // phpcs:ignore ?></p>
      <?php if ( $single && 'publish' === get_post_status( $lead ) ) : ?><p class="rel__lead"><a href="<?php echo esc_url( get_permalink( $lead ) ); ?>">View track details</a></p><?php endif; ?>
      <?php endif; ?>
      <?php if ( $buy ) : ?><p class="rel__note">Own it in full quality. Your purchase backs the artist, track by track.</p><?php endif; ?>
    </div>
  </header>

  <div class="rel__body">
    <div class="rel__main">
      <?php if ( ! $single && $tracks ) : ?>
      <section class="rel__tracks">
        <p class="rel__kicker">Full tracklist</p>
        <h2>Hear the tracks</h2>
        <ol>
          <?php foreach ( $tracks as $i => $t ) : $url = $meta( 'track_beatport_url', $t ) ?: $meta( 'release_beatport_url' ); ?>
          <li>
            <?php echo $play( $t, '', 'rel__play' ) ?: '<span class="rel__num">' . (int) ( $i + 1 ) . '</span>'; // phpcs:ignore ?>
            <div><b class="rel__song"><?php echo audaci_attribution( $t, 'track', $title( $t ) ); // phpcs:ignore ?></b><small><?php echo esc_html( $specs( $t ) ); ?></small></div>
            <?php if ( $url ) : ?><a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener" aria-label="Buy <?php echo esc_attr( get_the_title( $t ) ); ?> on Beatport">Buy</a><?php endif; ?>
          </li>
          <?php endforeach; ?>
        </ol>
      </section>
      <?php endif; ?>

      <?php if ( $primary ) : ?>
      <section class="rel__more">
        <h2>More from <?php echo esc_html( get_the_title( $primary ) ); ?></h2>
        <?php if ( $more ) : ?>
        <ul><?php foreach ( $more as $r ) : ?>
          <li><a href="<?php echo esc_url( get_permalink( $r ) ); ?>"><?php echo get_the_post_thumbnail( $r, 'medium', array( 'alt' => get_the_title( $r ), 'sizes' => '30vw' ) ) ?: esc_html( get_the_title( $r ) ); // phpcs:ignore ?></a></li>
        <?php endforeach; ?></ul>
        <?php endif; ?>
        <a class="rel__bar" href="<?php echo esc_url( get_permalink( $primary ) ); ?>"><span>View artist profile</span><span aria-hidden="true">&#8594;</span></a>
      </section>
      <?php endif; ?>
    </div>

    <div class="rel__side">
      <?php if ( $videos || $sound ) : ?>
      <section class="rel__tiktok">
        <h2>Watch on TikTok</h2>
        <?php if ( $videos ) : ?>
        <p>How people are using this sound.</p>
        <ul><?php foreach ( $videos as $v ) :
        	$url   = (string) get_post_meta( $v->ID, 'video_url', true );
        	$thumb = get_the_post_thumbnail( $v, 'medium', array( 'alt' => '', 'sizes' => '30vw' ) );
        	if ( preg_match( '~/video/(\d+)~', $url, $m ) ) {
        		printf( '<li><button type="button" data-video="%s" aria-label="Play %s">%s</button></li>', esc_attr( $m[1] ), esc_attr( get_the_title( $v ) ), $thumb ); // phpcs:ignore
        	} else {
        		printf( '<li><a href="%s" aria-label="Watch %s on TikTok" target="_blank" rel="noopener">%s</a></li>', esc_url( $url ), esc_attr( get_the_title( $v ) ), $thumb ); // phpcs:ignore
        	}
        endforeach; ?></ul>
        <dialog class="player" aria-label="Video player"><form method="dialog"><button>Close</button></form><div class="player__frame"></div></dialog>
        <?php endif; ?>
        <?php if ( $sound ) : ?><a class="rel__bar" href="<?php echo esc_url( $sound ); ?>" target="_blank" rel="noopener"><span>Use the sound on TikTok</span><span aria-hidden="true">&#8599;</span></a><?php endif; ?>
      </section>
      <?php endif; ?>

      <?php if ( $listen ) : ?>
      <section class="rel__listen">
        <h2>Add to your library</h2>
        <?php foreach ( $listen as $label => $url ) : ?>
        <a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><span><?php echo esc_html( $label ); ?></span><span aria-hidden="true">&#8599;</span></a>
        <?php endforeach; ?>
      </section>
      <?php endif; ?>
    </div>
  </div>
</article>
