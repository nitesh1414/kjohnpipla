/* Lightweight rich-text editor: turns <textarea data-richtext> into a
   contenteditable surface with a small formatting toolbar. */
(function () {
  'use strict';

  var buttons = [
    { cmd: 'formatBlock', value: 'p', label: 'Paragraph', title: 'Paragraph' },
    { cmd: 'formatBlock', value: 'h3', label: 'H', title: 'Heading' },
    { cmd: 'bold', label: 'B', title: 'Bold (Ctrl+B)', style: 'font-weight:800' },
    { cmd: 'italic', label: 'I', title: 'Italic (Ctrl+I)', style: 'font-style:italic' },
    { cmd: 'insertUnorderedList', label: '• List', title: 'Bullet list' },
    { cmd: 'insertOrderedList', label: '1. List', title: 'Numbered list' },
    { cmd: 'formatBlock', value: 'blockquote', label: '❝', title: 'Quote' },
    { cmd: 'createLink', label: 'Link', title: 'Insert link' },
    { cmd: 'removeFormat', label: 'Clear', title: 'Clear formatting' }
  ];

  function build(textarea) {
    var wrapper = document.createElement('div');
    wrapper.className = 'rte';

    var toolbar = document.createElement('div');
    toolbar.className = 'rte__toolbar';
    toolbar.setAttribute('role', 'toolbar');
    toolbar.setAttribute('aria-label', 'Text formatting');

    var editor = document.createElement('div');
    editor.className = 'rte__editor';
    editor.contentEditable = 'true';
    editor.setAttribute('role', 'textbox');
    editor.setAttribute('aria-multiline', 'true');
    editor.setAttribute('data-placeholder', 'Start writing…');
    if (textarea.getAttribute('data-editor-height')) {
      editor.style.minHeight = textarea.getAttribute('data-editor-height') + 'px';
    }
    editor.innerHTML = textarea.value;

    buttons.forEach(function (spec) {
      var button = document.createElement('button');
      button.type = 'button';
      button.className = 'rte__btn';
      button.title = spec.title;
      button.setAttribute('aria-label', spec.title);
      button.innerHTML = spec.label;
      if (spec.style) button.setAttribute('style', spec.style);
      button.addEventListener('mousedown', function (event) {
        event.preventDefault();
      });
      button.addEventListener('click', function () {
        editor.focus();
        if (spec.cmd === 'createLink') {
          var url = window.prompt('Link address (https://…)');
          if (!url) return;
          document.execCommand('createLink', false, url);
        } else {
          document.execCommand(spec.cmd, false, spec.value || null);
        }
        sync();
        updateState();
      });
      toolbar.appendChild(button);
    });

    function sync() {
      textarea.value = editor.innerHTML.trim();
    }

    function updateState() {
      toolbar.querySelectorAll('.rte__btn').forEach(function (button) {
        var active = false;
        try { active = document.queryCommandState(button.getAttribute('aria-label').split(' ')[0]); } catch (e) {}
        button.classList.toggle('is-active', active);
      });
    }

    editor.addEventListener('input', sync);
    editor.addEventListener('blur', sync);
    editor.addEventListener('keyup', updateState);
    editor.addEventListener('mouseup', updateState);
    editor.addEventListener('paste', function (event) {
      // Keep pasted content readable: strip Word/Google Docs styling.
      var text = (event.clipboardData || window.clipboardData).getData('text/html');
      if (!text) return;
      event.preventDefault();
      var clean = text
        .replace(/<!--[\s\S]*?-->/g, '')
        .replace(/<(style|script|meta|link)[\s\S]*?<\/\1>/gi, '')
        .replace(/ class="[^"]*"/gi, '')
        .replace(/ style="[^"]*"/gi, '');
      document.execCommand('insertHTML', false, clean);
      sync();
    });

    textarea.parentNode.insertBefore(wrapper, textarea);
    wrapper.appendChild(toolbar);
    wrapper.appendChild(editor);
    wrapper.appendChild(textarea);
    textarea.setAttribute('tabindex', '-1');

    var form = textarea.closest('form');
    if (form) {
      form.addEventListener('submit', function () {
        sync();
      });
    }
  }

  function init() {
    document.querySelectorAll('textarea[data-richtext]').forEach(build);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
