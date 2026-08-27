/* ===== Post editor: toolbar, live preview, image upload ===== */
(function () {
  'use strict';
  var ta = document.getElementById('content');
  if (!ta) return;

  var form = document.getElementById('editorForm');
  var csrf = form ? (form.querySelector('input[name="csrf"]') || {}).value : '';

  /* Insert text around the current selection. */
  function surround(before, after, placeholder) {
    var s = ta.selectionStart, e = ta.selectionEnd;
    var sel = ta.value.slice(s, e) || placeholder || '';
    var out = before + sel + after;
    ta.setRangeText(out, s, e, 'end');
    ta.focus();
    // Reselect the inner text so users can keep typing.
    var innerStart = s + before.length;
    ta.selectionStart = innerStart;
    ta.selectionEnd = innerStart + sel.length;
    syncPreview();
  }

  function insertBlock(text) {
    var s = ta.selectionStart;
    ta.setRangeText('\n' + text + '\n', s, ta.selectionEnd, 'end');
    ta.focus();
    syncPreview();
  }

  var commands = {
    h2:     function () { surround('<h2>', '</h2>', 'Section heading'); },
    bold:   function () { surround('<strong>', '</strong>', 'bold text'); },
    italic: function () { surround('<em>', '</em>', 'italic text'); },
    code:   function () { surround('<code>', '</code>', 'code'); },
    quote:  function () { insertBlock('<blockquote>A memorable quote.</blockquote>'); },
    ul:     function () { insertBlock('<ul>\n  <li>First item</li>\n  <li>Second item</li>\n</ul>'); },
    ol:     function () { insertBlock('<ol>\n  <li>First item</li>\n  <li>Second item</li>\n</ol>'); },
    hr:     function () { insertBlock('<hr>'); },
    link:   function () {
      var url = prompt('Link URL:', 'https://');
      if (url) surround('<a href="' + url + '">', '</a>', 'link text');
    }
  };

  document.querySelectorAll('#toolbar [data-cmd]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var fn = commands[btn.getAttribute('data-cmd')];
      if (fn) fn();
    });
  });

  /* Wrap content links/images that are root-relative so they resolve in the
     admin preview (which lives under /admin/). */
  function fixPreviewPaths(html) {
    return html.replace(/(src|href)="(assets\/)/g, '$1="../$2');
  }

  var preview = document.getElementById('preview');
  function syncPreview() {
    if (preview && !preview.hidden) preview.innerHTML = fixPreviewPaths(ta.value);
  }
  ta.addEventListener('input', syncPreview);

  var toggle = document.getElementById('previewToggle');
  if (toggle) {
    toggle.addEventListener('click', function () {
      var show = ta.hidden === false;
      ta.hidden = show;
      preview.hidden = !show;
      toggle.classList.toggle('is-on', show);
      toggle.setAttribute('aria-pressed', String(show));
      toggle.textContent = show ? 'Write' : 'Preview';
      if (show) syncPreview();
    });
  }

  /* Cover image live preview. */
  var coverInput = document.getElementById('coverInput');
  var coverPrev  = document.getElementById('coverPreview');
  if (coverInput && coverPrev) {
    coverInput.addEventListener('change', function () {
      var f = coverInput.files && coverInput.files[0];
      if (!f) return;
      var url = URL.createObjectURL(f);
      coverPrev.innerHTML = '<img src="' + url + '" alt="Cover preview">';
    });
  }

  /* Insert an image into the content via AJAX upload. */
  var imgBtn = document.getElementById('insertImage');
  if (imgBtn) {
    var picker = document.createElement('input');
    picker.type = 'file';
    picker.accept = 'image/*';
    picker.hidden = true;
    document.body.appendChild(picker);

    imgBtn.addEventListener('click', function () { picker.click(); });
    picker.addEventListener('change', function () {
      var f = picker.files && picker.files[0];
      if (!f) return;
      imgBtn.disabled = true;
      var old = imgBtn.textContent;
      imgBtn.textContent = 'Uploading…';

      var fd = new FormData();
      fd.append('image', f);
      fd.append('csrf', csrf);

      fetch('upload.php', { method: 'POST', body: fd })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (res && res.ok) {
            insertBlock('<img src="' + res.url + '" alt="">');
          } else {
            alert((res && res.error) || 'Upload failed.');
          }
        })
        .catch(function () { alert('Upload failed. Check your connection.'); })
        .finally(function () {
          imgBtn.disabled = false;
          imgBtn.textContent = old;
          picker.value = '';
        });
    });
  }
})();
