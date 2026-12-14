<?= view('admin/layout_header') ?>

<div class="grid-4" style="margin-bottom:20px;">
  <div class="card">
    <div style="font-size:12px;color:#6b7280;">कुल समाचार</div>
    <div style="font-size:28px;font-weight:700;color:#F00000;"><?= (int) $stats['articles'] ?></div>
  </div>
  <div class="card">
    <div style="font-size:12px;color:#6b7280;">श्रेणियाँ</div>
    <div style="font-size:28px;font-weight:700;color:#111827;"><?= (int) $stats['categories'] ?></div>
  </div>
  <div class="card">
    <div style="font-size:12px;color:#6b7280;">वीडियो न्यूज़</div>
    <div style="font-size:28px;font-weight:700;color:#111827;"><?= (int) $stats['videos'] ?></div>
  </div>
  <div class="card">
    <div style="font-size:12px;color:#6b7280;">हेडर / फ़ुटर मेन्यू</div>
    <div style="font-size:28px;font-weight:700;color:#111827;"><?= (int) $stats['menus'] ?></div>
  </div>
</div>

<div class="card">
  <h2>त्वरित नियंत्रण (Quick Master Actions)</h2>
  <div style="display:flex;flex-wrap:wrap;gap:12px;">
    <a href="/admin/master" class="btn btn-primary"><?= svg_icon('palette', 15) ?> लोगो व थीम रंग बदलें</a>
    <a href="/admin/menus" class="btn btn-secondary"><?= svg_icon('navigation', 15) ?> हेडर व फ़ुटर मेन्यू संपादित करें</a>
    <a href="/admin/articles" class="btn btn-outline"><?= svg_icon('newspaper', 15) ?> नया समाचार जोड़ें</a>
    <a href="/admin/engagement" class="btn btn-outline"><?= svg_icon('poll', 15) ?> पोल व लाइव अपडेट्स</a>
  </div>
</div>

<div class="card">
  <h2>हाल के समाचार</h2>
  <table>
    <thead>
      <tr>
        <th>शीर्षक</th>
        <th>श्रेणी</th>
        <th>लीड / ब्रेकिंग</th>
        <th>स्थिति</th>
        <th>कार्रवाई</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach (array_slice($recentArticles, 0, 6) as $a): ?>
        <tr>
          <td><?= esc($a['title']) ?></td>
          <td><?= esc($a['category_name'] ?? '-') ?></td>
          <td>
            <?php if ((int) $a['is_lead'] === 1): ?><span class="badge badge-red">LEAD</span><?php endif; ?>
            <?php if ((int) $a['is_breaking'] === 1): ?><span class="badge badge-gray">BREAKING</span><?php endif; ?>
          </td>
          <td>
            <span class="badge <?= (int) $a['is_published'] === 1 ? 'badge-green' : 'badge-gray' ?>">
              <?= (int) $a['is_published'] === 1 ? 'Published' : 'Draft' ?>
            </span>
          </td>
          <td>
            <a href="/admin/articles?edit=<?= (int) $a['id'] ?>#article-form-card" class="btn btn-secondary btn-sm"><?= svg_icon('edit', 13) ?> Edit</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?= view('admin/layout_footer') ?>
