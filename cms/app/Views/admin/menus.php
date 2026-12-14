<?= view('admin/layout_header') ?>

<div class="card">
  <h2>नया हेडर / फ़ुटर मेन्यू आइटम जोड़ें</h2>
  <form action="/admin/menus/store" method="post" class="grid-3">
    <?= csrf_field() ?>
    <div class="form-group">
      <label>मेन्यू नाम (Label)</label>
      <input class="form-control" type="text" name="label" placeholder="उदा. राजनीति" required />
    </div>
    <div class="form-group">
      <label>स्थान (Location)</label>
      <select class="form-control" name="location">
        <option value="primary">Header Primary Menu</option>
        <option value="more">Header More (अन्य) Dropdown</option>
        <option value="footer">Footer Menu</option>
      </select>
    </div>
    <div class="form-group">
      <label>श्रेणी फ़िल्टर (Category Slug - Optional)</label>
      <select class="form-control" name="category_slug">
        <option value="">-- कस्टम URL उपयोग करें --</option>
        <option value="all">सभी खबरें (all)</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= esc($cat['slug']) ?>"><?= esc($cat['name']) ?> (<?= esc($cat['slug']) ?>)</option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group">
      <label>URL (यदि श्रेणी नहीं चुनी)</label>
      <input class="form-control" type="text" name="url" placeholder="#category-news या /page" />
    </div>
    <div class="form-group">
      <label>क्रम (Sort Order)</label>
      <input class="form-control" type="number" name="sort_order" value="1" />
    </div>
    <div class="form-group" style="justify-content:flex-end;">
      <label><input type="checkbox" name="is_active" value="1" checked /> सक्रिय (Active)</label>
      <button type="submit" class="btn btn-primary">+ मेन्यू जोड़ें</button>
    </div>
  </form>
</div>

<div class="card">
  <h2>मौजूदा हेडर और फ़ुटर मेन्यू</h2>
  <table>
    <thead>
      <tr>
        <th>स्थान</th>
        <th>लेबल</th>
        <th>श्रेणी / URL</th>
        <th>क्रम</th>
        <th>स्थिति</th>
        <th>कार्रवाई</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($menus as $m): ?>
        <tr>
          <form action="/admin/menus/update/<?= (int) $m['id'] ?>" method="post">
            <?= csrf_field() ?>
            <td>
              <select class="form-control" name="location" style="min-width:130px;">
                <option value="primary" <?= $m['location'] === 'primary' ? 'selected' : '' ?>>Primary</option>
                <option value="more" <?= $m['location'] === 'more' ? 'selected' : '' ?>>More</option>
                <option value="footer" <?= $m['location'] === 'footer' ? 'selected' : '' ?>>Footer</option>
              </select>
            </td>
            <td><input class="form-control" type="text" name="label" value="<?= esc($m['label']) ?>" /></td>
            <td>
              <input class="form-control" type="text" name="category_slug" value="<?= esc($m['category_slug'] ?? '') ?>" placeholder="category slug" style="margin-bottom:4px;" />
              <input class="form-control" type="text" name="url" value="<?= esc($m['url'] ?? '') ?>" placeholder="url" />
            </td>
            <td><input class="form-control" type="number" name="sort_order" value="<?= (int) $m['sort_order'] ?>" style="width:70px;" /></td>
            <td><label><input type="checkbox" name="is_active" value="1" <?= (int) $m['is_active'] === 1 ? 'checked' : '' ?> /> Active</label></td>
            <td style="white-space:nowrap;">
              <button type="submit" class="btn btn-secondary btn-sm">सेव</button>
              <button type="submit" formaction="/admin/menus/delete/<?= (int) $m['id'] ?>" class="btn btn-primary btn-sm" onclick="return confirm('हटाएं?')">हटाएं</button>
            </td>
          </form>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?= view('admin/layout_footer') ?>
