<!DOCTYPE html>
<html lang="hi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="<?= esc($article['summary'] ?: ($settings['meta_description'] ?? '')) ?>" />
  <title><?= esc($article['title']) ?> — <?= esc($settings['site_title'] ?? 'ABP News Hindi') ?></title>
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
        <a href="/#live-video" class="live-tv-badge">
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

  <main class="article-page-wrap">
    <article class="article-detail-card">
      <nav class="article-breadcrumb" aria-label="Breadcrumb">
        <a href="/">होम</a>
        <span>›</span>
        <span><?= esc($article['category_name'] ?? 'समाचार') ?></span>
        <span>›</span>
        <span><?= esc($article['slug']) ?></span>
      </nav>

      <span class="news-card-tag" style="font-size:13px;"><?= esc($article['category_name'] ?? 'समाचार') ?></span>
      <h1 class="article-detail-title"><?= esc($article['title']) ?></h1>

      <!-- Text-to-Speech Player (Puter.js v2) Below Headline -->
      <div class="tts-bar" id="article-tts-bar">
        <button type="button" class="tts-btn" id="tts-play-btn">
          <?= svg_icon('volume-on', 16) ?>
          <span id="tts-btn-label">ख़बर सुनें (Listen)</span>
        </button>
        <div class="tts-audio-wrap" id="tts-audio-wrap">
          <span id="tts-status" style="font-size:12px;color:var(--gray-color);font-weight:600;">Puter AI Audio</span>
        </div>
      </div>

      <div class="story-meta">
        <span><?= svg_icon('pen', 13) ?> <?= esc($article['author']) ?></span>
        <span>•</span>
        <span><?= svg_icon('pin', 13) ?> <?= esc($article['location_name']) ?></span>
        <span>•</span>
        <span><?= svg_icon('clock', 13) ?> <?= esc(date('d M Y, H:i', strtotime($article['created_at']))) ?></span>
      </div>

      <?php $heroBg = ! empty($article['image_path']) ? "url('" . esc($article['image_path']) . "') center/cover no-repeat" : esc($article['gradient_css']); ?>
      <div class="article-detail-hero" style="background: <?= $heroBg ?>;"></div>

      <?php if (! empty($article['summary'])): ?>
        <p style="font-size:16px;font-weight:600;line-height:24px;color:var(--text-slate);margin:0;padding-left:12px;border-left:4px solid var(--theme-color);">
          <?= esc($article['summary']) ?>
        </p>
      <?php endif; ?>

      <div class="article-body-copy">
        <?php
          $rawBody = (string) $article['body'];
          if (preg_match('/<[a-z][\s\S]*>/i', $rawBody)) {
              echo strip_tags($rawBody, '<p><br><strong><b><em><i><u><s><h1><h2><h3><h4><ul><ol><li><blockquote><a>');
          } else {
              foreach (preg_split('/\R+/', $rawBody, -1, PREG_SPLIT_NO_EMPTY) as $para) {
                  echo '<p style="margin:0;">' . esc($para) . '</p>';
              }
          }
        ?>
      </div>

      <div class="article-actions-bar">
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
          <button type="button" class="action-chip-btn" id="single-like-btn" data-article-id="<?= (int) $article['id'] ?>">
            <?= svg_icon('thumbs-up', 14) ?> पसंद (<span id="single-like-count"><?= (int) $article['likes'] ?></span>)
          </button>
          <button type="button" class="action-chip-btn" id="single-copy-btn"><?= svg_icon('link', 14) ?> लिंक कॉपी करें</button>
          <a href="/" class="action-chip-btn"><?= svg_icon('arrow-left', 14) ?> सभी ख़बरों पर लौटें</a>
        </div>
        <span id="single-copy-status" style="font-size:12px;color:var(--default-category);font-weight:600;"></span>
      </div>
    </article>

    <aside class="side-stories">
      <div class="section-header-bar">
        <h2 class="subheading section-title-accent">
          <span class="section-dot" aria-hidden="true"></span>
          <span>अन्य ताजा ख़बरें</span>
        </h2>
      </div>
      <?php foreach ($related as $r): ?>
        <a href="/news/<?= esc($r['slug']) ?>" class="compact-story">
          <?php if (! empty($r['image_path'])): ?>
            <img src="<?= esc($r['image_path']) ?>" alt="<?= esc($r['title']) ?>" class="compact-thumb" style="object-fit:cover;" />
          <?php else: ?>
            <div class="compact-thumb thumb-teal"><?= esc($r['category_name'] ?? 'ख़बर') ?></div>
          <?php endif; ?>
          <div>
            <div class="compact-title"><?= esc($r['title']) ?></div>
            <div class="story-meta"><?= esc($r['location_name']) ?></div>
          </div>
        </a>
      <?php endforeach; ?>
    </aside>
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

  <script src="https://js.puter.com/v2/"></script>
  <script>
    const likeBtn = document.getElementById('single-like-btn');
    if (likeBtn) {
      likeBtn.addEventListener('click', async () => {
        const id = likeBtn.getAttribute('data-article-id');
        const res = await fetch('/api/article/like/' + id, { method: 'POST' });
        const json = await res.json();
        if (typeof json.likes === 'number') {
          document.getElementById('single-like-count').textContent = String(json.likes);
        }
      });
    }
    const copyBtn = document.getElementById('single-copy-btn');
    if (copyBtn) {
      copyBtn.addEventListener('click', () => {
        if (navigator.clipboard) navigator.clipboard.writeText(window.location.href).catch(() => {});
        document.getElementById('single-copy-status').textContent = 'लिंक कॉपी हो गया!';
      });
    }

    // Puter.js Text-to-Speech for Article
    const ttsBtn = document.getElementById('tts-play-btn');
    const ttsLabel = document.getElementById('tts-btn-label');
    const ttsStatus = document.getElementById('tts-status');
    const ttsWrap = document.getElementById('tts-audio-wrap');
    const articleSpeechText = <?= json_encode(mb_substr(trim(strip_tags($article['title'] . '. ' . ($article['summary'] ?? '') . ' ' . $article['body'])), 0, 2800), JSON_UNESCAPED_UNICODE) ?>;
    let generatedAudio = null;

    if (ttsBtn) {
      ttsBtn.addEventListener('click', async () => {
        if (generatedAudio) {
          if (generatedAudio.paused) {
            generatedAudio.play();
            ttsLabel.textContent = 'रोकें (Pause)';
          } else {
            generatedAudio.pause();
            ttsLabel.textContent = 'चलाएं (Resume)';
          }
          return;
        }

        ttsBtn.disabled = true;
        ttsLabel.textContent = 'ऑडियो बन रहा है...';
        if (ttsStatus) ttsStatus.textContent = 'Generating speech...';

        try {
          if (window.puter && puter.ai && typeof puter.ai.txt2speech === 'function') {
            const audio = await puter.ai.txt2speech(articleSpeechText, {
              provider: 'aws-polly',
              language: 'hi-IN',
              voice: 'Aditi'
            });
            generatedAudio = audio;
            audio.setAttribute('controls', '');
            if (ttsWrap) {
              ttsWrap.innerHTML = '';
              ttsWrap.appendChild(audio);
            }
            audio.play().catch(() => {});
            ttsLabel.textContent = 'रोकें (Pause)';
            audio.addEventListener('ended', () => { ttsLabel.textContent = 'फिर सुनें (Replay)'; });
          } else {
            throw new Error('Puter SDK unavailable');
          }
        } catch (err) {
          if ('speechSynthesis' in window) {
            window.speechSynthesis.cancel();
            const utter = new SpeechSynthesisUtterance(articleSpeechText);
            utter.lang = 'hi-IN';
            window.speechSynthesis.speak(utter);
            ttsLabel.textContent = 'सुनें (Browser TTS)';
            if (ttsStatus) ttsStatus.textContent = 'Playing via browser speech';
          } else if (ttsStatus) {
            ttsStatus.textContent = 'TTS unavailable';
          }
        } finally {
          ttsBtn.disabled = false;
        }
      });
    }
  </script>
</body>
</html>
