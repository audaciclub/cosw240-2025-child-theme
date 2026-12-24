// Release page: one preview at a time (loaded on tap), reel sound, TikTok overlay.
(function () {
  var audio = new Audio(), active = null;
  var video = document.querySelector('.rel__reel video'), sound = document.querySelector('.rel__sound');
  var dialog = document.querySelector('.player');

  function setSound(on) {
    if (!video) return;
    video.muted = !on;
    sound.setAttribute('aria-pressed', on);
    sound.textContent = on ? 'Sound off' : 'Sound on';
  }
  function stop() {
    audio.pause();
    if (active) active.setAttribute('aria-pressed', 'false');
    active = null;
  }
  audio.addEventListener('ended', stop);
  document.addEventListener('audaci:modal', function () { stop(); setSound(false); });

  if (video && matchMedia('(prefers-reduced-motion: reduce)').matches) {
    video.autoplay = false;
    video.pause();
    video.controls = true;
  }

  document.addEventListener('click', function (e) {
    var play = e.target.closest('[data-preview]');
    if (play) {
      var same = play === active;
      stop();
      if (same) return;
      setSound(false);
      active = play;
      play.setAttribute('aria-pressed', 'true');
      audio.src = play.dataset.preview;
      audio.play().catch(stop);
      return;
    }
    if (e.target.closest('.rel__sound')) {
      stop();
      setSound(video.muted);
      video.play();
      return;
    }
    var card = e.target.closest('[data-video]');
    if (card && dialog) {
      stop();
      setSound(false);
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
})();
