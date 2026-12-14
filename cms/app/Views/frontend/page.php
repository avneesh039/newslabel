<!DOCTYPE html>
<html lang="hi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="<?= esc($page['subtitle'] ?: ($settings['meta_description'] ?? '')) ?>" />
  <title><?= esc($page['title']) ?> — <?= esc($settings['site_title'] ?? 'ABP News Hindi') ?></title>
  <?php if (! empty($settings['favicon_image'])): ?>
    <link rel="icon" href="<?= esc($settings['favicon_image']) ?>" />
  <?php endif; ?>
  <link rel="stylesheet" href="/assets/css/styles.css" />
  <style>
    :root {
      --theme-color: <?= esc($settings['primary_color'] ?? '#F00000') ?>;
      --dark-red: <?= esc($settings['primary_color'] ?? '#F00000') ?>;
      --logo-color: <?= esc($settings['primary_color'] ?? '#F00000') ?>;
      --category-label: <?= esc($settings['primary_color'] ?? '#F00000') ?>;
      --budget-video-bg: <?= esc($settings['secondary_color'] ?? '#4B0505') ?>;
      --footer-bg: <?= esc($settings['footer_bg_color'] ?? '#0F0F0F') ?>;
    }
    .top-utility-bar { background-color: <?= esc($settings['topbar_bg_color'] ?? '#4B0505') ?>; color: <?= esc($settings['topbar_text_color'] ?? '#FFFFFF') ?>; }
    .site-header { background-color: <?= esc($settings['header_bg_color'] ?? '#FFFFFF') ?>; color: <?= esc($settings['header_text_color'] ?? '#2D2D2D') ?>; }
    .site-header .nav-link, .site-header .brand-sub { color: <?= esc($settings['header_text_color'] ?? '#2D2D2D') ?>; }
    .site-footer { background-color: <?= esc($settings['footer_bg_color'] ?? '#0F0F0F') ?>; color: <?= esc($settings['footer_text_color'] ?? '#FFFFFF') ?>; }
  </style>
