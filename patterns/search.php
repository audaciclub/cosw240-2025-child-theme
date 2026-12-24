<?php
/**
 * Title: Audaci Search
 * Slug: audaci/search
 * Inserter: no
 */
?>
<?php
global $wp_query;
$types = array( 'artist' => 'Artist', 'release' => 'Release', 'post' => 'Blog', 'page' => 'Page' );
?>
<div class="hub__in">
  <h1>Search</h1>
  <form class="s-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>"><label class="sr" for="rs">Search Audaci.Club</label><input id="rs" name="s" type="search" value="<?php echo esc_attr( get_search_query( false ) ); ?>"><button type="submit">Search</button></form>
  <?php if ( have_posts() ) : ?>
  <ul class="cards"><?php
  foreach ( $wp_query->posts as $post_item ) {
  	$type = get_post_type( $post_item );
  	audaci_card( $post_item, $types[ $type ] ?? '' );
  }
  ?></ul>
  <nav class="hub__pages" aria-label="Results pages"><?php echo wp_kses_post( (string) paginate_links() ); ?></nav>
  <?php else : ?>
  <p class="hub__empty">Nothing matched. Try an artist or release name.</p>
  <?php endif; ?>
</div>
