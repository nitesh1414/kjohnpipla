/* KJPS CMS — shell interactions */
(function () {
  'use strict';
  var body = document.body;

  function openNav() {
    body.classList.add('cms-nav-open', 'is-locked');
    document.querySelectorAll('[data-cms-open]').forEach(function (b) { b.setAttribute('aria-expanded', 'true'); });
    document.querySelectorAll('.cms-overlay').forEach(function (o) { o.hidden = false; });
  }

  function closeNav() {
    body.classList.remove('cms-nav-open', 'is-locked');
    document.querySelectorAll('[data-cms-open]').forEach(function (b) { b.setAttribute('aria-expanded', 'false'); });
    document.querySelectorAll('.cms-overlay').forEach(function (o) { o.hidden = true; });
  }

  document.addEventListener('click', function (event) {
    if (event.target.closest('[data-cms-open]')) { event.preventDefault(); openNav(); return; }
    if (event.target.closest('[data-cms-close]')) { event.preventDefault(); closeNav(); return; }

    var toggle = event.target.closest('[data-menu-toggle]');
    var panel = document.querySelector('.cms-usermenu__panel');
    if (toggle && panel) {
      panel.hidden = !panel.hidden;
      event.stopPropagation();
      return;
    }
    if (panel && !panel.hidden && !event.target.closest('.cms-usermenu__panel')) {
      panel.hidden = true;
    }
  });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
      closeNav();
      var panel = document.querySelector('.cms-usermenu__panel');
      if (panel) panel.hidden = true;
    }
  });

  document.addEventListener('submit', function (event) {
    var form = event.target;
    var message = form.getAttribute('data-confirm');
    if (message && !window.confirm(message)) {
      event.preventDefault();
    }
  });

  document.addEventListener('change', function (event) {
    var input = event.target;
    if (!input.matches('[data-upload-input]')) return;
    var file = input.files && input.files[0];
    if (!file || !file.type.startsWith('image/')) return;
    var wrap = input.closest('.cms-upload');
    if (!wrap) return;
    var preview = wrap.querySelector('.cms-upload__preview');
    if (!preview) {
      preview = document.createElement('img');
      preview.className = 'cms-upload__preview';
      wrap.insertBefore(preview, wrap.firstChild);
    }
    preview.src = URL.createObjectURL(file);
  });

  window.cmsToast = function (message) {
    var toast = document.createElement('div');
    toast.textContent = message;
    toast.style.cssText = 'position:fixed;bottom:1.25rem;left:50%;transform:translateX(-50%);background:#241a54;color:#fff;padding:.65rem 1rem;border-radius:10px;font:600 13px/1.4 "Plus Jakarta Sans",sans-serif;z-index:999;box-shadow:0 10px 30px rgba(0,0,0,.2)';
    document.body.appendChild(toast);
    setTimeout(function () { toast.remove(); }, 2600);
  };

  document.addEventListener('click', function (event) {
    var toggle = event.target.closest('[data-toggle-password]');
    if (!toggle) return;
    var input = document.querySelector(toggle.getAttribute('data-toggle-password'));
    if (!input) return;
    var show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    toggle.setAttribute('aria-pressed', show ? 'true' : 'false');
  });

  // Keep the current section visible inside the (scrollbar-less) sidebar.
  var activeLink = document.querySelector('.cms-nav__link.is-active');
  if (activeLink) {
    var navRail = activeLink.closest('.cms-nav');
    if (navRail) {
      var linkBox = activeLink.getBoundingClientRect();
      var railBox = navRail.getBoundingClientRect();
      if (linkBox.top < railBox.top || linkBox.bottom > railBox.bottom) {
        navRail.scrollTop += linkBox.top - railBox.top - railBox.height / 2 + navRail.clientHeight / 2;
      }
    }
  }

  document.querySelectorAll('.cms-flash').forEach(function (flash) {
    setTimeout(function () {
      flash.style.transition = 'opacity .4s ease';
      flash.style.opacity = '0';
      setTimeout(function () { flash.remove(); }, 450);
    }, 6000);
  });
})();