</head>
<body>
  <section class="top-utility-bar">
    <div class="top-utility-inner">
      <div class="utility-left">
        <a href="/page/live-tv" class="live-tv-badge">
          <span class="live-dot" aria-hidden="true"></span>
          <span><?= esc($settings['live_tv_label'] ?? 'लाइव टीवी') ?></span>
        </a>
        <span class="utility-date"><?= esc($settings['topbar_date'] ?? 'सोमवार, 14 दिसंबर 2026') ?></span>
      </div>
      <div class="utility-right">
        <a href="/admin" style="color:inherit;font-size:12px;font-weight:600;padding:4px 10px;border:1px solid rgba(255,255,255,0.35);border-radius:4px;">CMS Admin</a>
      </div>
    </div>
  </section>

  <header class="site-header">
    <div class="header-inner">
      <div class="header-brand-group">
        <a href="/" class="brand-logo">
          <?php if (($settings['logo_type'] ?? 'text') === 'image' && ! empty($settings['logo_image'])): ?>
            <?php $logoH = max(24, min(120, (int) ($settings['logo_height'] ?? 54))); ?>
            <img src="<?= esc($settings['logo_image']) ?>" alt="<?= esc($settings['logo_mark'] ?? 'ABP') ?>" style="height:<?= $logoH ?>px;width:auto;object-fit:contain;display:block;" />
          <?php else: ?>
            <span class="brand-mark"><?= esc($settings['logo_mark'] ?? 'abp') ?></span>
            <span class="brand-sub"><?= esc($settings['logo_sub'] ?? 'न्यूज़') ?></span>
          <?php endif; ?>
        </a>
      </div>
      <nav class="primary-nav">
        <a href="/" class="nav-link">होम</a>
        <?php foreach ($primaryMenus as $menu): ?>
          <?php if ($menu['category_slug'] !== 'all'): ?>
            <a href="<?= esc($menu['url'] ?: '/#category-news') ?>" class="nav-link"><?= esc($menu['label']) ?></a>
          <?php endif; ?>
        <?php endforeach; ?>
      </nav>
    </div>
  </header>

  <main style="max-width:1075px;margin:0 auto;padding:24px 16px 48px;">
    <article class="article-detail-card">
      <nav class="article-breadcrumb" aria-label="Breadcrumb">
        <a href="/">होम</a>
        <span>›</span>
        <span><?= esc($page['title']) ?></span>
      </nav>

      <h1 class="article-detail-title"><?= esc($page['title']) ?></h1>
      <?php if (! empty($page['subtitle'])): ?>
        <p style="font-size:15px;font-weight:600;color:var(--gray-color);margin:0;"><?= esc($page['subtitle']) ?></p>
      <?php endif; ?>

      <div class="article-body-copy" style="padding-top:8px;border-top:1px solid var(--border-subtle);">
        <?= strip_tags((string) $page['body'], '<p><br><strong><b><em><i><u><s><h1><h2><h3><h4><ul><ol><li><blockquote><a>') ?>
      </div>

      <?php if ($page['slug'] === 'live-tv'): ?>
        <?php
          $liveYt = null;
          foreach ($videos as $v) {
              if (! empty($v['youtube_id'])) {
                  $liveYt = $v['youtube_id'];
                  break;
              }
          }
        ?>
        <div style="margin-top:8px;">
          <?php if ($liveYt): ?>
            <iframe width="100%" height="420" style="border:0;border-radius:10px;" src="https://www.youtube.com/embed/<?= esc($liveYt) ?>?autoplay=0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
          <?php else: ?>
            <div class="video-stage">
              <div class="play-circle" style="width:56px;height:56px;"><?= svg_icon('play', 22) ?></div>
              <div><?= esc($settings['live_tv_caption'] ?? 'ABP न्यूज़ लाइव स्ट्रीम सक्रिय है') ?></div>
            </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <?php if ($page['slug'] === 'contact'): ?>
        <form id="contact-page-form" style="display:flex;flex-direction:column;gap:12px;max-width:520px;margin-top:8px;padding:16px;background:var(--page-bg);border-radius:10px;border:1px solid var(--border-gray);">
          <h3 style="margin:0;">संदेश भेजें</h3>
          <input type="text" placeholder="आपका नाम" required style="padding:10px 12px;border:1px solid var(--border-input);border-radius:6px;" />
          <input type="email" placeholder="आपका ईमेल" required style="padding:10px 12px;border:1px solid var(--border-input);border-radius:6px;" />
          <textarea rows="3" placeholder="आपका संदेश..." required style="padding:10px 12px;border:1px solid var(--border-input);border-radius:6px;"></textarea>
          <button type="submit" style="align-self:flex-start;background:var(--theme-color);color:#fff;border:none;border-radius:6px;padding:10px 20px;font-weight:700;">संदेश भेजें</button>
          <div id="contact-form-status" style="font-size:13px;font-weight:600;color:var(--default-category);"></div>
        </form>
        <script>
          document.getElementById('contact-page-form').addEventListener('submit', function (e) {
            e.preventDefault();
            document.getElementById('contact-form-status').textContent = 'धन्यवाद! आपका संदेश हमारी संपादकीय टीम को प्राप्त हो गया है।';
            this.reset();
          });
        </script>
      <?php endif; ?>

      <div style="padding-top:12px;border-top:1px solid var(--border-subtle);">
        <a href="/" class="action-chip-btn"><?= svg_icon('arrow-left', 14) ?> होमपेज पर लौटें</a>
      </div>
    </article>
  </main>

  <footer class="site-footer" id="footer">
    <div class="footer-inner">
      <div class="footer-top">
        <div class="brand-logo">
          <?php if (($settings['logo_type'] ?? 'text') === 'image' && ! empty($settings['logo_image'])): ?>
            <?php $footerLogoH = max(24, min(100, (int) ($settings['logo_height'] ?? 54) - 8)); ?>
            <img src="<?= esc($settings['logo_image']) ?>" alt="<?= esc($settings['logo_mark'] ?? 'ABP') ?>" style="height:<?= $footerLogoH ?>px;width:auto;object-fit:contain;display:block;" />
          <?php else: ?>
            <span class="brand-mark"><?= esc($settings['logo_mark'] ?? 'abp') ?></span>
            <span class="brand-sub" style="color: <?= esc($settings['footer_text_color'] ?? '#FFFFFF') ?>;"><?= esc($settings['logo_sub'] ?? 'न्यूज़') ?></span>
          <?php endif; ?>
        </div>
        <div class="footer-links">
          <?php foreach ($footerMenus as $fm): ?>
            <a href="<?= esc($fm['url'] ?: '/#footer') ?>"><?= esc($fm['label']) ?></a>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="footer-bottom">
        <?= esc($settings['footer_copyright'] ?? '© 2026 ABP Network. All rights reserved.') ?>
      </div>
    </div>
  </footer>
</body>
</html>
