<?php
/**
 * Title: Audaci Track Page
 * Slug: audaci/track-page
 * Inserter: no
 */
if ( ! is_singular( 'track' ) ) {
	return;
}
$id       = get_queried_object_id();
$releases = get_posts( array( 'post_type' => 'release', 'numberposts' => -1, 'meta_query' => array( array( 'key' => 'release_tracks', 'value' => '"' . $id . '"', 'compare' => 'LIKE' ) ) ) );
$cover    = $releases ? get_the_post_thumbnail( $releases[0], 'large', array( 'alt' => get_the_title( $releases[0] ) . ' cover art', 'fetchpriority' => 'high' ) ) : '';
$buy      = get_post_meta( $id, 'track_beatport_url', true ) ?: ( $releases ? get_post_meta( $releases[0]->ID, 'release_beatport_url', true ) : '' );
$preview  = audaci_preview_button( $id, 'Preview', 'rel__preview' );
$specs    = audaci_track_specs( $id );
?>
<article class="rel">
  <header class="rel__head">
    <div class="rel__cover"><?php echo $cover; // phpcs:ignore ?></div>
    <div class="rel__id">
      <p class="rel__kicker">Track</p>
      <h1 class="rel__song"><?php echo audaci_attribution( $id, 'track', esc_html( get_the_title( $id ) ) ); // phpcs:ignore ?></h1>
    </div>
    <div class="rel__cta">
      <?php if ( $preview || $buy ) : ?>
      <div class="rel__pair">
        <?php echo $preview; // phpcs:ignore ?>
        <?php if ( $buy ) : ?><a class="rel__buy" href="<?php echo esc_url( $buy ); ?>" target="_blank" rel="noopener">Buy on Beatport</a><?php endif; ?>
      </div>
      <?php endif; ?>
      <?php if ( $specs ) : ?><p class="rel__lead"><?php echo esc_html( $specs ); ?></p><?php endif; ?>
    </div>
  </header>
  <?php if ( $releases ) : ?>
  <div class="rel__body">
    <div class="rel__main">
      <section class="rel__more">
        <h2>Appears on</h2>
        <ul><?php foreach ( $releases as $r ) : ?>
          <li><a href="<?php echo esc_url( get_permalink( $r ) ); ?>"><?php echo get_the_post_thumbnail( $r, 'medium', array( 'alt' => get_the_title( $r ), 'sizes' => '30vw' ) ) ?: esc_html( get_the_title( $r ) ); // phpcs:ignore ?></a></li>
        <?php endforeach; ?></ul>
      </section>
    </div>
  </div>
  <?php endif; ?>
</article>
