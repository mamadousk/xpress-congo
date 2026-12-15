/* Xpress Congo — interactions légères, sans dépendance */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    // 1. Ouverture / fermeture du menu mobile
    var nav = document.querySelector('.xc-nav');
    var menuToggle = document.querySelector('.xc-menu-toggle');
    if (nav && menuToggle) {
      menuToggle.addEventListener('click', function () {
        var open = nav.classList.toggle('is-open');
        menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
    }

    // 2. Barre de recherche repliable
    var searchToggle = document.querySelector('.xc-search-toggle');
    var searchPanel = document.querySelector('.xc-header__search');
    if (searchToggle && searchPanel) {
      searchToggle.addEventListener('click', function () {
        var open = searchPanel.classList.toggle('is-open');
        searchToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open) {
          var input = searchPanel.querySelector('input[type="search"]');
          if (input) { input.focus(); }
        }
      });
    }

    // 3. Copie du lien de l'article
    document.querySelectorAll('.xc-copy-link').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var url = btn.getAttribute('data-url') || window.location.href;
        var done = function () {
          var label = btn.querySelector('.xc-sr-only');
          if (label) {
            var old = label.textContent;
            label.textContent = 'Lien copié !';
            setTimeout(function () { label.textContent = old; }, 1800);
          }
        };
        if (navigator.clipboard && navigator.clipboard.writeText) {
          navigator.clipboard.writeText(url).then(done);
        } else {
          var tmp = document.createElement('textarea');
          tmp.value = url;
          document.body.appendChild(tmp);
          tmp.select();
          try { document.execCommand('copy'); done(); } catch (e) {}
          document.body.removeChild(tmp);
        }
      });
    });

    // 4. Barre de progression de lecture sur les articles
    var entry = document.querySelector('.xc-entry');
    var bar = document.querySelector('.xc-progress__bar');
    if (entry && bar) {
      var update = function () {
        var rect = entry.getBoundingClientRect();
        var total = rect.height - window.innerHeight;
        var progress = total > 0 ? Math.min(100, Math.max(0, (-rect.top / total) * 100)) : 0;
        bar.style.width = progress + '%';
      };
      window.addEventListener('scroll', update, { passive: true });
      update();
    }
  });
})();
