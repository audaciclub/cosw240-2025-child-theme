<?php
/**
 * Title: Audaci Blog
 * Slug: audaci/blog
 * Inserter: no
 */
?>
<div class="hub__in">
  <h1>Blog</h1>
  <?php audaci_grid( get_posts( array( 'numberposts' => 24 ) ), 'Stories coming soon.' ); ?>
</div>
