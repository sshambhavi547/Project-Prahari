// Prahari front-end behaviours - all keyboard accessible, no path-based gestures.

(function () {
  var STORAGE_KEY_SIZE = 'prahari_font_scale';
  var STORAGE_KEY_CONTRAST = 'prahari_high_contrast';

  function applyFontScale(scale) {
    document.documentElement.style.fontSize = (100 * scale) + '%';
  }

  window.resizeText = function (direction) {
    var current = parseFloat(sessionStorage.getItem(STORAGE_KEY_SIZE) || '1');
    if (direction === 0) {
      current = 1;
    } else {
      current = Math.min(1.4, Math.max(0.85, current + direction * 0.1));
    }
    sessionStorage.setItem(STORAGE_KEY_SIZE, current);
    applyFontScale(current);
  };

  window.toggleContrast = function () {
    var isOn = document.body.classList.toggle('high-contrast');
    sessionStorage.setItem(STORAGE_KEY_CONTRAST, isOn ? '1' : '0');
    document.getElementById('contrast-toggle').setAttribute('aria-pressed', isOn ? 'true' : 'false');
  };

  // Restore preferences on load
  document.addEventListener('DOMContentLoaded', function () {
    var savedScale = sessionStorage.getItem(STORAGE_KEY_SIZE);
    if (savedScale) applyFontScale(parseFloat(savedScale));

    if (sessionStorage.getItem(STORAGE_KEY_CONTRAST) === '1') {
      document.body.classList.add('high-contrast');
      var btn = document.getElementById('contrast-toggle');
      if (btn) btn.setAttribute('aria-pressed', 'true');
    }
  });

  // Ref 5.2.41: advise user before a context change (language switch reloads page)
  window.confirmLangSwitch = function (link) {
    var announcement = document.getElementById('lang-announcement');
    if (announcement) {
      announcement.textContent = link.getAttribute('lang') === 'hi'
        ? 'भाषा हिंदी में बदली जा रही है।'
        : 'Switching language to English.';
    }
    return true; // allow navigation; announcement is for screen reader users
  };

  // Ref 5.4.4: clear indication + confirmation before leaving to non-government site
  window.confirmExternal = function (link) {
    var dialog = document.getElementById('external-link-dialog');
    var msg = document.getElementById('ext-link-message');
    var continueBtn = document.getElementById('ext-link-continue');
    var cancelBtn = document.getElementById('ext-link-cancel');

    if (!dialog) return true;

    msg.textContent = 'This link will take you to an external, non-government website (' + link.hostname + '). Do you want to continue?';
    continueBtn.href = link.href;
    dialog.hidden = false;
    continueBtn.focus();

    function close() {
      dialog.hidden = true;
      link.focus();
    }
    cancelBtn.onclick = close;
    dialog.addEventListener('keydown', function esc(e) {
      if (e.key === 'Escape') { close(); dialog.removeEventListener('keydown', esc); }
    });

    return false; // block default navigation; modal's Continue link handles it
  };
})();
