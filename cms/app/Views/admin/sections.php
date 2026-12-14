<?= view('admin/layout_header') ?>

<?php $isEdit = ! empty($editingSection); ?>
<div class="card" id="section-form-card">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;border-bottom:1px solid #f3f4f6;padding-bottom:8px;">
    <h2 style="margin:0;border:none;padding:0;display:flex;align-items:center;gap:8px;">
      <?= $isEdit ? svg_icon('edit', 16) . ' सेक्शन संपादित करें (Edit #' . (int) $editingSection['id'] . ')' : svg_icon('plus', 16) . ' नया होमपेज सेक्शन जोड़ें' ?>
    </h2>
    <?php if ($isEdit): ?>
      <a href="/admin/sections" class="btn btn-outline btn-sm"><?= svg_icon('close', 13) ?> रद्द करें</a>
    <?php endif; ?>
  </div>
  <form action="<?= $isEdit ? '/admin/sections/update/' . (int) $editingSection['id'] : '/admin/sections/store' ?>" method="post">
    <?= csrf_field() ?>
    <div class="grid-3">
      <div class="form-group">
        <label>सेक्शन शीर्षक (Section Title)</label>
        <input class="form-control" type="text" name="title" value="<?= esc($editingSection['title'] ?? '') ?>" placeholder="उदा. राजनीति विशेष" required />
      </div>
      <div class="form-group">
        <label>सेक्शन प्रकार (Section Type)</label>
        <select class="form-control" name="section_type">
          <option value="category_block" <?= ($editingSection['section_type'] ?? 'category_block') === 'category_block' ? 'selected' : '' ?>>Category News Block (श्रेणी अनुसार)</option>
          <option value="hero" <?= ($editingSection['section_type'] ?? '') === 'hero' ? 'selected' : '' ?>>Hero &amp; Latest Stories</option>
          <option value="video" <?= ($editingSection['section_type'] ?? '') === 'video' ? 'selected' : '' ?>>Video News Carousel</option>
          <option value="featured" <?= ($editingSection['section_type'] ?? '') === 'featured' ? 'selected' : '' ?>>Featured Categories + Games &amp; Poll</option>
          <option value="newsletter" <?= ($editingSection['section_type'] ?? '') === 'newsletter' ? 'selected' : '' ?>>Newsletter Banner</option>
        </select>
      </div>
      <div class="form-group">
        <label>श्रेणी चुनें (Category - for Category Block)</label>
        <select class="form-control" name="category_id">
          <option value="">-- सभी / लागू नहीं --</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= (int) $cat['id'] ?>" <?= ($editingSection['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
              <?= esc($cat['name']) ?> (<?= esc($cat['slug']) ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>लेआउट स्टाइल (Layout)</label>
        <select class="form-control" name="layout_style">
          <option value="grid-3" <?= ($editingSection['layout_style'] ?? 'grid-3') === 'grid-3' ? 'selected' : '' ?>>3 Column Grid</option>
          <option value="grid-2" <?= ($editingSection['layout_style'] ?? '') === 'grid-2' ? 'selected' : '' ?>>2 Column Grid</option>
          <option value="highlight" <?= ($editingSection['layout_style'] ?? '') === 'highlight' ? 'selected' : '' ?>>Highlight Banner</option>
        </select>
      </div>
      <div class="form-group">
        <label>अधिकतम ख़बरें (Max Items)</label>
        <input class="form-control" type="number" name="max_items" value="<?= (int) ($editingSection['max_items'] ?? 3) ?>" min="1" max="12" />
      </div>
      <div class="form-group">
        <label>अनुक्रम (Sequence Position)</label>
        <input class="form-control" type="number" name="sort_order" value="<?= (int) ($editingSection['sort_order'] ?? (count($sections) + 1)) ?>" min="1" />
      </div>
    </div>
    <div style="display:flex;gap:16px;align-items:center;margin-top:4px;">
      <label><input type="checkbox" name="is_active" value="1" <?= ! $isEdit || ! empty($editingSection['is_active']) ? 'checked' : '' ?> /> सक्रिय (Active)</label>
      <button type="submit" class="btn btn-primary"><?= $isEdit ? svg_icon('save', 14) . ' अपडेट करें' : svg_icon('plus', 14) . ' सेक्शन जोड़ें' ?></button>
    </div>
  </form>
</div>

<div class="card">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;border-bottom:1px solid #f3f4f6;padding-bottom:8px;flex-wrap:wrap;gap:10px;">
    <h2 style="margin:0;border:none;padding:0;">होमपेज सेक्शंस अनुक्रम (<?= count($sections) ?>)</h2>
    <form action="/admin/sections/shuffle" method="post" style="display:inline;">
      <?= csrf_field() ?>
      <button type="submit" class="btn btn-secondary btn-sm"><?= svg_icon('reset', 14) ?> सेक्शंस पोजीशन शफ़ल करें (Shuffle)</button>
    </form>
  </div>
  <table>
    <thead>
      <tr>
        <th>क्रम</th>
        <th>पोजीशन बदलें</th>
        <th>शीर्षक</th>
        <th>प्रकार</th>
        <th>श्रेणी</th>
        <th>स्थिति</th>
        <th>कार्रवाई</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($sections as $s): ?>
        <tr>
          <td><strong>#<?= (int) $s['sort_order'] ?></strong></td>
          <td style="white-space:nowrap;">
            <form action="/admin/sections/move/<?= (int) $s['id'] ?>/up" method="post" style="display:inline;">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-outline btn-sm" title="ऊपर ले जाएं">↑ Up</button>
            </form>
            <form action="/admin/sections/move/<?= (int) $s['id'] ?>/down" method="post" style="display:inline;">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-outline btn-sm" title="नीचे ले जाएं">↓ Down</button>
            </form>
          </td>
          <td><strong><?= esc($s['title']) ?></strong></td>
          <td><code><?= esc($s['section_type']) ?></code> (<?= esc($s['layout_style']) ?>)</td>
          <td><?= esc($s['category_name'] ?? 'सभी') ?></td>
          <td>
            <form action="/admin/sections/toggle/<?= (int) $s['id'] ?>" method="post" style="display:inline;">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-sm <?= (int) $s['is_active'] === 1 ? 'btn-outline' : 'btn-primary' ?>">
                <?= (int) $s['is_active'] === 1 ? 'Active' : 'Hidden' ?>
              </button>
            </form>
          </td>
          <td style="white-space:nowrap;">
            <a href="/admin/sections?edit=<?= (int) $s['id'] ?>#section-form-card" class="btn btn-secondary btn-sm"><?= svg_icon('edit', 13) ?> Edit</a>
            <form action="/admin/sections/delete/<?= (int) $s['id'] ?>" method="post" style="display:inline;" onsubmit="return confirm('सेक्शन हटाएं?')">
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
