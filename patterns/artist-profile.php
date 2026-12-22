<?php
/**
 * Title: Audaci Artist Profile
 * Slug: audaci/artist-profile
 * Inserter: no
 */
$id = get_queried_object_id();
if ( ! is_singular( 'artist' ) ) {
	return;
}
$acf  = function_exists( 'get_field' );
$get  = function ( $name, $format = true ) use ( $id, $acf ) {
	return $acf ? get_field( $name, $id, $format ) : '';
};
$name = get_the_title( $id );

// Elle B keeps the sample art until real images are uploaded.
$sample = 'elle-b' === get_post_field( 'post_name', $id );
$cutout = $get( 'artist_hero_cutout' );
// The Background Selector plugin swaps in the chosen image.
$canvas = apply_filters( 'audaci_artist_canvas', get_theme_file_uri( 'assets/img/hero/bg-v1.webp' ), $id );
$genres = taxonomy_exists( 'genre' ) ? get_the_terms( $id, 'genre' ) : false;
$status = $get( 'artist_status' );
$date   = $get( 'artist_status_updated', false ); // stored as Ymd.
$collab = array_filter( (array) $get( 'artist_collaborators' ) );

$releases = audaci_artist_releases( $id );
$videos = get_posts( array( 'post_type' => 'artist_video', 'numberposts' => 12, 'meta_key' => 'video_artist', 'meta_value' => $id ) );
$links  = function ( $fields ) use ( $get ) {
	$out = '';
	foreach ( $fields as $field => $label ) {
		$url = $get( $field );
		if ( $url ) {
			$out .= sprintf( '<li><a class="btn ar" href="%s" target="_blank" rel="noopener">%s</a></li>', esc_url( $url ), esc_html( $label ) );
		}
	}
	return $out;
};
$listen = $links( array( 'artist_beatport_url' => 'Beatport' ) );
?>
<div class="col">
  <div class="hero" data-component="campaign-hero" style="--accent:var(--lime)">
    <div class="hero__env"><img src="<?php echo esc_url( $canvas ); ?>" alt="" width="720" height="1280" fetchpriority="high"></div>
    <div class="hero__atmos" aria-hidden="true"></div>
    <div class="hero__gfx" aria-hidden="true"><i class="hero__line"></i></div>
    <?php if ( $cutout ) : ?>
    <div class="hero__artist"><?php echo wp_get_attachment_image( $cutout, 'large', false, array( 'alt' => $name ) ); ?></div>
    <?php elseif ( $sample ) : ?>
    <div class="hero__artist"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/hero/elle-v.webp' ) ); ?>" alt="<?php echo esc_attr( $name ); ?>" width="720" height="1000"></div>
    <?php endif; ?>
    <div class="hero__fg" aria-hidden="true"></div>
    <div class="hero__ui">
      <?php if ( $releases ) : ?>
      <a class="badge" href="#listen" data-component="latest-release-badge"><small>Latest release</small><strong><?php echo esc_html( get_the_title( $releases[0] ) ); ?></strong></a>
      <?php else : ?>
      <span></span>
      <?php endif; ?>
      <details class="dd" data-component="artist-directory"><summary>Artists</summary><ul><?php audaci_artist_links(); ?></ul></details>
    </div>
  </div>
  <section class="profile" data-component="artist-identity">
    <div class="profile__top">
      <figure class="avatar" data-field="featured_image"><?php
      if ( has_post_thumbnail( $id ) ) {
      	echo get_the_post_thumbnail( $id, 'medium', array( 'alt' => $name ) );
      } elseif ( $sample ) {
      	printf( '<img src="%s" alt="%s" width="320" height="320">', esc_url( get_theme_file_uri( 'assets/img/avatar-elle-b.webp' ) ), esc_attr( $name ) );
      }
      ?></figure>
      <div class="profile__id"><p class="profile__aff" data-field="artist_affiliation"><?php echo esc_html( $get( 'artist_affiliation' ) ?: 'Audaci Records' ); ?></p><h1 class="profile__name" data-field="post_title"><?php echo esc_html( $name ); ?></h1></div>
    </div>
    <?php if ( $get( 'artist_bio' ) ) : ?>
    <p class="profile__bio" data-field="artist_bio"><?php echo nl2br( esc_html( $get( 'artist_bio' ) ) ); ?></p>
    <?php endif; ?>
    <div class="profile__meta">
      <?php if ( $genres && ! is_wp_error( $genres ) ) : ?>
      <a class="chip" href="<?php echo esc_url( get_term_link( $genres[0] ) ); ?>" data-component="genre-tag">Genre: <?php echo esc_html( $genres[0]->name ); ?></a>
      <?php endif; ?>
      <?php if ( $status ) : ?>
      <p class="status" data-component="artist-status"><b>Status:</b> <?php echo esc_html( $status ); ?><?php if ( $date ) : ?> <time datetime="<?php echo esc_attr( mysql2date( 'Y-m-d', $date ) ); ?>"><?php echo esc_html( mysql2date( 'M j', $date ) ); ?></time><?php endif; ?></p>
      <?php endif; ?>
    </div>
    <?php if ( $collab ) : ?>
    <div class="collabs" data-component="collaborator-stack">
      <ul class="collabs__stack" aria-hidden="true"><?php foreach ( $collab as $c ) { echo '<li>' . get_the_post_thumbnail( $c, 'thumbnail', array( 'alt' => '' ) ) . '</li>'; } ?></ul>
      <div><p class="collabs__label">Top collaborators</p><p class="collabs__names"><?php
      echo implode( ', ', array_map( function ( $c ) {
      	return sprintf( '<a href="%s">%s</a>', esc_url( get_permalink( $c ) ), esc_html( get_the_title( $c ) ) );
      }, $collab ) );
      ?></p></div>
    </div>
    <?php endif; ?>
  </section>
  <nav class="pnav" aria-label="<?php echo esc_attr( $name ); ?> sections" data-component="profile-navigation"><ul>
    <li><a href="#listen" aria-current="page">Listen</a></li><li><a href="#watch">Watch</a></li><li><a href="#f4f">F4F</a></li></ul></nav>

  <div class="panel" id="listen">
    <?php if ( $releases ) : ?>
    <ul class="grid" data-component="release-grid"><?php
    foreach ( $releases as $i => $r ) :
    	// Until release pages exist, a cover opens the first streaming link filled in.
    	$href = '';
    	foreach ( array( 'spotify', 'apple', 'youtube', 'beatport' ) as $service ) {
    		$href = $href ?: (string) get_post_meta( $r->ID, "release_{$service}_url", true );
    	}
    	$cover = get_the_post_thumbnail( $r, 'medium_large', array( 'alt' => get_the_title( $r ), 'sizes' => '33vw' ) ) ?: esc_html( get_the_title( $r ) );
    	$tag   = 0 === $i ? '<span class="tag">LATEST</span>' : '';
    	$class = 0 === $i ? 'tile tile--latest' : 'tile';
    	if ( $href ) {
    		printf( '<li><a class="%s" href="%s" target="_blank" rel="noopener">%s%s</a></li>', esc_attr( $class ), esc_url( $href ), $tag, $cover ); // phpcs:ignore
    	} else {
    		printf( '<li><span class="%s">%s%s</span></li>', esc_attr( $class ), $tag, $cover ); // phpcs:ignore
    	}
    endforeach;
    ?></ul>
    <?php endif; ?>
    <?php
    if ( $listen ) {
    	echo '<ul class="links">' . $listen . '</ul>'; // phpcs:ignore
    } elseif ( ! $releases ) {
    	echo '<p class="panel__empty">Releases coming soon.</p>';
    }
    ?>
  </div>

  <div class="panel" id="watch">
    <?php if ( $videos ) : ?>
    <ul class="grid"><?php
    foreach ( $videos as $v ) :
    	$url   = (string) ( $acf ? get_field( 'video_url', $v->ID ) : '' );
    	$title = get_the_title( $v );
    	$thumb = '<span class="shorts__thumb">' . get_the_post_thumbnail( $v, 'medium_large', array( 'alt' => '' ) ) . '</span>';
    	if ( preg_match( '~/video/(\d+)~', $url, $m ) ) {
    		printf( '<li><button type="button" class="shorts" data-video="%s" aria-label="Play %s">%s</button></li>', esc_attr( $m[1] ), esc_attr( $title ), $thumb ); // phpcs:ignore
    	} else {
    		printf( '<li><a class="shorts" href="%s" aria-label="Watch %s on TikTok" target="_blank" rel="noopener">%s</a></li>', esc_url( $url ), esc_attr( $title ), $thumb ); // phpcs:ignore
    	}
    endforeach;
    ?></ul>
    <dialog class="player" aria-label="Video player"><form method="dialog"><button>Close</button></form><div class="player__frame"></div></dialog>
    <?php else : ?>
    <p class="panel__empty">Videos coming soon.</p>
    <?php endif; ?>
  </div>

  <div class="panel" id="f4f">
    <?php echo audaci_f4f_panel( $name, $get ); // phpcs:ignore ?>
  </div>
  </div>
  <section class="artist-more" data-component="campaign-cta more-artists">
    <div class="stripe stripe--footer"></div>
    <div class="artist-more__inner">
      <div class="cta"><p>F4F campaign</p><h2>Join the F4F campaign.</h2><a class="btn ar" href="#f4f">Join F4F</a></div>
      <div class="more"><h2>More artists</h2><ul><?php audaci_artist_links(); ?></ul></div>
    </div>
  </section>
