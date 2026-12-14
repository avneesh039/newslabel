<?= view('admin/layout_header') ?>

<?php $isEdit = ! empty($editingUser); ?>
<div class="card" id="user-form-card">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;border-bottom:1px solid #f3f4f6;padding-bottom:8px;">
    <h2 style="margin:0;border:none;padding:0;display:flex;align-items:center;gap:8px;">
      <?= $isEdit ? svg_icon('edit', 16) . ' एडमिन यूज़र संपादित करें (Edit #' . (int) $editingUser['id'] . ')' : svg_icon('plus', 16) . ' नया एडमिन यूज़र जोड़ें' ?>
    </h2>
    <?php if ($isEdit): ?>
      <a href="/admin/users" class="btn btn-outline btn-sm"><?= svg_icon('close', 13) ?> रद्द करें</a>
    <?php endif; ?>
  </div>
  <form action="<?= $isEdit ? '/admin/users/update/' . (int) $editingUser['id'] : '/admin/users/store' ?>" method="post" class="grid-4">
    <?= csrf_field() ?>
    <div class="form-group">
      <label>नाम (Name)</label>
      <input class="form-control" type="text" name="name" value="<?= esc($editingUser['name'] ?? '') ?>" required />
    </div>
    <div class="form-group">
      <label>ईमेल (Email)</label>
      <input class="form-control" type="email" name="email" value="<?= esc($editingUser['email'] ?? '') ?>" required />
    </div>
    <div class="form-group">
      <label>भूमिका (Role)</label>
      <select class="form-control" name="role">
        <option value="superadmin" <?= ($editingUser['role'] ?? '') === 'superadmin' ? 'selected' : '' ?>>Super Admin</option>
        <option value="editor" <?= ($editingUser['role'] ?? 'editor') === 'editor' ? 'selected' : '' ?>>Editor</option>
      </select>
    </div>
    <div class="form-group">
      <label><?= $isEdit ? 'नया पासवर्ड (खाली छोड़ें यदि बदलना न हो)' : 'पासवर्ड (Password)' ?></label>
      <div style="display:flex;gap:8px;">
        <input class="form-control" type="password" name="password" <?= $isEdit ? '' : 'required' ?> />
        <button type="submit" class="btn btn-primary"><?= $isEdit ? svg_icon('save', 14) . ' अपडेट' : svg_icon('plus', 14) . ' जोड़ें' ?></button>
      </div>
    </div>
  </form>
</div>

<div class="card">
  <h2>सभी एडमिन यूज़र्स (<?= count($users) ?>)</h2>
  <table>
    <thead>
      <tr><th>नाम</th><th>ईमेल</th><th>भूमिका</th><th>बनाया गया</th><th>कार्रवाई</th></tr>
    </thead>
    <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><strong><?= esc($u['name']) ?></strong></td>
          <td><?= esc($u['email']) ?></td>
          <td><span class="badge <?= $u['role'] === 'superadmin' ? 'badge-red' : 'badge-gray' ?>"><?= esc($u['role']) ?></span></td>
          <td><?= esc($u['created_at']) ?></td>
          <td style="white-space:nowrap;">
            <a href="/admin/users?edit=<?= (int) $u['id'] ?>#user-form-card" class="btn btn-secondary btn-sm"><?= svg_icon('edit', 13) ?> Edit</a>
            <?php if ((int) session()->get('admin_id') !== (int) $u['id']): ?>
              <form action="/admin/users/delete/<?= (int) $u['id'] ?>" method="post" style="display:inline;" onsubmit="return confirm('यूज़र हटाएं?')">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-primary btn-sm"><?= svg_icon('trash', 13) ?> हटाएं</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?= view('admin/layout_footer') ?>
