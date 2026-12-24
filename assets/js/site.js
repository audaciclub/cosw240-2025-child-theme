// Streaming and video links open in a pop-up player. Sites that refuse embedding open in a new tab.
(function () {
  var dialog;

  function embed(a) {
    var host = a.hostname.replace(/^www\./, ''), path = a.pathname, m;
    if (host === 'youtu.be' && (m = path.match(/^\/([\w-]{11})/))) return ['https://www.youtube-nocookie.com/embed/' + m[1], 'video'];
    if (host === 'youtube.com' || host === 'music.youtube.com') {
      m = new URLSearchParams(a.search).get('v') || (path.match(/^\/shorts\/([\w-]{11})/) || [])[1];
      return m && /^[\w-]{11}$/.test(m) ? ['https://www.youtube-nocookie.com/embed/' + m, 'video'] : null;
    }
    if (host === 'open.spotify.com' && (m = path.match(/\/(track|album|artist|playlist)\/(\w+)/))) return ['https://open.spotify.com/embed/' + m[1] + '/' + m[2], 'audio'];
    if (host === 'music.apple.com') return ['https://embed.music.apple.com' + path + a.search, 'audio'];
    if (host === 'audiomack.com' && (m = path.match(/^\/([\w-]+)\/(song|album)\/([\w-]+)/))) return ['https://audiomack.com/embed/' + m[1] + '/' + m[2] + '/' + m[3], 'audio'];
    if (host === 'tiktok.com' && (m = path.match(/\/video\/(\d+)/))) return ['https://www.tiktok.com/player/v1/' + m[1], 'tall'];
    return null;
  }

  function build() {
    dialog = document.createElement('dialog');
    dialog.innerHTML = '<div class="modal__bar"><a target="_blank" rel="noopener">Open in app &#8599;</a><button type="button">Close</button></div><div></div>';
    document.body.appendChild(dialog);
    dialog.addEventListener('click', function (e) { if (e.target === dialog || e.target.tagName === 'BUTTON') dialog.close(); });
    dialog.addEventListener('close', function () { dialog.lastChild.replaceChildren(); });
  }

  document.addEventListener('click', function (e) {
    var a = e.target.closest('a[href]');
    if (!a || e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || !/^https?:$/.test(a.protocol) || a.host === location.host || a.closest('dialog')) return;
    var found = embed(a);
    if (!found || !window.HTMLDialogElement) {
      a.target = '_blank';
      a.rel = 'noopener';
      return;
    }
    e.preventDefault();
    if (!dialog) build();
    var frame = document.createElement('iframe');
    frame.src = found[0];
    frame.allow = 'autoplay; fullscreen; encrypted-media';
    frame.referrerPolicy = 'strict-origin-when-cross-origin';
    frame.title = a.textContent.trim() || 'Player';
    dialog.className = 'modal modal--' + found[1];
    dialog.querySelector('a').href = a.href;
    dialog.lastChild.replaceChildren(frame);
    document.dispatchEvent(new Event('audaci:modal'));
    dialog.showModal();
  });
})();

// Artist HQ invite: each list only offers what belongs to the choice above it.
(() => {
  const source = document.getElementById('invite-data');
  if (!source) return;
  const data = JSON.parse(source.textContent);
  const form = source.parentNode.querySelector('form');
  const { artist, track, record, confirm } = form.elements;
  const match = form.querySelector('.hq__match');
  const fill = (select, entries) => {
    select.length = 1;
    entries.forEach(([value, text]) => select.add(new Option(text, value)));
    select.disabled = !entries.length;
  };
  const songs = () => data[artist.value]?.songs || {};
  const reset = () => { match.hidden = true; confirm.checked = false; };
  artist.addEventListener('change', () => {
    fill(track, Object.entries(songs()).map(([id, s]) => [id, s.title]));
    fill(record, []);
    reset();
  });
  track.addEventListener('change', () => {
    fill(record, Object.entries(songs()[track.value]?.collabs || {}));
    reset();
  });
  record.addEventListener('change', () => {
    reset();
    if (!record.value) return;
    match.textContent = `${songs()[track.value].credit} | ${record.selectedOptions[0].text}, record #${record.value}`;
    match.hidden = false;
  });
})();
