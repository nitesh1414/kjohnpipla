/* K John Public School — front-end behaviour (no dependencies) */
(function () {
  'use strict';

  var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var $ = function (sel, ctx) { return (ctx || document).querySelector(sel); };
  var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); };

  /* ---------- Sticky header ---------- */
  var header = $('#siteHeader');
  if (header) {
    var onScroll = function () {
      header.classList.toggle('is-stuck', window.scrollY > 8);
      var top = $('[data-back-to-top]');
      if (top) top.classList.toggle('is-visible', window.scrollY > 600);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* ---------- Mobile drawer ---------- */
  var body = document.body;
  var drawer = $('#mobileDrawer');
  var openers = $$('[data-nav-open]');
  var closers = $$('[data-nav-close]');
  var lastFocus = null;

  function openDrawer() {
    if (!drawer) return;
    lastFocus = document.activeElement;
    body.classList.add('nav-open', 'is-locked');
    drawer.setAttribute('aria-hidden', 'false');
    openers.forEach(function (b) { b.setAttribute('aria-expanded', 'true'); });
    closers.forEach(function (c) { c.hidden = false; });
    var closeBtn = $('.drawer__close', drawer);
    if (closeBtn) closeBtn.focus();
  }

  function closeDrawer() {
    if (!drawer) return;
    body.classList.remove('nav-open', 'is-locked');
    drawer.setAttribute('aria-hidden', 'true');
    openers.forEach(function (b) { b.setAttribute('aria-expanded', 'false'); });
    $$('.drawer-backdrop').forEach(function (b) { b.hidden = true; });
    if (lastFocus && typeof lastFocus.focus === 'function') lastFocus.focus();
  }

  openers.forEach(function (btn) {
    btn.addEventListener('click', function (event) {
      event.preventDefault();
      if (body.classList.contains('nav-open')) closeDrawer(); else openDrawer();
    });
  });
  closers.forEach(function (btn) { btn.addEventListener('click', closeDrawer); });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && body.classList.contains('nav-open')) closeDrawer();
    if (event.key === 'Tab' && body.classList.contains('nav-open') && drawer) {
      var focusable = $$('a[href], button:not([disabled]), input, select, textarea', drawer).filter(function (el) {
        return el.offsetParent !== null;
      });
      if (!focusable.length) return;
      var first = focusable[0];
      var last = focusable[focusable.length - 1];
      if (event.shiftKey && document.activeElement === first) {
        event.preventDefault();
        last.focus();
      } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();
        first.focus();
      }
    }
  });

  // Drawer submenus
  $$('.drawer-toggle').forEach(function (toggle) {
    toggle.addEventListener('click', function (event) {
      event.preventDefault();
      var panel = document.getElementById(toggle.getAttribute('data-sub'));
      var isOpen = panel && panel.classList.contains('is-open');
      $$('.drawer__sub.is-open').forEach(function (p) { p.classList.remove('is-open'); });
      $$('.drawer-toggle[aria-expanded="true"]').forEach(function (t) { t.setAttribute('aria-expanded', 'false'); });
      if (panel && !isOpen) {
        panel.classList.add('is-open');
        toggle.setAttribute('aria-expanded', 'true');
      }
    });
  });

  /* ---------- Hero slider ---------- */
  var hero = $('[data-hero-slider]');
  if (hero) {
    var slides = $$('.hero__slide', hero);
    var dots = $$('.hero__dot', hero);
    var index = Math.max(0, slides.findIndex(function (s) { return s.classList.contains('is-active'); }));
    var timer = null;

    var show = function (next) {
      if (!slides.length) return;
      index = (next + slides.length) % slides.length;
      slides.forEach(function (slide, i) { slide.classList.toggle('is-active', i === index); });
      dots.forEach(function (dot, i) {
        dot.classList.toggle('is-active', i === index);
        dot.setAttribute('aria-selected', i === index ? 'true' : 'false');
      });
      var current = $('[data-hero-current]', hero);
      if (current) current.textContent = String(index + 1);
    };

    var start = function () {
      if (reducedMotion || slides.length < 2) return;
      stop();
      timer = window.setInterval(function () { show(index + 1); }, 6500);
    };
    var stop = function () { if (timer) { window.clearInterval(timer); timer = null; } };

    dots.forEach(function (dot, i) {
      dot.addEventListener('click', function () { show(i); start(); });
    });
    var prev = $('.hero__arrow--prev', hero);
    var next = $('.hero__arrow--next', hero);
    if (prev) prev.addEventListener('click', function () { show(index - 1); start(); });
    if (next) next.addEventListener('click', function () { show(index + 1); start(); });

    hero.addEventListener('mouseenter', stop);
    hero.addEventListener('mouseleave', start);
    hero.addEventListener('focusin', stop);
    document.addEventListener('visibilitychange', function () {
      if (document.hidden) stop(); else start();
    });
    show(index);
    start();
  }

  /* ---------- Scroll progress ---------- */
  var progress = document.createElement('div');
  progress.className = 'scroll-progress';
  progress.setAttribute('aria-hidden', 'true');
  document.body.appendChild(progress);
  var pageHeight = function () {
    return Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
  };
  var paintProgress = function () {
    var ratio = Math.min(1, Math.max(0, window.scrollY / pageHeight()));
    progress.style.transform = 'scaleX(' + ratio + ')';
  };
  paintProgress();
  window.addEventListener('scroll', paintProgress, { passive: true });
  window.addEventListener('resize', paintProgress, { passive: true });

  /* ---------- Reveal on scroll ---------- */
  var revealEls = $$('[data-reveal]');
  if (revealEls.length) {
    if (reducedMotion || !('IntersectionObserver' in window)) {
      revealEls.forEach(function (el) { el.classList.add('is-visible'); });
    } else {
      var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
      revealEls.forEach(function (el) {
        // Stagger siblings that reveal together so grids cascade instead of
        // popping in all at once.
        var parent = el.parentElement;
        if (parent) {
          var group = Array.prototype.filter.call(parent.children, function (child) {
            return child.hasAttribute && child.hasAttribute('data-reveal');
          });
          var index = group.indexOf(el);
          if (index > 0) {
            el.style.setProperty('--reveal-delay', Math.min(index, 6) * 70 + 'ms');
          }
        }
        observer.observe(el);
      });
    }
  }

  /* ---------- Counters ---------- */
  var counters = $$('[data-count]');
  if (counters.length) {
    var runCounter = function (el) {
      var target = parseFloat(el.getAttribute('data-count')) || 0;
      var suffix = el.getAttribute('data-suffix') || '';
      if (reducedMotion) { el.textContent = target.toLocaleString('en-IN') + suffix; return; }
      var duration = 1500;
      var startedAt = null;
      var step = function (ts) {
        if (!startedAt) startedAt = ts;
        var progress = Math.min(1, (ts - startedAt) / duration);
        var eased = 1 - Math.pow(1 - progress, 3);
        el.textContent = Math.round(target * eased).toLocaleString('en-IN') + suffix;
        if (progress < 1) window.requestAnimationFrame(step);
      };
      window.requestAnimationFrame(step);
    };
    if ('IntersectionObserver' in window) {
      var counterObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            runCounter(entry.target);
            counterObserver.unobserve(entry.target);
          }
        });
      }, { threshold: 0.4 });
      counters.forEach(function (el) { counterObserver.observe(el); });
    } else {
      counters.forEach(runCounter);
    }
  }

  /* ---------- Accordions ---------- */
  $$('[data-accordion]').forEach(function (button) {
    button.addEventListener('click', function () {
      var panel = document.getElementById(button.getAttribute('aria-controls'));
      var expanded = button.getAttribute('aria-expanded') === 'true';
      button.setAttribute('aria-expanded', expanded ? 'false' : 'true');
      if (panel) panel.style.display = expanded ? 'none' : 'block';
    });
  });

  /* ---------- Lightbox ---------- */
  var lightbox = $('#lightbox');
  if (lightbox) {
    var lbImage = $('img', lightbox);
    var lbCaption = $('.lightbox__caption', lightbox);
    var group = [];
    var current = 0;

    var renderLightbox = function () {
      var item = group[current];
      if (!item) return;
      lbImage.src = item.href;
      lbImage.alt = item.alt || '';
      lbCaption.textContent = item.caption || '';
      lightbox.classList.add('is-open');
      lightbox.setAttribute('aria-hidden', 'false');
      body.classList.add('is-locked');
    };

    var closeLightbox = function () {
      lightbox.classList.remove('is-open');
      lightbox.setAttribute('aria-hidden', 'true');
      body.classList.remove('is-locked');
    };

    var collect = function (trigger) {
      var selector = trigger.getAttribute('data-lightbox');
      var nodes = selector ? $$(selector) : [trigger];
      group = nodes.map(function (node) {
        return {
          href: node.getAttribute('href') || node.getAttribute('data-src'),
          alt: node.getAttribute('data-alt') || (node.querySelector('img') ? node.querySelector('img').alt : ''),
          caption: node.getAttribute('data-caption') || '',
        };
      });
      current = Math.max(0, nodes.indexOf(trigger));
    };

    document.addEventListener('click', function (event) {
      var trigger = event.target.closest('a[data-lightbox], [data-lightbox-open]');
      if (!trigger) return;
      event.preventDefault();
      collect(trigger);
      renderLightbox();
    });

    $$('[data-lightbox-close]', lightbox).forEach(function (btn) { btn.addEventListener('click', closeLightbox); });
    $('[data-lightbox-prev]', lightbox).addEventListener('click', function () {
      current = (current - 1 + group.length) % group.length;
      renderLightbox();
    });
    $('[data-lightbox-next]', lightbox).addEventListener('click', function () {
      current = (current + 1) % group.length;
      renderLightbox();
    });
    lightbox.addEventListener('click', function (event) {
      if (event.target === lightbox) closeLightbox();
    });
    document.addEventListener('keydown', function (event) {
      if (!lightbox.classList.contains('is-open')) return;
      if (event.key === 'Escape') closeLightbox();
      if (event.key === 'ArrowRight') { current = (current + 1) % group.length; renderLightbox(); }
      if (event.key === 'ArrowLeft') { current = (current - 1 + group.length) % group.length; renderLightbox(); }
    });
  }

  /* ---------- Back to top ---------- */
  $$('[data-back-to-top]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: reducedMotion ? 'auto' : 'smooth' });
    });
  });

  /* ---------- PWA install ---------- */
  var deferredPrompt = null;
  var installButtons = $$('[data-pwa-install]');
  var banner = $('#installBanner');
  var isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;

  var showInstallUi = function (show) {
    installButtons.forEach(function (btn) { btn.hidden = !show; });
    if (banner && !show) banner.classList.remove('is-visible');
    if (banner && show && !sessionStorage.getItem('kjps-install-dismissed')) {
      window.setTimeout(function () { banner.classList.add('is-visible'); }, 4000);
    }
  };

  window.addEventListener('beforeinstallprompt', function (event) {
    event.preventDefault();
    deferredPrompt = event;
    if (!isStandalone) showInstallUi(true);
  });

  installButtons.forEach(function (btn) {
    btn.addEventListener('click', async function () {
      if (!deferredPrompt) return;
      deferredPrompt.prompt();
      try {
        await deferredPrompt.userChoice;
      } catch (error) { /* ignored */ }
      deferredPrompt = null;
      showInstallUi(false);
    });
  });

  $$('[data-install-dismiss]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      if (banner) banner.classList.remove('is-visible');
      sessionStorage.setItem('kjps-install-dismissed', '1');
    });
  });

  window.addEventListener('appinstalled', function () {
    showInstallUi(false);
    if (banner) banner.classList.remove('is-visible');
  });

  /* ---------- Form niceties ---------- */
  $$('form[data-validate]').forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (!form.checkValidity()) {
        event.preventDefault();
        var firstInvalid = form.querySelector(':invalid');
        if (firstInvalid) {
          firstInvalid.focus();
          firstInvalid.scrollIntoView({ behavior: reducedMotion ? 'auto' : 'smooth', block: 'center' });
        }
      }
    });
  });

  /* ---------- Table search ---------- */
  $$('[data-table-filter]').forEach(function (input) {
    var table = document.getElementById(input.getAttribute('data-table-filter'));
    if (!table) return;
    var rows = $$('tbody tr', table);
    var empty = document.querySelector('[data-filter-empty]');
    var apply = function () {
      var needle = input.value.trim().toLowerCase();
      var visible = 0;
      rows.forEach(function (row) {
        var haystack = (row.getAttribute('data-search') || row.textContent).toLowerCase();
        var match = needle === '' || haystack.indexOf(needle) !== -1;
        row.hidden = !match;
        if (match) visible++;
      });
      if (empty) empty.hidden = visible !== 0;
    };
    input.addEventListener('input', apply);
  });

  // Keep the enquiry date field in the future by default.
  $$('input[type="date"][data-min-today]').forEach(function (input) {
    if (!input.value) input.min = new Date().toISOString().split('T')[0];
  });
})();
