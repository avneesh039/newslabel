<?= view('admin/layout_header') ?>

<?php $isEdit = ! empty($editingArticle); ?>
<div class="card" id="article-form-card">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;border-bottom:1px solid #f3f4f6;padding-bottom:8px;">
    <h2 style="margin:0;border:none;padding:0;display:flex;align-items:center;gap:8px;">
      <?= $isEdit ? svg_icon('edit', 16) . ' समाचार संपादित करें (Edit Article #' . (int) $editingArticle['id'] . ')' : svg_icon('plus', 16) . ' नया समाचार प्रकाशित करें' ?>
    </h2>
    <?php if ($isEdit): ?>
      <a href="/admin/articles" class="btn btn-outline btn-sm"><?= svg_icon('close', 13) ?> रद्द करें (Cancel)</a>
    <?php endif; ?>
  </div>
  <form action="<?= $isEdit ? '/admin/articles/update/' . (int) $editingArticle['id'] : '/admin/articles/store' ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="grid-2">
      <div class="form-group">
        <label>समाचार शीर्षक (Title)</label>
        <input class="form-control" type="text" name="title" value="<?= esc($editingArticle['title'] ?? '') ?>" required />
      </div>
      <div class="form-group">
        <label>श्रेणी (Category)</label>
        <select class="form-control" name="category_id" required>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= (int) $cat['id'] ?>" <?= ($editingArticle['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
              <?= esc($cat['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>लेखक / डेस्क</label>
        <input class="form-control" type="text" name="author" value="<?= esc($editingArticle['author'] ?? 'ABP न्यूज़ ब्यूरो') ?>" />
      </div>
      <div class="form-group">
        <label>स्थान (Location)</label>
        <input class="form-control" type="text" name="location_name" value="<?= esc($editingArticle['location_name'] ?? 'नई दिल्ली') ?>" />
      </div>
      <div class="form-group">
        <label>फ़ीचर्ड इमेज (Featured Image - Optional)</label>
        <input class="form-control" type="file" name="article_image_file" accept="image/*" />
      </div>
      <div class="form-group">
        <label>मौजूदा इमेज</label>
        <?php if (! empty($editingArticle['image_path'])): ?>
          <div style="display:flex;align-items:center;gap:10px;">
            <img src="<?= esc($editingArticle['image_path']) ?>" alt="Article" style="height:40px;border-radius:4px;" />
            <label style="font-weight:400;"><input type="checkbox" name="remove_article_image" value="1" /> इमेज हटाएं</label>
          </div>
        <?php else: ?>
          <span style="color:#6b7280;font-size:12px;">कोई इमेज नहीं (थीम ग्रेडिएंट सक्रिय)</span>
        <?php endif; ?>
      </div>
    </div>
    <div class="form-group">
      <label>संक्षिप्त सारांश (Summary)</label>
      <textarea class="form-control" name="summary" rows="2"><?= esc($editingArticle['summary'] ?? '') ?></textarea>
    </div>
    <div class="form-group">
      <label>पूरा समाचार (Full Body — Rich Text Editor)</label>
      <link rel="stylesheet" href="/assets/vendor/quill/quill.snow.css" />
      <div id="article-body-editor" style="height:240px;background:#fff;font-family:'Noto Sans Devanagari',sans-serif;font-size:14px;"></div>
      <textarea name="body" id="article-body-hidden" style="display:none;"><?= esc($editingArticle['body'] ?? '') ?></textarea>
    </div>
    <div style="display:flex;gap:18px;align-items:center;flex-wrap:wrap;margin-bottom:12px;">
      <label><input type="checkbox" name="is_lead" value="1" <?= ! empty($editingArticle['is_lead']) ? 'checked' : '' ?> /> मुख्य लीड ख़बर (Lead Story)</label>
      <label><input type="checkbox" name="is_breaking" value="1" <?= ! empty($editingArticle['is_breaking']) ? 'checked' : '' ?> /> ब्रेकिंग टिकर में दिखाएं</label>
      <label><input type="checkbox" name="is_published" value="1" <?= ! $isEdit || ! empty($editingArticle['is_published']) ? 'checked' : '' ?> /> प्रकाशित (Published)</label>
    </div>
    <button type="submit" class="btn btn-primary"><?= $isEdit ? svg_icon('save', 14) . ' बदलाव सेव करें (Update)' : svg_icon('plus', 14) . ' समाचार प्रकाशित करें' ?></button>
  </form>
  <script src="/assets/vendor/quill/quill.js"></script>
  <script>
    (function () {
      const hiddenTextarea = document.getElementById('article-body-hidden');
      const editorEl = document.getElementById('article-body-editor');
      const form = editorEl ? editorEl.closest('form') : null;
      if (!editorEl || !hiddenTextarea || typeof Quill === 'undefined') return;

      const quill = new Quill(editorEl, {
        theme: 'snow',
        placeholder: 'यहाँ पूरा समाचार लिखें या फ़ॉर्मेट करें...',
        modules: {
          toolbar: [
            [{ header: [2, 3, false] }],
            ['bold', 'italic', 'underline', 'strike'],
            [{ list: 'ordered' }, { list: 'bullet' }],
            ['blockquote', 'link'],
            ['clean']
          ]
        }
      });

      const initialVal = hiddenTextarea.value.trim();
      if (initialVal) {
        if (/<[a-z][\s\S]*>/i.test(initialVal)) {
          quill.root.innerHTML = initialVal;
        } else {
          quill.root.innerHTML = initialVal
            .split(/\r?\n+/)
            .filter(Boolean)
            .map((p) => '<p>' + p.replace(/&/g, '&amp;').replace(/</g, '&lt;') + '</p>')
            .join('');
        }
      }

      if (form) {
        form.addEventListener('submit', function (e) {
          const html = quill.root.innerHTML.trim();
          const plain = quill.getText().trim();
          if (!plain) {
            e.preventDefault();
            alert('कृपया समाचार का विवरण लिखें।');
            return;
          }
          hiddenTextarea.value = html;
        });
      }
    })();
  </script>
</div>

<div class="card">
  <h2>सभी समाचार (<?= count($articles) ?>)</h2>
  <table>
    <thead>
      <tr>
        <th>शीर्षक</th>
        <th>श्रेणी</th>
        <th>टॉगल नियंत्रण</th>
        <th>कार्रवाई (Edit / Delete)</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($articles as $a): ?>
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:10px;">
              <?php if (! empty($a['image_path'])): ?>
                <img src="<?= esc($a['image_path']) ?>" alt="" style="width:44px;height:32px;object-fit:cover;border-radius:4px;flex-shrink:0;" />
              <?php endif; ?>
              <div>
                <strong><?= esc($a['title']) ?></strong>
                <div style="font-size:11px;color:#6b7280;display:flex;align-items:center;gap:6px;"><?= esc($a['location_name']) ?> • <?= svg_icon('thumbs-up', 12) ?> <?= (int) $a['likes'] ?></div>
              </div>
            </div>
          </td>
          <td><?= esc($a['category_name'] ?? '-') ?></td>
          <td style="white-space:nowrap;">
            <form action="/admin/articles/toggle/<?= (int) $a['id'] ?>/is_lead" method="post" style="display:inline;">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-sm <?= (int) $a['is_lead'] === 1 ? 'btn-primary' : 'btn-outline' ?>">Lead</button>
            </form>
            <form action="/admin/articles/toggle/<?= (int) $a['id'] ?>/is_breaking" method="post" style="display:inline;">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-sm <?= (int) $a['is_breaking'] === 1 ? 'btn-secondary' : 'btn-outline' ?>">Breaking</button>
            </form>
            <form action="/admin/articles/toggle/<?= (int) $a['id'] ?>/is_published" method="post" style="display:inline;">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-sm <?= (int) $a['is_published'] === 1 ? 'btn-outline' : 'btn-primary' ?>"><?= (int) $a['is_published'] === 1 ? 'Live' : 'Draft' ?></button>
            </form>
          </td>
          <td style="white-space:nowrap;">
            <a href="/admin/articles?edit=<?= (int) $a['id'] ?>#article-form-card" class="btn btn-secondary btn-sm"><?= svg_icon('edit', 13) ?> Edit</a>
            <form action="/admin/articles/delete/<?= (int) $a['id'] ?>" method="post" style="display:inline;" onsubmit="return confirm('समाचार हटाएं?')">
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
