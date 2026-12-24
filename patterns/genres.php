<?php
/**
 * Title: Audaci Genres
 * Slug: audaci/genres
 * Inserter: no
 */
?>
<div class="hub__in">
  <h1>Genres</h1>
  <ul class="genres"><?php
  $terms = get_terms( array( 'taxonomy' => 'genre', 'hide_empty' => false ) );
  foreach ( is_wp_error( $terms ) ? array() : $terms as $term ) {
  	printf( '<li><a href="%s"><span>%s</span><span aria-hidden="true">&#8594;</span></a></li>', esc_url( get_term_link( $term ) ), esc_html( html_entity_decode( $term->name ) ) );
  }
  ?></ul>
</div>
