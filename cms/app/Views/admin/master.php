<?= view('admin/layout_header') ?>

<form action="/admin/master/save" method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>

  <!-- Logo & Branding Master Control -->
  <div class="card">
    <h2>1. लोगो और ब्रांडिंग (Logo &amp; Site Identity)</h2>
    <div class="grid-2">
      <div class="form-group">
        <label for="site_title">वेबसाइट शीर्षक (Site Title)</label>
        <input id="site_title" class="form-control" type="text" name="site_title" value="<?= esc($settings['site_title'] ?? '') ?>" />
      </div>
      <div class="form-group">
        <label for="topbar_date">टॉपबार तारीख (Topbar Date)</label>
        <input id="topbar_date" class="form-control" type="text" name="topbar_date" value="<?= esc($settings['topbar_date'] ?? 'सोमवार, 14 दिसंबर 2026') ?>" />
      </div>
      <div class="form-group" style="grid-column:1 / -1;">
        <label for="meta_description">SEO Meta Description</label>
        <input id="meta_description" class="form-control" type="text" name="meta_description" value="<?= esc($settings['meta_description'] ?? '') ?>" />
      </div>
      <div class="form-group">
        <label for="logo_type">लोगो प्रकार (Logo Mode)</label>
        <select id="logo_type" class="form-control" name="logo_type">
          <option value="text" <?= ($settings['logo_type'] ?? 'text') === 'text' ? 'selected' : '' ?>>टेक्स्ट लोगो (Brand Mark + Text)</option>
          <option value="image" <?= ($settings['logo_type'] ?? '') === 'image' ? 'selected' : '' ?>>कस्टम इमेज लोगो (Uploaded Image)</option>
        </select>
      </div>
      <div class="form-group">
        <label for="logo_mark">टेक्स्ट लोगो बैज (Logo Mark)</label>
        <input id="logo_mark" class="form-control" type="text" name="logo_mark" value="<?= esc($settings['logo_mark'] ?? 'abp') ?>" />
      </div>
      <div class="form-group">
        <label for="logo_sub">लोगो सब-टेक्स्ट (Sub Label)</label>
        <input id="logo_sub" class="form-control" type="text" name="logo_sub" value="<?= esc($settings['logo_sub'] ?? 'न्यूज़') ?>" />
      </div>
      <div class="form-group">
        <label for="logo_height">लोगो ऊँचाई (Logo Height in px)</label>
        <input id="logo_height" class="form-control" type="number" name="logo_height" min="24" max="120" value="<?= esc($settings['logo_height'] ?? '54') ?>" />
      </div>
      <div class="form-group">
        <label for="logo_image_file">इमेज लोगो अपलोड करें (Upload Logo — PNG / JPG / SVG / WEBP)</label>
        <input id="logo_image_file" class="form-control" type="file" name="logo_image_file" accept="image/*" onchange="previewMasterLogo(this)" />
        <small style="color:#6b7280;">इमेज अपलोड करते ही लोगो मोड स्वतः "Image Logo" में बदल जाएगा।</small>
      </div>
      <div class="form-group">
        <label>वर्तमान / प्रीव्यू लोगो</label>
        <div style="display:flex;align-items:center;gap:12px;">
          <img id="master-logo-preview" src="<?= esc(! empty($settings['logo_image']) ? $settings['logo_image'] : '') ?>" alt="Logo Preview" style="height:42px;border:1px solid #e5e7eb;padding:4px;border-radius:4px;<?= empty($settings['logo_image']) ? 'display:none;' : '' ?>" />
          <?php if (! empty($settings['logo_image'])): ?>
            <label style="font-weight:400;"><input type="checkbox" name="remove_logo_image" value="1" /> इमेज हटाएं (टेक्स्ट लोगो पर लौटें)</label>
          <?php else: ?>
            <span id="master-logo-empty" style="color:#6b7280;font-size:13px;">कोई कस्टम इमेज अपलोड नहीं है (टेक्स्ट लोगो सक्रिय)</span>
          <?php endif; ?>
        </div>
      </div>
      <script>
        function previewMasterLogo(input) {
          if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
              const img = document.getElementById('master-logo-preview');
              const empty = document.getElementById('master-logo-empty');
              if (img) { img.src = e.target.result; img.style.display = 'block'; }
              if (empty) { empty.style.display = 'none'; }
              const sel = document.getElementById('logo_type');
              if (sel) sel.value = 'image';
            };
            reader.readAsDataURL(input.files[0]);
          }
        }
        function previewMasterFavicon(input) {
          if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
              const img = document.getElementById('master-favicon-preview');
              const empty = document.getElementById('master-favicon-empty');
              if (img) { img.src = e.target.result; img.style.display = 'block'; }
              if (empty) { empty.style.display = 'none'; }
            };
            reader.readAsDataURL(input.files[0]);
          }
        }
      </script>
      <div class="form-group">
        <label for="favicon_file">फ़ेविकॉन अपलोड करें (Upload Favicon — ICO / PNG / SVG / WEBP)</label>
        <input id="favicon_file" class="form-control" type="file" name="favicon_file" accept=".ico,image/png,image/svg+xml,image/jpeg,image/webp" onchange="previewMasterFavicon(this)" />
      </div>
      <div class="form-group">
        <label>वर्तमान / प्रीव्यू फ़ेविकॉन (Favicon Preview)</label>
        <div style="display:flex;align-items:center;gap:12px;">
          <img id="master-favicon-preview" src="<?= esc(! empty($settings['favicon_image']) ? $settings['favicon_image'] : '') ?>" alt="Favicon Preview" style="width:32px;height:32px;object-fit:contain;border:1px solid #e5e7eb;padding:3px;border-radius:4px;<?= empty($settings['favicon_image']) ? 'display:none;' : '' ?>" />
          <?php if (! empty($settings['favicon_image'])): ?>
            <label style="font-weight:400;"><input type="checkbox" name="remove_favicon_image" value="1" /> फ़ेविकॉन हटाएं</label>
          <?php else: ?>
            <span id="master-favicon-empty" style="color:#6b7280;font-size:13px;">कोई कस्टम फ़ेविकॉन अपलोड नहीं है</span>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- Primary & Secondary Theme Colors + Header & Footer Colors -->
  <div class="card">
    <h2>2. थीम, हेडर और फ़ुटर कलर सेटिंग्स (Primary, Secondary, Header &amp; Footer Colors)</h2>
    <div class="grid-4">
      <div class="form-group">
        <label for="primary_color">Primary Color (प्राइमरी रंग)</label>
        <div class="color-row">
          <input id="primary_color" type="color" name="primary_color" value="<?= esc($settings['primary_color'] ?? '#F00000') ?>" />
          <input class="form-control" type="text" value="<?= esc($settings['primary_color'] ?? '#F00000') ?>" oninput="document.getElementById('primary_color').value=this.value" />
        </div>
      </div>
      <div class="form-group">
        <label for="secondary_color">Secondary Color (सेकेंडरी रंग)</label>
        <div class="color-row">
          <input id="secondary_color" type="color" name="secondary_color" value="<?= esc($settings['secondary_color'] ?? '#4B0505') ?>" />
          <input class="form-control" type="text" value="<?= esc($settings['secondary_color'] ?? '#4B0505') ?>" oninput="document.getElementById('secondary_color').value=this.value" />
        </div>
      </div>
      <div class="form-group">
        <label for="topbar_bg_color">Topbar Background</label>
        <div class="color-row">
          <input id="topbar_bg_color" type="color" name="topbar_bg_color" value="<?= esc($settings['topbar_bg_color'] ?? '#4B0505') ?>" />
          <input class="form-control" type="text" value="<?= esc($settings['topbar_bg_color'] ?? '#4B0505') ?>" oninput="document.getElementById('topbar_bg_color').value=this.value" />
        </div>
      </div>
      <div class="form-group">
        <label for="topbar_text_color">Topbar Text</label>
        <div class="color-row">
          <input id="topbar_text_color" type="color" name="topbar_text_color" value="<?= esc($settings['topbar_text_color'] ?? '#FFFFFF') ?>" />
          <input class="form-control" type="text" value="<?= esc($settings['topbar_text_color'] ?? '#FFFFFF') ?>" oninput="document.getElementById('topbar_text_color').value=this.value" />
        </div>
      </div>
      <div class="form-group">
        <label for="header_bg_color">Header Background</label>
        <div class="color-row">
          <input id="header_bg_color" type="color" name="header_bg_color" value="<?= esc($settings['header_bg_color'] ?? '#FFFFFF') ?>" />
          <input class="form-control" type="text" value="<?= esc($settings['header_bg_color'] ?? '#FFFFFF') ?>" oninput="document.getElementById('header_bg_color').value=this.value" />
        </div>
      </div>
      <div class="form-group">
        <label for="header_text_color">Header Text Color</label>
        <div class="color-row">
          <input id="header_text_color" type="color" name="header_text_color" value="<?= esc($settings['header_text_color'] ?? '#2D2D2D') ?>" />
          <input class="form-control" type="text" value="<?= esc($settings['header_text_color'] ?? '#2D2D2D') ?>" oninput="document.getElementById('header_text_color').value=this.value" />
        </div>
      </div>
      <div class="form-group">
        <label for="footer_bg_color">Footer Background</label>
        <div class="color-row">
          <input id="footer_bg_color" type="color" name="footer_bg_color" value="<?= esc($settings['footer_bg_color'] ?? '#0F0F0F') ?>" />
          <input class="form-control" type="text" value="<?= esc($settings['footer_bg_color'] ?? '#0F0F0F') ?>" oninput="document.getElementById('footer_bg_color').value=this.value" />
        </div>
      </div>
      <div class="form-group">
        <label for="footer_text_color">Footer Text Color</label>
        <div class="color-row">
          <input id="footer_text_color" type="color" name="footer_text_color" value="<?= esc($settings['footer_text_color'] ?? '#FFFFFF') ?>" />
          <input class="form-control" type="text" value="<?= esc($settings['footer_text_color'] ?? '#FFFFFF') ?>" oninput="document.getElementById('footer_text_color').value=this.value" />
        </div>
      </div>
    </div>
  </div>

  <!-- Footer, Live TV & Newsletter Copy -->
  <div class="card">
    <h2>3. फ़ुटर, लाइव टीवी और न्यूज़लेटर सेटिंग्स</h2>
    <div class="grid-2">
      <div class="form-group">
        <label for="footer_copyright">फ़ुटर कॉपीराइट टेक्स्ट (Footer Copyright)</label>
        <input id="footer_copyright" class="form-control" type="text" name="footer_copyright" value="<?= esc($settings['footer_copyright'] ?? '') ?>" />
      </div>
      <div class="form-group">
        <label for="breaking_label">ब्रेकिंग न्यूज़ बैज लेबल</label>
        <input id="breaking_label" class="form-control" type="text" name="breaking_label" value="<?= esc($settings['breaking_label'] ?? 'ब्रेकिंग न्यूज़') ?>" />
      </div>
      <div class="form-group">
        <label for="live_tv_label">लाइव टीवी बटन लेबल</label>
        <input id="live_tv_label" class="form-control" type="text" name="live_tv_label" value="<?= esc($settings['live_tv_label'] ?? 'लाइव टीवी') ?>" />
      </div>
      <div class="form-group">
        <label for="live_tv_caption">लाइव टीवी प्लेयर कैप्शन</label>
        <input id="live_tv_caption" class="form-control" type="text" name="live_tv_caption" value="<?= esc($settings['live_tv_caption'] ?? '') ?>" />
      </div>
      <div class="form-group">
        <label for="newsletter_title">न्यूज़लेटर शीर्षक</label>
        <input id="newsletter_title" class="form-control" type="text" name="newsletter_title" value="<?= esc($settings['newsletter_title'] ?? '') ?>" />
      </div>
      <div class="form-group">
        <label for="newsletter_subtitle">न्यूज़लेटर विवरण</label>
        <input id="newsletter_subtitle" class="form-control" type="text" name="newsletter_subtitle" value="<?= esc($settings['newsletter_subtitle'] ?? '') ?>" />
      </div>
    </div>
  </div>

  <!-- Daily Game (Word Guess) Master Control -->
  <div class="card">
    <h2>4. डेली गेम्स सेटिंग्स (Daily Word Guess CMS)</h2>
    <div class="grid-2">
      <div class="form-group">
        <label for="daily_game_date">गेम तारीख बैज (e.g. DEC 14)</label>
        <input id="daily_game_date" class="form-control" type="text" name="daily_game_date" value="<?= esc($settings['daily_game_date'] ?? 'DEC 14') ?>" />
      </div>
      <div class="form-group">
        <label for="daily_game_title">गेम शीर्षक</label>
        <input id="daily_game_title" class="form-control" type="text" name="daily_game_title" value="<?= esc($settings['daily_game_title'] ?? 'Word Guess') ?>" />
      </div>
      <div class="form-group">
        <label for="daily_game_desc">गेम विवरण</label>
        <input id="daily_game_desc" class="form-control" type="text" name="daily_game_desc" value="<?= esc($settings['daily_game_desc'] ?? '') ?>" />
      </div>
      <div class="form-group">
        <label for="daily_game_words">5-अक्षर शब्द बैंक (Comma-separated)</label>
        <input id="daily_game_words" class="form-control" type="text" name="daily_game_words" value="<?= esc($settings['daily_game_words'] ?? 'INDIA,NEWSY,MEDIA,PRESS,DAILY') ?>" />
      </div>
    </div>
  </div>

  <div style="display:flex;gap:12px;align-items:center;">
    <button type="submit" class="btn btn-primary"><?= svg_icon('save', 15) ?> मास्टर सेटिंग्स सेव करें</button>
    <button type="submit" formaction="/admin/master/reset" class="btn btn-outline"><?= svg_icon('reset', 15) ?> डिफ़ॉल्ट ABP रंग बहाल करें</button>
  </div>
</form>

<?= view('admin/layout_footer') ?>
