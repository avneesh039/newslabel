<?= view('admin/layout_header') ?>

<!-- 1. Fetch Videos from YouTube Channel -->
<div class="card">
  <h2 style="display:flex;align-items:center;gap:8px;"><?= svg_icon('video', 16) ?> YouTube चैनल से वीडियो फ़ेच करें (Fetch from YouTube Channel)</h2>
  <form action="/admin/videos/fetch-youtube" method="post" class="grid-3">
    <?= csrf_field() ?>
    <div class="form-group">
      <label for="channel_input">YouTube Channel ID, @handle या URL</label>
      <input id="channel_input" class="form-control" type="text" name="channel_input" placeholder="उदा. @ABPNews या UCmphdqZNmqL72WJ2uyiNw5w" value="@ABPNews" required />
    </div>
    <div class="form-group">
      <label for="yt_limit">कितने वीडियो इम्पोर्ट करें</label>
      <select id="yt_limit" class="form-control" name="limit">
        <option value="4">4 नवीनतम वीडियो</option>
        <option value="6" selected>6 नवीनतम वीडियो</option>
        <option value="10">10 नवीनतम वीडियो</option>
      </select>
    </div>
    <div class="form-group" style="justify-content:flex-end;">
      <button type="submit" class="btn btn-primary"><?= svg_icon('reset', 14) ?> चैनल से वीडियो फ़ेच करें</button>
    </div>
  </form>
</div>

<!-- 2. Manual Video Upload / URL / Edit -->
<?php $isEdit = ! empty($editingVideo); ?>
<div class="card" id="video-form-card">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;border-bottom:1px solid #f3f4f6;padding-bottom:8px;">
    <h2 style="margin:0;border:none;padding:0;display:flex;align-items:center;gap:8px;">
      <?= $isEdit ? svg_icon('edit', 16) . ' वीडियो संपादित करें (Edit #' . (int) $editingVideo['id'] . ')' : svg_icon('plus', 16) . ' मैनुअल वीडियो अपलोड / URL जोड़ें' ?>
    </h2>
    <?php if ($isEdit): ?>
      <a href="/admin/videos" class="btn btn-outline btn-sm"><?= svg_icon('close', 13) ?> रद्द करें</a>
    <?php endif; ?>
  </div>
  <form action="<?= $isEdit ? '/admin/videos/update/' . (int) $editingVideo['id'] : '/admin/videos/store' ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="grid-3">
      <div class="form-group">
        <label>वीडियो शीर्षक (Title)</label>
        <input class="form-control" type="text" name="title" value="<?= esc($editingVideo['title'] ?? '') ?>" required />
      </div>
      <div class="form-group">
        <label>अवधि (Duration)</label>
        <input class="form-control" type="text" name="duration" value="<?= esc($editingVideo['duration'] ?? '03:45') ?>" />
      </div>
      <div class="form-group">
        <label>क्रम (Sort Order)</label>
        <input class="form-control" type="number" name="sort_order" value="<?= (int) ($editingVideo['sort_order'] ?? 1) ?>" />
      </div>
      <div class="form-group">
        <label>वीडियो फ़ाइल अपलोड करें (.mp4 / .webm / .ogg)</label>
        <input class="form-control" type="file" name="video_file" accept="video/mp4,video/webm,video/ogg,video/quicktime" />
      </div>
      <div class="form-group">
        <label>या वीडियो / YouTube URL दर्ज करें</label>
        <input class="form-control" type="text" name="video_url" value="<?= esc($editingVideo['video_url'] ?? '') ?>" placeholder="https://www.youtube.com/watch?v=..." />
      </div>
      <div class="form-group">
        <label>थंबनेल इमेज अपलोड करें (Optional)</label>
        <input class="form-control" type="file" name="thumbnail_file" accept="image/*" />
      </div>
    </div>
    <div style="display:flex;gap:16px;align-items:center;margin-top:4px;">
      <label><input type="checkbox" name="is_active" value="1" <?= ! $isEdit || ! empty($editingVideo['is_active']) ? 'checked' : '' ?> /> सक्रिय (Active)</label>
      <button type="submit" class="btn btn-primary"><?= $isEdit ? svg_icon('save', 14) . ' अपडेट करें' : svg_icon('plus', 14) . ' वीडियो सेव करें' ?></button>
    </div>
  </form>
</div>

<!-- 3. Videos List -->
<div class="card">
  <h2>वीडियो न्यूज़ सूची (<?= count($videos) ?>)</h2>
  <table>
    <thead>
      <tr><th>थंबनेल</th><th>शीर्षक</th><th>स्रोत</th><th>अवधि</th><th>स्थिति</th><th>कार्रवाई</th></tr>
    </thead>
    <tbody>
      <?php foreach ($videos as $v): ?>
        <tr>
          <td>
            <?php if (! empty($v['thumbnail_url'])): ?>
              <img src="<?= esc($v['thumbnail_url']) ?>" alt="" style="width:72px;height:42px;object-fit:cover;border-radius:4px;" />
            <?php else: ?>
              <div style="width:72px;height:42px;border-radius:4px;background:<?= esc($v['poster_gradient']) ?>;"></div>
            <?php endif; ?>
          </td>
          <td>
            <strong><?= esc($v['title']) ?></strong>
            <?php if (! empty($v['video_url'])): ?>
              <div style="font-size:11px;color:#6b7280;max-width:340px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= esc($v['video_url']) ?></div>
            <?php endif; ?>
          </td>
          <td><span class="badge <?= ($v['source_type'] ?? 'manual') === 'youtube' ? 'badge-red' : 'badge-gray' ?>"><?= esc(strtoupper($v['source_type'] ?? 'manual')) ?></span></td>
          <td><?= esc($v['duration']) ?></td>
          <td><span class="badge <?= (int) $v['is_active'] === 1 ? 'badge-green' : 'badge-gray' ?>"><?= (int) $v['is_active'] === 1 ? 'Active' : 'Hidden' ?></span></td>
          <td style="white-space:nowrap;">
            <a href="/admin/videos?edit=<?= (int) $v['id'] ?>#video-form-card" class="btn btn-secondary btn-sm"><?= svg_icon('edit', 13) ?> Edit</a>
            <form action="/admin/videos/delete/<?= (int) $v['id'] ?>" method="post" style="display:inline;" onsubmit="return confirm('हटाएं?')">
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
