// Artist page: Listen / Watch / F4F tabs and the click-to-play video overlay.
(function () {
  var tabs = document.querySelectorAll('.pnav a'), dialog = document.querySelector('.player');

  function show(id) {
    if (!document.getElementById(id) || !document.getElementById(id).classList.contains('panel')) id = 'listen';
    document.querySelectorAll('.panel').forEach(function (p) { p.hidden = p.id !== id; });
    tabs.forEach(function (a) {
      if (a.hash === '#' + id) a.setAttribute('aria-current', 'page'); else a.removeAttribute('aria-current');
    });
  }
  document.addEventListener('click', function (e) {
    var link = e.target.closest('a[href="#listen"],a[href="#watch"],a[href="#f4f"]');
    if (link) {
      e.preventDefault();
      history.replaceState(null, '', link.hash);
      show(link.hash.slice(1));
      if (!link.closest('.pnav')) document.querySelector('.pnav').scrollIntoView();
      return;
    }
    var card = e.target.closest('[data-video]');
    if (card && dialog) {
      var frame = document.createElement('iframe');
      frame.src = 'https://www.tiktok.com/player/v1/' + card.dataset.video + '?autoplay=1';
      frame.allow = 'autoplay; fullscreen; encrypted-media';
      frame.title = card.getAttribute('aria-label');
      dialog.querySelector('.player__frame').replaceChildren(frame);
      dialog.showModal();
    }
  });
  if (dialog) {
    dialog.addEventListener('click', function (e) { if (e.target === dialog) dialog.close(); });
    dialog.addEventListener('close', function () { dialog.querySelector('.player__frame').replaceChildren(); });
  }
  show(location.hash.slice(1));
})();
