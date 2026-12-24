<?php
/**
 * Title: Audaci Artist HQ
 * Slug: audaci/artist-hq
 * Inserter: no
 */
?>
<div class="hub__in">
  <h1>Artist HQ</h1>
  <p>Your home base for releases and your page. Sign-in is opening soon.</p>
  <?php $claim = audaci_claim_record(); if ( $claim ) : ?>
  <p class="notice" role="status">You are invited to claim the profile for <?php echo esc_html( html_entity_decode( get_the_title( $claim ) ) ); ?> (record #<?php echo (int) $claim; ?>). Claiming opens soon.</p>
  <?php endif; ?>
  <div class="hq">
    <section class="hq__card hq__card--artists">
      <h2>Audaci artists</h2>
      <ul><li>Submit releases</li><li>Update your artist page</li><li>Choose your page look</li></ul>
      <button type="button" disabled>Artist sign in</button>
    </section>
    <section class="hq__card">
      <h2>Collaborators</h2>
      <ul><li>Claim the profile for your credits</li><li>Keep your details up to date</li><li>Ask for your page to be removed</li></ul>
      <button type="button" disabled>Claim your profile</button>
      <button type="button" disabled>Collaborator sign in</button>
      <button type="button" class="hq__quiet" disabled>Request page removal</button>
    </section>
    <?php
    $can    = audaci_can_invite();
    $map    = $can ? audaci_invite_map() : array();
    $result = isset( $_GET['invite'] ) ? sanitize_key( $_GET['invite'] ) : ''; // phpcs:ignore
    $notes  = array(
    	'sent'     => 'Invite emailed.',
    	'record'   => 'Choose your name, the song and the collaborator.',
    	'confirm'  => 'Confirm this is the person credited on the song.',
    	'phone'    => 'Enter the number with its country code, for example +27 82 123 4567.',
    	'email'    => 'That email did not send. Check the address.',
    	'mismatch' => 'That contact does not match our records. Nothing was sent. Check it, or contact the label.',
    );
    $off    = $map ? '' : ' disabled';
    ?>
    <section class="hq__card hq__invite" id="invite">
      <h2>Invite a collaborator</h2>
      <p>Pick your name and song, then the person credited on it.</p>
      <?php if ( isset( $notes[ $result ] ) ) : ?><p class="notice<?php echo 'sent' === $result ? '' : ' notice--error'; ?>" role="status"><?php echo esc_html( $notes[ $result ] ); ?></p><?php endif; ?>
      <?php if ( $can && ! $map ) : ?><p>No songs have an unclaimed collaborator yet.</p><?php endif; ?>
      <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"<?php echo $map ? ' target="_blank"' : ''; ?>>
        <input type="hidden" name="action" value="audaci_invite">
        <?php if ( $can ) { wp_nonce_field( 'audaci_invite' ); } ?>
        <label>Artist<select name="artist" required<?php echo $off; ?>><option value="">Choose your name</option><?php
        foreach ( $map as $id => $artist ) {
        	printf( '<option value="%d">%s</option>', (int) $id, esc_html( $artist['name'] ) );
        }
        ?></select></label>
        <label>Song<select name="track" required disabled><option value="">Choose a song</option></select></label>
        <label>Collaborator<select name="record" required disabled><option value="">Choose a collaborator</option></select></label>
        <p class="hq__match" aria-live="polite" hidden></p>
        <label class="hq__confirm"><input type="checkbox" name="confirm" value="1" required<?php echo $off; ?>>This is the person credited on this song</label>
        <label>WhatsApp number<input type="tel" name="phone" placeholder="+27 82 123 4567"<?php echo $off; ?>></label>
        <button type="submit" name="channel" value="whatsapp"<?php echo $off; ?>>Send claim profile</button>
        <details><summary>Send email instead</summary>
          <label>Email<input type="email" name="email"<?php echo $off; ?>></label>
          <button type="submit" name="channel" value="email" formtarget="_self"<?php echo $off; ?>>Email claim profile</button>
        </details>
      </form>
      <?php if ( $map ) : ?><script type="application/json" id="invite-data"><?php echo wp_json_encode( $map, JSON_HEX_TAG | JSON_HEX_AMP ); ?></script><?php endif; ?>
    </section>
  </div>
</div>
