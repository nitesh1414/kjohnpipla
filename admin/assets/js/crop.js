/* Slider image cropper.
 *
 * Any image field carrying data-crop-ratio="16:9" gets a "Crop" action. The
 * dialog pans/zooms the photograph behind a fixed frame, exports a JPEG at the
 * exact output size (default 1920 × 1080) and swaps it into the file input, so
 * the server receives a normal upload. Choosing "Use whole photo" leaves the
 * original untouched — the website shows the complete picture either way.
 */
(function () {
  'use strict';

  var modal = null;

  function el(tag, attrs, html) {
    var node = document.createElement(tag);
    if (attrs) {
      Object.keys(attrs).forEach(function (key) { node.setAttribute(key, attrs[key]); });
    }
    if (html !== undefined) node.innerHTML = html;
    return node;
  }

  function parseRatio(value) {
    var parts = String(value || '16:9').split(':');
    var w = parseFloat(parts[0]) || 16;
    var h = parseFloat(parts[1]) || 9;
    return w / h;
  }

  function closeModal() {
    if (!modal) return;
    modal.remove();
    modal = null;
    document.body.classList.remove('is-locked');
  }

  function openCrop(input, options) {
    options = options || {};
    var upload = input.closest('.cms-upload');
    var ratio = parseRatio(input.getAttribute('data-crop-ratio'));
    var output = (input.getAttribute('data-crop-output') || '1920x1080').split('x');
    var outputW = parseInt(output[0], 10) || 1920;
    var outputH = parseInt(output[1], 10) || Math.round(outputW / ratio);

    var sourceFile = input.files && input.files[0];
    var srcUrl = sourceFile ? URL.createObjectURL(sourceFile) : (options.existing || '');
    if (!srcUrl) {
      /* No photo yet: open the picker, the change handler then shows the crop. */
      input.click();
      return;
    }

    closeModal();

    modal = el('div', { class: 'crop-modal', role: 'dialog', 'aria-modal': 'true', 'aria-label': 'Crop photograph' });
    modal.innerHTML =
      '<div class="crop-modal__panel">' +
        '<header class="crop-modal__head">' +
          '<div><h3>Crop photograph</h3><p>Drag to reposition, pinch or scroll to zoom.</p></div>' +
          '<button class="cms-icon-btn" type="button" data-crop-close aria-label="Close">' + closeIcon() + '</button>' +
        '</header>' +
        '<div class="crop-stage" data-stage>' +
          '<canvas data-canvas></canvas>' +
          '<div class="crop-frame" aria-hidden="true"><span></span><span></span><span></span><span></span></div>' +
        '</div>' +
        '<div class="crop-controls">' +
          '<label class="crop-zoom">Zoom' +
            '<input type="range" min="100" max="320" value="100" step="1" data-zoom aria-label="Zoom">' +
          '</label>' +
          '<button class="cms-btn cms-btn--sm cms-btn--ghost" type="button" data-crop-reset>Reset</button>' +
          '<span class="crop-output">Output: ' + outputW + ' × ' + outputH + ' px</span>' +
        '</div>' +
        '<footer class="crop-modal__foot">' +
          '<p class="cms-hint">“Use whole photo” keeps the original — the website shows the complete image with a blurred backdrop.</p>' +
          '<div class="crop-modal__actions">' +
            '<button class="cms-btn cms-btn--ghost" type="button" data-crop-skip>Use whole photo</button>' +
            '<button class="cms-btn" type="button" data-crop-apply>Use this crop</button>' +
          '</div>' +
        '</footer>' +
      '</div>';
    document.body.appendChild(modal);
    document.body.classList.add('is-locked');

    var stage = modal.querySelector('[data-stage]');
    var canvas = modal.querySelector('[data-canvas]');
    var zoomSlider = modal.querySelector('[data-zoom]');
    var ctx = canvas.getContext('2d');
    var image = new Image();
    var state = { zoom: 1, panX: 0, panY: 0, dragging: false, startX: 0, startY: 0, originX: 0, originY: 0, ready: false };

    function sizeStage() {
      var maxW = Math.min(700, window.innerWidth - 48, modal.clientWidth - 48);
      var width = Math.max(260, maxW);
      var height = Math.round(width / ratio);
      var maxH = window.innerHeight * 0.56;
      if (height > maxH) {
        height = Math.round(maxH);
        width = Math.round(height * ratio);
      }
      stage.style.width = width + 'px';
      stage.style.height = height + 'px';
      var dpr = Math.min(window.devicePixelRatio || 1, 2);
      canvas.width = Math.round(width * dpr);
      canvas.height = Math.round(height * dpr);
      canvas.style.width = width + 'px';
      canvas.style.height = height + 'px';
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      state.stageW = width;
      state.stageH = height;
    }

    function coverScale() {
      return Math.max(state.stageW / image.naturalWidth, state.stageH / image.naturalHeight);
    }

    function clampPan() {
      var scale = coverScale() * state.zoom;
      var overflowX = Math.max(0, (image.naturalWidth * scale - state.stageW) / 2);
      var overflowY = Math.max(0, (image.naturalHeight * scale - state.stageH) / 2);
      state.panX = Math.max(-overflowX, Math.min(overflowX, state.panX));
      state.panY = Math.max(-overflowY, Math.min(overflowY, state.panY));
    }

    function draw() {
      if (!state.ready) return;
      var scale = coverScale() * state.zoom;
      var drawW = image.naturalWidth * scale;
      var drawH = image.naturalHeight * scale;
      var x = (state.stageW - drawW) / 2 + state.panX;
      var y = (state.stageH - drawH) / 2 + state.panY;
      ctx.clearRect(0, 0, state.stageW, state.stageH);
      ctx.imageSmoothingQuality = 'high';
      ctx.drawImage(image, x, y, drawW, drawH);
      state.draw = { x: x, y: y, w: drawW, h: drawH };
    }

    function center() {
      state.zoom = 1;
      state.panX = 0;
      state.panY = 0;
      zoomSlider.value = 100;
      draw();
    }

    image.onload = function () {
      state.ready = true;
      sizeStage();
      center();
    };
    image.onerror = function () {
      window.cmsToast && window.cmsToast('That image could not be loaded.');
      closeModal();
    };
    image.src = srcUrl;

    /* Drag to reposition */
    stage.addEventListener('pointerdown', function (event) {
      if (!state.ready) return;
      state.dragging = true;
      state.startX = event.clientX;
      state.startY = event.clientY;
      state.originX = state.panX;
      state.originY = state.panY;
      stage.setPointerCapture(event.pointerId);
      stage.style.cursor = 'grabbing';
    });
    stage.addEventListener('pointermove', function (event) {
      if (!state.dragging) return;
      state.panX = state.originX + (event.clientX - state.startX);
      state.panY = state.originY + (event.clientY - state.startY);
      clampPan();
      draw();
    });
    var endDrag = function (event) {
      if (!state.dragging) return;
      state.dragging = false;
      stage.style.cursor = 'grab';
      if (event && event.pointerId !== undefined && stage.hasPointerCapture(event.pointerId)) {
        stage.releasePointerCapture(event.pointerId);
      }
    };
    stage.addEventListener('pointerup', endDrag);
    stage.addEventListener('pointercancel', endDrag);

    /* Wheel / pinch zoom */
    stage.addEventListener('wheel', function (event) {
      event.preventDefault();
      var next = state.zoom + (event.deltaY < 0 ? 0.08 : -0.08);
      state.zoom = Math.max(1, Math.min(3.2, next));
      zoomSlider.value = Math.round(state.zoom * 100);
      clampPan();
      draw();
    }, { passive: false });

    zoomSlider.addEventListener('input', function () {
      state.zoom = Math.max(1, parseInt(zoomSlider.value, 10) / 100);
      clampPan();
      draw();
    });

    modal.querySelector('[data-crop-reset]').addEventListener('click', center);

    modal.querySelector('[data-crop-apply]').addEventListener('click', function () {
      if (!state.ready) return;
      var out = document.createElement('canvas');
      out.width = outputW;
      out.height = outputH;
      var outCtx = out.getContext('2d');
      var factor = outputW / state.stageW;
      outCtx.fillStyle = '#120d2b';
      outCtx.fillRect(0, 0, outputW, outputH);
      outCtx.imageSmoothingQuality = 'high';
      outCtx.drawImage(
        image,
        state.draw.x * factor,
        state.draw.y * factor,
        state.draw.w * factor,
        state.draw.h * factor
      );

      out.toBlob(function (blob) {
        if (!blob) {
          window.cmsToast && window.cmsToast('The crop could not be created. Try another photo.');
          return;
        }
        var base = (sourceFile ? sourceFile.name : (options.existingName || 'slide')).replace(/\.[^.]+$/, '');
        var file = new File([blob], base.replace(/[^a-z0-9_-]+/gi, '-').toLowerCase() + '-crop-' + outputW + 'x' + outputH + '.jpg', { type: 'image/jpeg' });
        try {
          var transfer = new DataTransfer();
          transfer.items.add(file);
          input.files = transfer.files;
        } catch (error) {
          window.cmsToast && window.cmsToast('This browser cannot attach the crop. Try a newer browser.');
          return;
        }
        var remove = upload && upload.querySelector('input[type="checkbox"][name$="__remove"]');
        if (remove) remove.checked = false;
        var preview = upload && upload.querySelector('[data-preview]');
        if (preview) preview.src = URL.createObjectURL(blob);
        if (upload) {
          upload.classList.add('is-cropped');
          var status = upload.querySelector('[data-crop-status]');
          if (!status) {
            status = el('p', { class: 'cms-crop__status', 'data-crop-status': '' });
            upload.appendChild(status);
          }
          status.innerHTML = 'Cropped photo ready (' + outputW + ' × ' + outputH + '). Save the slide to upload it.';
        }
        window.cmsToast && window.cmsToast('Crop ready — save to apply.');
        closeModal();
      }, 'image/jpeg', 0.92);
    });

    /* "Use whole photo" simply closes: the original file stays selected. */
    var skip = function () {
      closeModal();
    };
    modal.querySelector('[data-crop-skip]').addEventListener('click', skip);
    modal.querySelector('[data-crop-close]').addEventListener('click', skip);
    modal.addEventListener('click', function (event) {
      if (event.target === modal) skip();
    });
    document.addEventListener('keydown', onKeydown);

    function onKeydown(event) {
      if (event.key === 'Escape') {
        document.removeEventListener('keydown', onKeydown);
        skip();
      }
    }

    var apply = modal.querySelector('[data-crop-apply]');
    if (apply) apply.focus();

    function cleanup() {
      if (sourceFile && srcUrl) URL.revokeObjectURL(srcUrl);
    }
    var observer = new MutationObserver(function () {
      if (!document.body.contains(modal)) {
        cleanup();
        observer.disconnect();
      }
    });
    observer.observe(document.body, { childList: true });
  }

  function closeIcon() {
    return '<svg class="icon" aria-hidden="true" focusable="false"><use href="#i-close"></use></svg>';
  }

  document.addEventListener('click', function (event) {
    var opener = event.target.closest('[data-crop-open]');
    if (!opener) return;
    event.preventDefault();
    var upload = opener.closest('.cms-upload');
    var input = upload && upload.querySelector('input[data-crop-ratio]');
    if (!input) return;
    openCrop(input, {
      existing: opener.getAttribute('data-crop-existing') || '',
      existingName: (opener.getAttribute('data-crop-existing') || '').split('/').pop()
    });
  });

  /* After picking a file in a croppable field, offer the crop immediately. */
  document.addEventListener('change', function (event) {
    var input = event.target;
    if (!input.matches('input[data-crop-ratio]')) return;
    if (!input.files || !input.files.length) return;
    var upload = input.closest('.cms-upload');
    var status = upload && upload.querySelector('[data-crop-status]');
    if (status) status.remove();
    openCrop(input);
  });
})();
