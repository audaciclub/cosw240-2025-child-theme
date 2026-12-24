<?php
/**
 * Title: Audaci Music
 * Slug: audaci/music
 * Inserter: no
 */
?>
<div class="hub__in">
  <h1>Music</h1>
  <?php
  $releases = get_posts( array( 'post_type' => 'release', 'numberposts' => -1 ) );
  usort( $releases, function ( $a, $b ) {
  	return strcmp( (string) get_post_meta( $b->ID, 'release_date', true ), (string) get_post_meta( $a->ID, 'release_date', true ) );
  } );
  audaci_grid( $releases, 'Releases coming soon.' );
  ?>
</div>
