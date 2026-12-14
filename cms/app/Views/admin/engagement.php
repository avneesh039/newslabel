<?= view('admin/layout_header') ?>

<div class="grid-2">
  <div class="card">
    <h2>जनमत पोल बदलें (Poll of the Day)</h2>
    <form action="/admin/engagement/poll/save" method="post">
      <?= csrf_field() ?>
      <div class="form-group">
        <label>पोल का सवाल</label>
        <input class="form-control" type="text" name="question" value="<?= esc($poll['question'] ?? '') ?>" required />
      </div>
      <div class="form-group">
        <label>विकल्प (हर पंक्ति में एक विकल्प)</label>
        <textarea class="form-control" name="options_text" rows="4" required><?php
          if (! empty($poll['options'])) {
              echo esc(implode("\n", array_column($poll['options'], 'label')));
          }
        ?></textarea>
      </div>
      <button type="submit" class="btn btn-primary">नया पोल सक्रिय करें</button>
    </form>
  </div>

  <?php $isEditLive = ! empty($editingLive); ?>
  <div class="card" id="live-form-card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;border-bottom:1px solid #f3f4f6;padding-bottom:8px;">
      <h2 style="margin:0;border:none;padding:0;display:flex;align-items:center;gap:8px;"><?= $isEditLive ? svg_icon('edit', 16) . ' लाइव अपडेट संपादित करें' : svg_icon('plus', 16) . ' लाइव अपडेट जोड़ें' ?></h2>
      <?php if ($isEditLive): ?><a href="/admin/engagement" class="btn btn-outline btn-sm"><?= svg_icon('close', 13) ?> रद्द करें</a><?php endif; ?>
    </div>
    <form action="<?= $isEditLive ? '/admin/engagement/live/update/' . (int) $editingLive['id'] : '/admin/engagement/live/store' ?>" method="post">
      <?= csrf_field() ?>
      <div class="grid-2">
        <div class="form-group">
          <label>समय (Time Label)</label>
          <input class="form-control" type="text" name="time_label" value="<?= esc($editingLive['time_label'] ?? date('H:i') . ' IST') ?>" />
        </div>
        <div class="form-group">
          <label>क्रम (Sort Order)</label>
          <input class="form-control" type="number" name="sort_order" value="<?= (int) ($editingLive['sort_order'] ?? 1) ?>" />
        </div>
      </div>
      <div class="form-group">
        <label>अपडेट विवरण</label>
        <textarea class="form-control" name="content" rows="2" required><?= esc($editingLive['content'] ?? '') ?></textarea>
      </div>
      <div style="margin-bottom:10px;">
        <label><input type="checkbox" name="is_active" value="1" <?= ! $isEditLive || ! empty($editingLive['is_active']) ? 'checked' : '' ?> /> सक्रिय (Active)</label>
      </div>
      <button type="submit" class="btn btn-primary"><?= $isEditLive ? svg_icon('save', 14) . ' अपडेट सेव करें' : svg_icon('plus', 14) . ' लाइव अपडेट जोड़ें' ?></button>
    </form>
  </div>
</div>

<div class="card">
  <h2>लाइव अपडेट्स सूची</h2>
  <table>
    <thead><tr><th>समय</th><th>विवरण</th><th>स्थिति</th><th>कार्रवाई</th></tr></thead>
    <tbody>
      <?php foreach ($liveUpdates as $lu): ?>
        <tr>
          <td><strong><?= esc($lu['time_label']) ?></strong></td>
          <td><?= esc($lu['content']) ?></td>
          <td><span class="badge <?= (int) $lu['is_active'] === 1 ? 'badge-green' : 'badge-gray' ?>"><?= (int) $lu['is_active'] === 1 ? 'Active' : 'Hidden' ?></span></td>
          <td style="white-space:nowrap;">
            <a href="/admin/engagement?edit_live=<?= (int) $lu['id'] ?>#live-form-card" class="btn btn-secondary btn-sm"><?= svg_icon('edit', 13) ?> Edit</a>
            <form action="/admin/engagement/live/delete/<?= (int) $lu['id'] ?>" method="post" style="display:inline;" onsubmit="return confirm('हटाएं?')">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-primary btn-sm"><?= svg_icon('trash', 13) ?> हटाएं</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<div class="card" id="subscriber-form-card">
  <h2>न्यूज़लेटर सब्सक्राइबर्स (<?= count($subscribers) ?>)</h2>
  <?php $isEditSub = ! empty($editingSub); ?>
  <form action="<?= $isEditSub ? '/admin/engagement/subscriber/update/' . (int) $editingSub['id'] : '/admin/engagement/subscriber/store' ?>" method="post" style="display:flex;gap:10px;align-items:center;margin-bottom:14px;flex-wrap:wrap;">
    <?= csrf_field() ?>
    <input class="form-control" type="email" name="email" value="<?= esc($editingSub['email'] ?? '') ?>" placeholder="नया सब्सक्राइबर ईमेल दर्ज करें" style="max-width:320px;" required />
    <button type="submit" class="btn btn-primary btn-sm"><?= $isEditSub ? svg_icon('save', 13) . ' ईमेल अपडेट करें' : svg_icon('plus', 13) . ' सब्सक्राइबर जोड़ें' ?></button>
    <?php if ($isEditSub): ?><a href="/admin/engagement#subscriber-form-card" class="btn btn-outline btn-sm"><?= svg_icon('close', 13) ?> रद्द करें</a><?php endif; ?>
  </form>
  <table>
    <thead><tr><th>ईमेल</th><th>तारीख</th><th>कार्रवाई</th></tr></thead>
    <tbody>
      <?php foreach ($subscribers as $sub): ?>
        <tr>
          <td><?= esc($sub['email']) ?></td>
          <td><?= esc($sub['created_at']) ?></td>
          <td style="white-space:nowrap;">
            <a href="/admin/engagement?edit_sub=<?= (int) $sub['id'] ?>#subscriber-form-card" class="btn btn-secondary btn-sm"><?= svg_icon('edit', 13) ?> Edit</a>
            <form action="/admin/engagement/subscriber/delete/<?= (int) $sub['id'] ?>" method="post" style="display:inline;" onsubmit="return confirm('सब्सक्राइबर हटाएं?')">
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
