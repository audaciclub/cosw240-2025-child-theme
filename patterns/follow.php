<?php
/**
 * Title: Audaci Contact
 * Slug: audaci/follow
 * Inserter: no
 */
$sent  = isset( $_GET['sent'] ) ? (int) $_GET['sent'] : null; // phpcs:ignore
$links = array();
foreach ( audaci_label_socials() as $key => $label ) {
	if ( audaci_label_social( $key ) ) {
		$links[ $label ] = audaci_label_social( $key );
	}
}
?>
<div class="hub__in hub__in--tight">
  <?php if ( $links ) : ?>
  <h2>Follow the label</h2>
  <ul class="genres"><?php
  foreach ( $links as $label => $url ) {
  	printf( '<li><a href="%s" target="_blank" rel="noopener"><span>%s</span><span aria-hidden="true">&#8599;</span></a></li>', esc_url( $url ), esc_html( $label ) );
  }
  ?></ul>
  <?php endif; ?>
  <h2 id="message">Send us a message</h2>
  <?php if ( 1 === $sent ) : ?>
  <p class="notice" role="status">Message received. We will be in touch.</p>
  <?php elseif ( 0 === $sent ) : ?>
  <p class="notice notice--error" role="alert">That did not send. Fill in every field and try again.</p>
  <?php endif; ?>
  <form class="contact" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
    <input type="hidden" name="action" value="audaci_contact">
    <?php wp_nonce_field( 'audaci_contact', '_audaci', false ); ?>
    <label>Name<input type="text" name="your_name" autocomplete="name" required></label>
    <label>Email<input type="email" name="your_email" autocomplete="email" required></label>
    <label>Message<textarea name="your_message" rows="6" required></textarea></label>
    <label class="sr" aria-hidden="true">Leave empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
    <button type="submit">Send message</button>
  </form>
</div>