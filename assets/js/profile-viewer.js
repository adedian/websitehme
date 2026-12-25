/*
 * Company Profile viewer shell - PT Hexa Multi Energi (vanilla JS, no dependencies)
 *
 * Hides the embedded presentation's own duplicate header via same-origin style injection (without modifying
 * assets/company-profile/presentation/), mirrors its chapter links into the unified parent command bar, keeps the
 * active chapter synced while scrolling, and wires the "Present" button straight to the deck's #presentBtn.
 */
(function () {
  'use strict';

  var stage = document.querySelector('[data-profile-stage]');
  var frame = document.querySelector('[data-profile-frame]');
  var chaptersBox = document.querySelector('[data-profile-chapters]');
  var presentBtn = document.querySelector('[data-profile-present]');
  if (!stage) return;

  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var wired = false;

  function markReady() {
    stage.classList.add('is-ready');
  }

  // Failsafe so the loading screen can never stay stuck if load takes unusually long
  var failsafe = setTimeout(markReady, 4000);

  if (!frame) {
    // PDF-only mode
    clearTimeout(failsafe);
    markReady();
    return;
  }

  function injectEmbedStyles(doc) {
    if (!doc.head || doc.getElementById('hme-embed-style')) return;
    var style = doc.createElement('style');
    style.id = 'hme-embed-style';
    style.textContent = [
      '.hdr{display:none!important}',
      'html{scroll-padding-top:16px!important}',
      'html.paged{scroll-padding-top:0!important}',
      // The deck sizes each chapter as "screen minus its header" (--hh). The header is hidden here, so give that space back.
      // .01px rather than 0: present.js reads a 0 as "not set" and falls back to 64.
      'html:not(.present){--hh:.01px!important}'
    ].join('');
    doc.head.appendChild(style);
    // Let the deck re-fit its chapters to the new height.
    doc.defaultView.dispatchEvent(new doc.defaultView.Event('resize'));
  }

  function scrollActiveIntoView(btn) {
    if (!chaptersBox || !btn) return;
    if (chaptersBox.scrollWidth <= chaptersBox.clientWidth) return;
    var left = btn.offsetLeft - chaptersBox.clientWidth / 2 + btn.offsetWidth / 2;
    chaptersBox.scrollTo({
      left: Math.max(0, left),
      behavior: reduce ? 'auto' : 'smooth'
    });
  }

  function setupFrame() {
    clearTimeout(failsafe);
    markReady();

    var doc, win;
    try {
      doc = frame.contentDocument;
      win = frame.contentWindow;
      if (!doc || !doc.body || !win) return;
    } catch (err) {
      return;
    }

    if (wired) return;
    wired = true;

    injectEmbedStyles(doc);

    if (presentBtn) {
      presentBtn.addEventListener('click', function () {
        var deckBtn = doc.getElementById('presentBtn');
        if (deckBtn) deckBtn.click();
      });
    }

    if (!chaptersBox) return;
    var nav = doc.getElementById('nav');
    var navLinks = nav ? Array.prototype.slice.call(nav.querySelectorAll('a[href^="#"]')) : [];
    var items = [];

    // Prepend Overview item targeting #top
    var topEl = doc.getElementById('top');
    var overviewLabel = (topEl && topEl.getAttribute('data-title')) || chaptersBox.getAttribute('data-overview') || 'Overview';
    var frag = document.createDocumentFragment();

    function addChapter(href, label) {
      var btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'profile-ch';
      btn.setAttribute('data-href', href);
      btn.textContent = label;
      btn.addEventListener('click', function () {
        var id = href.slice(1);
        var target = doc.getElementById(id);
        if (id === 'top') {
          win.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
        } else if (target) {
          var top = target.getBoundingClientRect().top + (win.scrollY || doc.documentElement.scrollTop || 0);
          win.scrollTo({ top: Math.max(0, top), behavior: reduce ? 'auto' : 'smooth' });
        }
        setActive(href);
      });
      frag.appendChild(btn);
      items.push({ href: href, btn: btn, id: href.slice(1) });
    }

    addChapter('#top', overviewLabel);
    navLinks.forEach(function (a) {
      var href = a.getAttribute('href');
      var text = (a.textContent || '').trim();
      if (href && text && href !== '#top') {
        addChapter(href, text);
      }
    });

    chaptersBox.textContent = '';
    chaptersBox.appendChild(frag);

    var activeHref = '';
    function setActive(href) {
      if (href === activeHref) return;
      activeHref = href;
      items.forEach(function (it) {
        var on = it.href === href;
        it.btn.classList.toggle('is-active', on);
        if (on) {
          it.btn.setAttribute('aria-current', 'true');
          scrollActiveIntoView(it.btn);
        } else {
          it.btn.removeAttribute('aria-current');
        }
      });
    }

    function syncActive() {
      var y = win.scrollY || doc.documentElement.scrollTop || 0;
      if (y < 160) {
        setActive('#top');
        return;
      }
      if (nav) {
        var currentLink = nav.querySelector('a.on[href^="#"]');
        if (currentLink) {
          setActive(currentLink.getAttribute('href'));
          return;
        }
      }
      // Fallback: closest section near the top of the iframe viewport
      var best = '#top', bestDist = Infinity;
      items.forEach(function (it) {
        if (it.id === 'top') return;
        var el = doc.getElementById(it.id);
        if (!el) return;
        var top = el.getBoundingClientRect().top;
        if (top <= 180) {
          var dist = Math.abs(top);
          if (dist < bestDist) {
            bestDist = dist;
            best = it.href;
          }
        }
      });
      setActive(best);
    }

    var ticking = false;
    function onScroll() {
      if (!ticking) {
        ticking = true;
        requestAnimationFrame(function () {
          ticking = false;
          syncActive();
        });
      }
    }

    win.addEventListener('scroll', onScroll, { passive: true });
    if (nav && 'MutationObserver' in window) {
      new MutationObserver(syncActive).observe(nav, {
        subtree: true,
        attributes: true,
        attributeFilter: ['class']
      });
    }

    syncActive();
  }

  frame.addEventListener('load', setupFrame);
  try {
    if (frame.contentDocument && frame.contentDocument.readyState === 'complete' && frame.contentDocument.getElementById('nav')) {
      setupFrame();
    }
  } catch (err) { /* ignore cross-origin edge case */ }
})();
