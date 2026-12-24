<?php
/**
 * Title: Audaci Genre
 * Slug: audaci/genre-term
 * Inserter: no
 */
?>
<?php
if ( ! is_tax( 'genre' ) ) {
	return;
}
$term  = get_queried_object();
$query = array( 'tax_query' => array( array( 'taxonomy' => 'genre', 'terms' => $term->term_id ) ) );
?>
<div class="hub__in">
  <p class="hub__kick"><a href="<?php echo esc_url( home_url( '/genres/' ) ); ?>">Genres</a></p>
  <h1><?php echo esc_html( html_entity_decode( $term->name ) ); ?></h1>
  <h2>Artists</h2>
  <?php audaci_grid( audaci_artists( $query ), 'No artists tagged yet.' ); ?>
  <h2>Releases</h2>
  <?php audaci_grid( get_posts( array_merge( array( 'post_type' => 'release', 'numberposts' => -1 ), $query ) ), 'No releases tagged yet.' ); ?>
</div>
