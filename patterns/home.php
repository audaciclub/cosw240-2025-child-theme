<?php
/**
 * Title: Audaci Home
 * Slug: audaci/home
 * Inserter: no
 */
?>
<section class="home-hero" aria-label="Featured" style="--accent:var(--lime)">
    <picture class="home-hero__img"><source media="(min-width:900px)" srcset="<?php echo esc_url( get_theme_file_uri( 'assets/img/hero/bg-l2.webp' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/hero/bg-v2.webp' ) ); ?>" alt="" width="720" height="1280" fetchpriority="high"></picture>
    <picture class="home-hero__artist"><source media="(min-width:900px)" srcset="<?php echo esc_url( get_theme_file_uri( 'assets/img/hero/nathi-l.webp' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/hero/nathi-v.webp' ) ); ?>" alt="Nathi501 seated on a stool, resting his chin on his hand" width="720" height="1000"></picture>
    <div class="hero__ui">
      <a class="badge" href="#" data-component="latest-release-badge"><small>Latest release</small><strong data-field="campaign_badge_text">Ivory Nights EP</strong></a>
      <details class="dd" data-component="artist-directory"><summary>Artists</summary><ul><li><a href="#">Nathi501</a></li><li><a href="#">Simba MagneticDJ</a></li><li><a href="#">Lebza Vibe</a></li><li><a href="#">Zee Luxe</a></li><li><a href="#">Mvelo Keys</a></li><li><a href="#">Bando K</a></li></ul></details>
    </div>
    <div class="home-hero__copy">
      <p class="eyebrow">Los Angeles<span class="ar2" aria-hidden="true"></span><span class="sr">and</span>Gauteng <i>/</i> Independent sound</p>
      <h1>Made<br>to <em>move.</em></h1>
      <p class="home-hero__intro">From R&amp;B and soul to Amapiano, Afrobeats and Afrohouse, Audaci is a home for music that crosses scenes and creates its own lane.</p>
      <a class="btn ar" href="#explore">Explore Audaci</a>
    </div>
  </section>

  <div class="s-band" id="explore"><div class="s-band__in">
    <p>Find your frequency / search the site</p>
    <form class="s-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>"><label class="sr" for="hs">Search Audaci.Club</label><input id="hs" name="s" type="search" placeholder="Search music, artists, stories&hellip;"><button type="submit">Search</button></form>
  </div></div>

  <div class="bands">
    <article class="band band--a"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/band-artists.webp' ) ); ?>" alt="" width="480" height="480" loading="lazy"><div class="band__t"><p class="band__n">A / 001</p><h3>Artists</h3><p>Independent voices. Distinct perspectives. New directions.</p><a class="btn ar" href="#">Explore</a></div></article>
    <article class="band band--j"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/band-journal.webp' ) ); ?>" alt="" width="900" height="384" loading="lazy"><div class="band__t"><p class="band__n">A / 002</p><h3>Reflection Journal</h3><p>The ideas, scenes and stories behind the sound.</p><a class="btn ar" href="#">Explore</a></div></article>
    <article class="band band--g"><div class="band__t"><p class="band__n">A / 003</p><h3>Genre</h3><p>Soul at the center. Rhythm everywhere.</p><a class="btn ar" href="#">Explore</a></div><div class="band__img"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/band-genre.webp' ) ); ?>" alt="" width="900" height="284" loading="lazy"></div></article>
  </div>

  <section class="about">
    <svg class="crown" viewBox="0 0 13 7" aria-hidden="true" fill="currentColor" shape-rendering="crispEdges"><path d="M0 0h1v1h-1zM6 0h1v1h-1zM12 0h1v1h-1zM0 1h1v1h-1zM1 1h1v1h-1zM5 1h1v1h-1zM6 1h1v1h-1zM7 1h1v1h-1zM11 1h1v1h-1zM12 1h1v1h-1zM0 2h1v1h-1zM1 2h1v1h-1zM2 2h1v1h-1zM4 2h1v1h-1zM5 2h1v1h-1zM6 2h1v1h-1zM7 2h1v1h-1zM8 2h1v1h-1zM10 2h1v1h-1zM11 2h1v1h-1zM12 2h1v1h-1zM0 3h1v1h-1zM1 3h1v1h-1zM2 3h1v1h-1zM3 3h1v1h-1zM4 3h1v1h-1zM5 3h1v1h-1zM6 3h1v1h-1zM7 3h1v1h-1zM8 3h1v1h-1zM9 3h1v1h-1zM10 3h1v1h-1zM11 3h1v1h-1zM12 3h1v1h-1zM0 4h1v1h-1zM1 4h1v1h-1zM2 4h1v1h-1zM3 4h1v1h-1zM4 4h1v1h-1zM5 4h1v1h-1zM6 4h1v1h-1zM7 4h1v1h-1zM8 4h1v1h-1zM9 4h1v1h-1zM10 4h1v1h-1zM11 4h1v1h-1zM12 4h1v1h-1zM0 6h1v1h-1zM1 6h1v1h-1zM2 6h1v1h-1zM3 6h1v1h-1zM4 6h1v1h-1zM5 6h1v1h-1zM6 6h1v1h-1zM7 6h1v1h-1zM8 6h1v1h-1zM9 6h1v1h-1zM10 6h1v1h-1zM11 6h1v1h-1zM12 6h1v1h-1z"/></svg>
    <div class="about__in">
      <p class="sec__kick">02 / About Audaci</p>
      <h2>Your voice<br>in the <em>new world.</em></h2>
      <p>R&amp;B at the door of Alt&eacute;. Rooted in soul, moving with African sound. Music, artists and stories without borders.</p>
      <p>Audaci Records is an independent music label connecting R&amp;B and contemporary African music. We develop voices, release records, and build new pathways between artists and audiences.</p>
      <p class="sign ar">Independent by design.</p>
    </div>
    <span class="ghost" aria-hidden="true">02</span>
  </section>
