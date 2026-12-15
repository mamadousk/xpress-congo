/* Xpress Congo — interactions légères, sans dépendance */
(function () {
  'use strict';

  var reduceMotion = window.matchMedia
    ? window.matchMedia('(prefers-reduced-motion: reduce)').matches
    : false;

  /* ---------------------------------------------------------------------
     1. Bandeau « Dernières minutes » : boucle infinie
     ------------------------------------------------------------------ */
  function timeAgo(ts) {
    var diff = Math.max(0, Math.floor(Date.now() / 1000) - ts);
    if (diff < 60) return 'à l’instant';
    if (diff < 3600) return 'il y a ' + Math.round(diff / 60) + ' min';
    if (diff < 86400) return 'il y a ' + Math.round(diff / 3600) + ' h';
    if (diff < 172800) return 'hier';
    return null; // au-delà : on garde la date rédigée par PHP
  }

  function refreshTimes() {
    var nodes = document.querySelectorAll('.xc-ticker__time[data-xc-ts]');
    Array.prototype.forEach.call(nodes, function (el) {
      var ts = parseInt(el.getAttribute('data-xc-ts'), 10);
      if (!ts) return;
      var label = timeAgo(ts);
      if (label && label !== el.textContent) el.textContent = label;
    });
  }

  function initTicker(bar) {
    var viewport = bar.querySelector('[data-xc-viewport]');
    var track = bar.querySelector('[data-xc-track]');
    if (!viewport || !track) return;

    var base = track.querySelector('[data-xc-group]');
    if (!base) return;

    var speed = parseFloat(bar.getAttribute('data-xc-speed'));
    if (!speed || speed < 10) speed = 62;

    var isStatic = bar.classList.contains('is-static');
    var shift = 0;

    /* Largeur d'un groupe => distance à parcourir pour retomber sur ses pieds. */
    function measure() {
      // On repart du rendu serveur (deux groupes) avant de recalculer.
      Array.prototype.forEach.call(track.querySelectorAll('[data-xc-clone]'), function (n) {
        n.parentNode.removeChild(n);
      });

      var w = base.getBoundingClientRect().width;
      if (!w) {
        // Largeur indisponible (bandeau masqué) : on garde le réglage CSS par défaut.
        bar.classList.add('is-measured');
        return;
      }
      shift = w;

      if (!isStatic) {
        var vw = viewport.clientWidth || 1;
        var total = track.getBoundingClientRect().width;
        var guard = 0;
        // Écran très large : on double le contenu jusqu'à couvrir 2 x la fenêtre.
        while (total < vw * 2 && guard < 6) {
          var clone = base.cloneNode(true);
          clone.setAttribute('data-xc-clone', '1');
          clone.setAttribute('aria-hidden', 'true');
          Array.prototype.forEach.call(clone.querySelectorAll('a'), function (a) {
            a.setAttribute('tabindex', '-1');
          });
          track.appendChild(clone);
          total += w;
          guard++;
        }
      }

      track.style.setProperty('--xc-ticker-shift', shift.toFixed(2) + 'px');
      var dur = Math.min(240, Math.max(8, shift / speed));
      track.style.setProperty('--xc-ticker-duration', dur.toFixed(2) + 's');
      bar.classList.add('is-measured');
    }

    /* Contrôle pause / lecture */
    var btn = bar.querySelector('[data-xc-toggle]');
    if (btn) {
      btn.addEventListener('click', function () {
        var paused = bar.classList.toggle('is-paused');
        btn.setAttribute('aria-pressed', paused ? 'true' : 'false');
        btn.setAttribute('title', paused
          ? 'Reprendre le défilement'
          : 'Mettre le défilement en pause');
        var txt = btn.querySelector('.xc-ticker__btn-text');
        if (txt) txt.textContent = paused ? 'Lire' : 'Pause';
      });
    }

    /* Une nouvelle publication arrive-t-elle ? On relit la largeur. */
    window.addEventListener('resize', debounce(measure, 220));
    if (document.fonts && document.fonts.ready) {
      document.fonts.ready.then(measure);
    }
    measure();

    if (!isStatic && !reduceMotion) {
      // Re-mesure discrète quand le bandeau sort du champ (contenus lazy).
      var recheck = function () { measure(); };
      document.addEventListener('visibilitychange', function () {
        if (!document.hidden) setTimeout(recheck, 300);
      });
    }
  }

  /* ---------------------------------------------------------------------
     2. Utilitaires
     ------------------------------------------------------------------ */
  function debounce(fn, wait) {
    var t;
    return function () {
      clearTimeout(t);
      var args = arguments, ctx = this;
      t = setTimeout(function () { fn.apply(ctx, args); }, wait);
    };
  }

  function onReady(fn) {
    if (document.readyState !== 'loading') fn();
    else document.addEventListener('DOMContentLoaded', fn);
  }

  onReady(function () {
    /* --- Bandeau défilant --- */
    Array.prototype.forEach.call(document.querySelectorAll('[data-xc-ticker]'), initTicker);
    if (!reduceMotion) setInterval(refreshTimes, 30000);

    /* --- Horloge Kinshasa --- */
    var clock = document.querySelector('[data-xc-clock]');
    if (clock) {
      var fmt = null;
      try {
        fmt = new Intl.DateTimeFormat('fr-FR', { hour: '2-digit', minute: '2-digit', timeZone: 'Africa/Kinshasa' });
      } catch (e) { fmt = null; }
      var tickClock = function () {
        if (!fmt) { clock.style.display = 'none'; return; }
        clock.textContent = fmt.format(new Date()) + ' · GMT+1';
      };
      tickClock();
      setInterval(tickClock, 20000);
    }

    /* --- 1. Menu mobile --- */
    var nav = document.querySelector('.xc-nav');
    var menuToggle = document.querySelector('.xc-menu-toggle');
    if (nav && menuToggle) {
      menuToggle.addEventListener('click', function () {
        var open = nav.classList.toggle('is-open');
        menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
    }

    /* --- 1bis. Sous-menus au doigt ---
       Sur tablette et téléphone, il n'y a pas de :hover : le premier tap sur une
       rubrique qui a des sous-rubriques les ouvre, le second suit le lien.
       (Sous 860 px, les sous-rubriques sont déjà affichées : rien à faire.) */
    if (nav) {
      var closeAll = function (except) {
        Array.prototype.forEach.call(nav.querySelectorAll('.menu-item-has-children'), function (li) {
          if (li !== except) li.classList.remove('is-open');
        });
      };
      Array.prototype.forEach.call(nav.querySelectorAll('.menu-item-has-children'), function (li) {
        var link = null, kids = li.children;
        for (var k = 0; k < kids.length; k++) {
          if (kids[k].tagName === 'A') { link = kids[k]; break; }
        }
        if (!link) return;
        link.addEventListener('click', function (e) {
          if (window.innerWidth <= 860) return;            // sous-rubriques déjà visibles
          if (!window.matchMedia || !window.matchMedia('(hover: none)').matches) return;
          if (!li.classList.contains('is-open')) {
            e.preventDefault();
            closeAll(li);
            li.classList.add('is-open');
            var first = li.querySelector('.sub-menu a');
            if (first) first.focus();
          }
        });
      });
      document.addEventListener('click', function (e) {
        if (!nav.contains(e.target)) closeAll(null);
      });
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
          closeAll(null);
          if (nav.classList.contains('is-open') && menuToggle) {
            nav.classList.remove('is-open');
            menuToggle.setAttribute('aria-expanded', 'false');
            menuToggle.focus();
          }
        }
      });
    }

    /* --- 2. Recherche repliable --- */
    var searchToggle = document.querySelector('.xc-search-toggle');
    var searchPanel = document.querySelector('.xc-header__search');
    if (searchToggle && searchPanel) {
      searchToggle.addEventListener('click', function () {
        var open = searchPanel.classList.toggle('is-open');
        searchToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open) {
          var input = searchPanel.querySelector('input[type="search"]');
          if (input) input.focus();
        }
      });
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && searchPanel.classList.contains('is-open')) {
          searchPanel.classList.remove('is-open');
          searchToggle.setAttribute('aria-expanded', 'false');
          searchToggle.focus();
        }
      });
    }

    /* --- 3. Ombre de la navigation collante --- */
    if (nav && window.innerWidth > 860) {
      var sentinel = document.createElement('div');
      sentinel.setAttribute('aria-hidden', 'true');
      sentinel.style.cssText = 'height:1px;width:1px';
      nav.parentNode.insertBefore(sentinel, nav);
      var onScrollNav = function () {
        var r = sentinel.getBoundingClientRect();
        nav.classList.toggle('is-stuck', r.top <= 0);
      };
      window.addEventListener('scroll', onScrollNav, { passive: true });
      onScrollNav();
    }

    /* --- 4. Copie du lien de l'article --- */
    Array.prototype.forEach.call(document.querySelectorAll('.xc-copy-link'), function (btn) {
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

    /* --- 5. Barre de progression de lecture --- */
    var entry = document.querySelector('.xc-entry');
    var bar = document.querySelector('.xc-progress__bar');
    if (entry && bar) {
      var raf = false;
      var update = function () {
        var rect = entry.getBoundingClientRect();
        var total = rect.height - window.innerHeight;
        var progress = total > 0 ? Math.min(100, Math.max(0, (-rect.top / total) * 100)) : 0;
        bar.style.width = progress + '%';
        raf = false;
      };
      window.addEventListener('scroll', function () {
        if (!raf) { raf = true; window.requestAnimationFrame(update); }
      }, { passive: true });
      update();
    }

    /* --- 6. Apparition des blocs au défilement --- */
    var revealTargets = document.querySelectorAll('.xc-card, .xc-side-card, .xc-list li, .xc-lead');
    if (!reduceMotion && 'IntersectionObserver' in window && revealTargets.length) {
      Array.prototype.forEach.call(revealTargets, function (el) {
        el.classList.add('xc-reveal');
        var parent = el.parentNode;
        var idx = Array.prototype.indexOf.call(parent.children, el);
        if (idx > 0) el.style.setProperty('--xc-delay', Math.min(idx, 5) * 70 + 'ms');
      });
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
          if (en.isIntersecting) {
            en.target.classList.add('is-inview');
            io.unobserve(en.target);
          }
        });
      }, { rootMargin: '0px 0px -8% 0px', threshold: 0.06 });
      Array.prototype.forEach.call(revealTargets, function (el) { io.observe(el); });
      // Sécurité : tout afficher après 2,5 s si l'observateur échoue.
      setTimeout(function () {
        Array.prototype.forEach.call(document.querySelectorAll('.xc-reveal:not(.is-inview)'), function (el) {
          el.classList.add('is-inview');
        });
      }, 2500);
    }

    /* --- 7. Annonces AdSense : poussées à l'approche du viewport ---
       Les unités du haut de page sont déjà poussées par l'extrait officiel
       (inline). Celles marquées data-xc-ad-lazy ne sont demandées que lorsqu'elles
       approchent de l'écran : moins de requêtes concurrentes au chargement,
       Core Web Vitals préservés, et jamais plus d'un push par unité. */
    var lazyAds = document.querySelectorAll('ins.adsbygoogle[data-xc-ad-lazy]');
    function pushAd(el) {
      if (el.getAttribute('data-xc-ad-pushed')) return;
      el.setAttribute('data-xc-ad-pushed', '1');
      try { (window.adsbygoogle = window.adsbygoogle || []).push({}); } catch (e) {}
    }
    if (lazyAds.length) {
      var all = Array.prototype.slice.call(lazyAds);
      if ('IntersectionObserver' in window) {
        var adIO = new IntersectionObserver(function (entries) {
          entries.forEach(function (en) {
            if (!en.isIntersecting) return;
            pushAd(en.target);
            adIO.unobserve(en.target);
          });
        }, { rootMargin: '250px 0px' });
        all.forEach(function (el) { adIO.observe(el); });
      } else {
        all.forEach(pushAd); // pas d'IntersectionObserver : comportement par défaut
      }
      // Filet de sécurité : un bandeau jamais atteint (rubrique masquée, iframe
      // du Customizer…) doit tout de même être demandé.
      setTimeout(function () { all.forEach(pushAd); }, 5000);

      // Si la régie est appelée mais ne rend rien (bloqueur, absence de fill),
      // on retire notre propre réservation d'espace : un cadre vide ne doit pas
      // avaler la page. Aucun élément d'annonce rempli n'est masqué ni modifié,
      // et on n'intervient pas si le tag AdSense n'est pas présent sur la page.
      if (document.querySelector('script[src*="adsbygoogle"]')) {
        setTimeout(function () {
          Array.prototype.forEach.call(document.querySelectorAll('.xc-ad[data-xc-ad-ready="1"]'), function (unit) {
            var ins = unit.querySelector('ins.adsbygoogle');
            if (ins && !ins.querySelector('iframe')) unit.classList.add('is-unfilled');
          });
        }, 9000);
      }
    }

    /* --- 8. Retour en haut --- */
    var toTop = document.querySelector('.xc-to-top');
    if (toTop) {
      var onScrollTop = function () {
        toTop.classList.toggle('is-visible', window.scrollY > 700);
      };
      window.addEventListener('scroll', onScrollTop, { passive: true });
      onScrollTop();
      toTop.addEventListener('click', function (e) {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
      });
    }
  });
})();
