<?php
/**
 * Title: Audaci Artist Profile (sample)
 * Slug: audaci/artist-profile
 * Inserter: no
 */
?>
<div class="col">
  <div class="hero" data-component="campaign-hero" style="--accent:var(--lime)">
    <div class="hero__env"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/hero/bg-v1.webp' ) ); ?>" alt="" width="720" height="1280" fetchpriority="high"></div>
    <div class="hero__atmos" aria-hidden="true"></div>
    <div class="hero__gfx" aria-hidden="true"><i class="hero__line"></i></div>
    <div class="hero__artist"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/hero/elle-v.webp' ) ); ?>" alt="Elle B in a denim cap, white halter top and green skirt, fur coat over her shoulder" width="720" height="1000"></div>
    <div class="hero__fg" aria-hidden="true"></div>
    <div class="hero__ui">
      <a class="badge" href="#" data-component="latest-release-badge"><small>Latest release</small><strong data-field="campaign_badge_text">Ivory Nights EP</strong></a>
      <details class="dd" data-component="artist-directory"><summary>Artists</summary><ul><li><a href="#">Nathi501</a></li><li><a href="#">Simba MagneticDJ</a></li><li><a href="#">Lebza Vibe</a></li><li><a href="#">Zee Luxe</a></li><li><a href="#">Mvelo Keys</a></li><li><a href="#">Bando K</a></li></ul></details>
    </div>
  </div>
  <section class="profile" data-component="artist-identity">
    <div class="profile__top">
      <figure class="avatar" data-field="featured_image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/avatar-elle-b.webp' ) ); ?>" alt="Elle B" width="320" height="320"></figure>
      <div class="profile__id"><p class="profile__aff" data-field="artist_affiliation">Audaci Records</p><h1 class="profile__name" data-field="post_title">Elle B</h1></div>
    </div>
    <p class="profile__bio" data-field="artist_bio"><b>R&amp;B and soul</b> vocalist and founder of Audaci Records, writing for the new world. <em>(sample copy)</em></p>
    <div class="profile__meta">
      <a class="chip" href="#" data-field="genre" data-component="genre-tag">Genre: Amapiano</a>
      <p class="status" data-field="artist_status" data-component="artist-status"><b>Status:</b> New single dropping Friday. <time datetime="2026-12-02" data-field="artist_status_updated">2d ago</time></p>
    </div>
    <div class="collabs" data-component="collaborator-stack" data-field="artist_collaborators">
      <ul class="collabs__stack" aria-hidden="true"><li><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/collab1.webp' ) ); ?>" alt="" width="128" height="128"></li><li><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/collab2.webp' ) ); ?>" alt="" width="128" height="128"></li><li><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/collab3.webp' ) ); ?>" alt="" width="128" height="128"></li></ul>
      <div><p class="collabs__label">Top collaborators</p><p class="collabs__names"><a href="#">Nathi501</a>, <a href="#">Simba MagneticDJ</a>, <a href="#">Lebza Vibe</a></p></div>
    </div>
  </section>
  <nav class="pnav" aria-label="Elle B sections" data-component="profile-navigation"><ul>
    <li><a href="#" aria-current="page">Listen</a></li><li><a href="#">Watch</a></li><li><a href="#">F4F</a></li></ul></nav>
  <ul class="grid" data-component="release-grid"><li><a class="tile tile--latest" href="#"><span class=tag>LATEST</span><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/art1.webp' ) ); ?>" alt="Ivory Nights EP" width="360" height="360" loading="lazy"></a></li><li><a class="tile" href="#"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/art2.webp' ) ); ?>" alt="Sunday Groove" width="360" height="360" loading="lazy"></a></li><li><a class="tile" href="#"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/art3.webp' ) ); ?>" alt="Kasi Bounce" width="360" height="360" loading="lazy"></a></li><li><a class="tile" href="#"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/art4.webp' ) ); ?>" alt="Evo Sessions Vol. 2" width="360" height="360" loading="lazy"></a></li><li><a class="tile" href="#"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/art5.webp' ) ); ?>" alt="Midrand Nights" width="360" height="360" loading="lazy"></a></li><li><a class="tile" href="#"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/art6.webp' ) ); ?>" alt="Amapiano State of Mind" width="360" height="360" loading="lazy"></a></li></ul>
  </div>
  <section class="artist-more" data-component="campaign-cta more-artists">
    <div class="stripe stripe--footer"></div>
    <div class="artist-more__inner">
      <div class="cta"><p>F4F campaign</p><h2 data-field="campaign_cta_label">Join the F4F campaign.</h2><a class="btn ar" href="#" data-field="campaign_cta_url">Join F4F</a></div>
      <div class="more"><h2>More artists</h2><ul><li><a href="#">Nathi501</a></li><li><a href="#">Simba MagneticDJ</a></li><li><a href="#">Lebza Vibe</a></li><li><a href="#">Zee Luxe</a></li><li><a href="#">Mvelo Keys</a></li><li><a href="#">Bando K</a></li></ul></div>
    </div>
  </section>
