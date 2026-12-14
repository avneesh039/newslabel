<?= view('admin/layout_header') ?>

<?php $isEdit = ! empty($editingPage); ?>
<div class="card" id="page-form-card">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;border-bottom:1px solid #f3f4f6;padding-bottom:8px;">
    <h2 style="margin:0;border:none;padding:0;display:flex;align-items:center;gap:8px;">
      <?= $isEdit ? svg_icon('edit', 16) . ' पेज संपादित करें (Edit #' . (int) $editingPage['id'] . ')' : svg_icon('plus', 16) . ' नया पेज जोड़ें' ?>
    </h2>
    <?php if ($isEdit): ?>
      <a href="/admin/pages" class="btn btn-outline btn-sm"><?= svg_icon('close', 13) ?> रद्द करें</a>
    <?php endif; ?>
  </div>
  <form action="<?= $isEdit ? '/admin/pages/update/' . (int) $editingPage['id'] : '/admin/pages/store' ?>" method="post">
    <?= csrf_field() ?>
    <div class="grid-3">
      <div class="form-group">
        <label>पेज शीर्षक (Title)</label>
        <input class="form-control" type="text" name="title" value="<?= esc($editingPage['title'] ?? '') ?>" required />
      </div>
      <div class="form-group">
        <label>URL Slug (e.g. about, contact)</label>
        <input class="form-control" type="text" name="slug" value="<?= esc($editingPage['slug'] ?? '') ?>" required />
      </div>
      <div class="form-group">
        <label>उप-शीर्षक (Subtitle)</label>
        <input class="form-control" type="text" name="subtitle" value="<?= esc($editingPage['subtitle'] ?? '') ?>" />
      </div>
    </div>
    <div class="form-group">
      <label>पेज सामग्री (Page Content — Rich Text Editor)</label>
      <link rel="stylesheet" href="/assets/vendor/quill/quill.snow.css" />
      <div id="page-body-editor" style="height:220px;background:#fff;font-family:'Noto Sans Devanagari',sans-serif;font-size:14px;"></div>
      <textarea name="body" id="page-body-hidden" style="display:none;"><?= esc($editingPage['body'] ?? '') ?></textarea>
    </div>
    <div style="display:flex;gap:16px;align-items:center;margin-top:8px;">
      <label><input type="checkbox" name="is_active" value="1" <?= ! $isEdit || ! empty($editingPage['is_active']) ? 'checked' : '' ?> /> सक्रिय (Active)</label>
      <button type="submit" class="btn btn-primary"><?= $isEdit ? svg_icon('save', 14) . ' पेज अपडेट करें' : svg_icon('plus', 14) . ' पेज बनाएं' ?></button>
    </div>
  </form>
  <script src="/assets/vendor/quill/quill.js"></script>
  <script>
    (function () {
      const hidden = document.getElementById('page-body-hidden');
      const el = document.getElementById('page-body-editor');
      const form = el ? el.closest('form') : null;
      if (!el || !hidden || typeof Quill === 'undefined') return;
      const quill = new Quill(el, {
        theme: 'snow',
        modules: { toolbar: [[{ header: [2, 3, false] }], ['bold', 'italic', 'underline'], [{ list: 'ordered' }, { list: 'bullet' }], ['link', 'clean']] }
      });
      if (hidden.value.trim()) quill.root.innerHTML = hidden.value.trim();
      if (form) {
        form.addEventListener('submit', function () {
          hidden.value = quill.root.innerHTML.trim();
        });
      }
    })();
  </script>
</div>

<div class="card">
  <h2>सभी CMS पेज (<?= count($pages) ?>)</h2>
  <table>
    <thead>
      <tr><th>शीर्षक</th><th>URL</th><th>स्थिति</th><th>कार्रवाई</th></tr>
    </thead>
    <tbody>
      <?php foreach ($pages as $p): ?>
        <tr>
          <td><strong><?= esc($p['title']) ?></strong></td>
          <td><a href="/page/<?= esc($p['slug']) ?>" target="_blank"><code>/page/<?= esc($p['slug']) ?></code></a></td>
          <td><span class="badge <?= (int) $p['is_active'] === 1 ? 'badge-green' : 'badge-gray' ?>"><?= (int) $p['is_active'] === 1 ? 'Active' : 'Hidden' ?></span></td>
          <td style="white-space:nowrap;">
            <a href="/admin/pages?edit=<?= (int) $p['id'] ?>#page-form-card" class="btn btn-secondary btn-sm"><?= svg_icon('edit', 13) ?> Edit</a>
            <form action="/admin/pages/delete/<?= (int) $p['id'] ?>" method="post" style="display:inline;" onsubmit="return confirm('पेज हटाएं?')">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-primary btn-sm"><?= svg_icon('trash', 13) ?> हटाएं</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?= view('admin/layout_footer') ?>
