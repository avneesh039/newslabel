<?= view('admin/layout_header') ?>

<?php $isEdit = ! empty($editingCategory); ?>
<div class="card" id="category-form-card">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;border-bottom:1px solid #f3f4f6;padding-bottom:8px;">
    <h2 style="margin:0;border:none;padding:0;display:flex;align-items:center;gap:8px;">
      <?= $isEdit ? svg_icon('edit', 16) . ' श्रेणी संपादित करें (Edit #' . (int) $editingCategory['id'] . ')' : svg_icon('plus', 16) . ' नई श्रेणी जोड़ें' ?>
    </h2>
    <?php if ($isEdit): ?>
      <a href="/admin/categories" class="btn btn-outline btn-sm"><?= svg_icon('close', 13) ?> रद्द करें</a>
    <?php endif; ?>
  </div>
  <form action="<?= $isEdit ? '/admin/categories/update/' . (int) $editingCategory['id'] : '/admin/categories/store' ?>" method="post" class="grid-4">
    <?= csrf_field() ?>
    <div class="form-group">
      <label>श्रेणी का नाम</label>
      <input class="form-control" type="text" name="name" value="<?= esc($editingCategory['name'] ?? '') ?>" placeholder="उदा. राजनीति" required />
    </div>
    <div class="form-group">
      <label>Slug (English)</label>
      <input class="form-control" type="text" name="slug" value="<?= esc($editingCategory['slug'] ?? '') ?>" placeholder="politics" required />
    </div>
    <div class="form-group">
      <label>बैज रंग &amp; क्रम</label>
      <div style="display:flex;gap:8px;">
        <input class="form-control" type="color" name="badge_color" value="<?= esc($editingCategory['badge_color'] ?? '#F00000') ?>" style="height:40px;width:60px;" />
        <input class="form-control" type="number" name="sort_order" value="<?= (int) ($editingCategory['sort_order'] ?? 1) ?>" placeholder="Order" />
      </div>
    </div>
    <div class="form-group" style="justify-content:flex-end;">
      <label><input type="checkbox" name="is_active" value="1" <?= ! $isEdit || ! empty($editingCategory['is_active']) ? 'checked' : '' ?> /> सक्रिय (Active)</label>
      <button type="submit" class="btn btn-primary"><?= $isEdit ? svg_icon('save', 14) . ' अपडेट करें' : svg_icon('plus', 14) . ' श्रेणी जोड़ें' ?></button>
    </div>
  </form>
</div>

<div class="card">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;border-bottom:1px solid #f3f4f6;padding-bottom:8px;flex-wrap:wrap;gap:10px;">
    <h2 style="margin:0;border:none;padding:0;">सभी श्रेणियाँ (Sequence &amp; Shuffle)</h2>
    <form action="/admin/categories/shuffle" method="post" style="display:inline;">
      <?= csrf_field() ?>
      <button type="submit" class="btn btn-secondary btn-sm"><?= svg_icon('reset', 14) ?> श्रेणियाँ शफ़ल करें (Shuffle)</button>
    </form>
  </div>
  <table>
    <thead>
      <tr><th>क्रम</th><th>पोजीशन</th><th>नाम</th><th>Slug</th><th>रंग</th><th>स्थिति</th><th>कार्रवाई</th></tr>
    </thead>
    <tbody>
      <?php foreach ($categories as $cat): ?>
        <tr>
          <td><strong>#<?= (int) $cat['sort_order'] ?></strong></td>
          <td style="white-space:nowrap;">
            <form action="/admin/categories/move/<?= (int) $cat['id'] ?>/up" method="post" style="display:inline;">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-outline btn-sm">↑</button>
            </form>
            <form action="/admin/categories/move/<?= (int) $cat['id'] ?>/down" method="post" style="display:inline;">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-outline btn-sm">↓</button>
            </form>
          </td>
          <td><strong><?= esc($cat['name']) ?></strong></td>
          <td><code><?= esc($cat['slug']) ?></code></td>
          <td><span class="badge" style="background:<?= esc($cat['badge_color']) ?>;color:#fff;"><?= esc($cat['badge_color']) ?></span></td>
          <td><span class="badge <?= (int) $cat['is_active'] === 1 ? 'badge-green' : 'badge-gray' ?>"><?= (int) $cat['is_active'] === 1 ? 'Active' : 'Hidden' ?></span></td>
          <td style="white-space:nowrap;">
            <a href="/admin/categories?edit=<?= (int) $cat['id'] ?>#category-form-card" class="btn btn-secondary btn-sm"><?= svg_icon('edit', 13) ?> Edit</a>
            <form action="/admin/categories/delete/<?= (int) $cat['id'] ?>" method="post" style="display:inline;" onsubmit="return confirm('श्रेणी हटाएं?')">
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
