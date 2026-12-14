<!DOCTYPE html>
<html lang="hi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="<?= esc($settings['meta_description'] ?? '') ?>" />
  <title><?= esc($settings['site_title'] ?? 'ABP News Hindi') ?></title>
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
      --explore-color: <?= esc($settings['primary_color'] ?? '#F00000') ?>;
      --budget-video-bg: <?= esc($settings['secondary_color'] ?? '#4B0505') ?>;
      --dark-brown: <?= esc($settings['secondary_color'] ?? '#4B0505') ?>;
      --footer-bg: <?= esc($settings['footer_bg_color'] ?? '#0F0F0F') ?>;
    }
    .top-utility-bar {
      background-color: <?= esc($settings['topbar_bg_color'] ?? '#4B0505') ?>;
      color: <?= esc($settings['topbar_text_color'] ?? '#FFFFFF') ?>;
    }
    .site-header {
      background-color: <?= esc($settings['header_bg_color'] ?? '#FFFFFF') ?>;
      color: <?= esc($settings['header_text_color'] ?? '#2D2D2D') ?>;
    }
    .site-header .nav-link,
    .site-header #explore,
    .site-header #more_category,
    .site-header .brand-sub {
      color: <?= esc($settings['header_text_color'] ?? '#2D2D2D') ?>;
    }
    .site-footer {
      background-color: <?= esc($settings['footer_bg_color'] ?? '#0F0F0F') ?>;
      color: <?= esc($settings['footer_text_color'] ?? '#FFFFFF') ?>;
    }
  </style>
</head>
<body>
  <!-- Top Utility Bar -->
  <section class="top-utility-bar" aria-label="शीर्ष उपयोगिता पट्टी">
    <div class="top-utility-inner">
      <div class="utility-left">
        <button type="button" class="live-tv-badge" id="open-live-tv-btn">
          <span class="live-dot" aria-hidden="true"></span>
          <span data-i18n="liveTv"><?= esc($settings['live_tv_label'] ?? 'लाइव टीवी') ?></span>
        </button>
        <span class="utility-date" id="current-date-label"><?= esc($settings['topbar_date'] ?? 'सोमवार, 14 दिसंबर 2026') ?></span>
      </div>
      <div class="utility-right">
        <a href="/admin" style="color:inherit;font-size:12px;font-weight:600;padding:4px 10px;border:1px solid rgba(255,255,255,0.35);border-radius:4px;">CMS Admin</a>
        <div class="language-select-wrap">
          <select id="language-select" aria-label="Language">
            <option value="hi" selected>हिन्दी</option>
            <option value="en">English</option>
            <option value="mr">मराठी</option>
            <option value="pa">ਪੰਜਾਬੀ</option>
            <option value="bn">বাংলা</option>
            <option value="gu">ગુજરાતી</option>
          </select>
        </div>
      </div>
    </div>
  </section>

  <!-- Sticky Header (Driven by Master Panel & Menus DB) -->
  <header class="site-header">
    <div class="header-inner">
      <div class="header-brand-group">
        <a href="/" class="brand-logo" aria-label="Home">
          <?php if (($settings['logo_type'] ?? 'text') === 'image' && ! empty($settings['logo_image'])): ?>
            <?php $logoH = max(24, min(120, (int) ($settings['logo_height'] ?? 54))); ?>
            <img src="<?= esc($settings['logo_image']) ?>" alt="<?= esc($settings['logo_mark'] ?? 'ABP') ?>" style="height:<?= $logoH ?>px;width:auto;object-fit:contain;display:block;" />
          <?php else: ?>
            <span class="brand-mark"><?= esc($settings['logo_mark'] ?? 'abp') ?></span>
            <span class="brand-sub" data-i18n="brandSub"><?= esc($settings['logo_sub'] ?? 'न्यूज़') ?></span>
          <?php endif; ?>
        </a>
        <button id="explore" type="button" aria-expanded="false" aria-controls="explore-drawer">
          <?= svg_icon('menu', 18) ?>
          <span data-i18n="explore">एक्सप्लोरर</span>
        </button>
      </div>

      <nav class="primary-nav" aria-label="मुख्य श्रेणियाँ">
        <?php foreach ($primaryMenus as $idx => $menu): ?>
          <?php if (! empty($menu['category_slug'])): ?>
            <button type="button" class="nav-link <?= $idx === 0 ? 'active' : '' ?>" data-category="<?= esc($menu['category_slug']) ?>">
              <?= esc($menu['label']) ?>
            </button>
          <?php else: ?>
            <a href="<?= esc($menu['url'] ?: '#top-stories') ?>" class="nav-link"><?= esc($menu['label']) ?></a>
          <?php endif; ?>
        <?php endforeach; ?>

        <?php if (! empty($moreMenus)): ?>
          <div class="more-dropdown-wrap">
            <button id="more_category" type="button" aria-expanded="false" aria-controls="more-dropdown-menu">
              <span data-i18n="more">अन्य</span>
              <?= svg_icon('chevron-down', 14) ?>
            </button>
            <div class="more-dropdown-menu" id="more-dropdown-menu" role="menu">
              <?php foreach ($moreMenus as $m): ?>
                <?php if (! empty($m['category_slug'])): ?>
                  <button type="button" data-category="<?= esc($m['category_slug']) ?>" role="menuitem"><?= esc($m['label']) ?></button>
                <?php else: ?>
                  <a href="<?= esc($m['url'] ?: '#') ?>" role="menuitem" style="display:block;padding:8px 16px;font-size:13px;"><?= esc($m['label']) ?></a>
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      </nav>
    </div>

    <!-- Explore Drawer -->
    <div class="explore-drawer" id="explore-drawer">
      <div class="explore-drawer-inner">
        <div class="explore-col">
          <h4>प्रमुख खबरें</h4>
          <ul>
            <li><button type="button" data-category="all">सभी ताजा समाचार</button></li>
            <?php foreach (array_slice($categories, 0, 4) as $cat): ?>
              <li><button type="button" data-category="<?= esc($cat['slug']) ?>"><?= esc($cat['name']) ?></button></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div class="explore-col">
          <h4>मल्टीमीडिया</h4>
          <ul>
            <li><button type="button" id="drawer-live-tv"><?= esc($settings['live_tv_label'] ?? 'ABP लाइव टीवी') ?></button></li>
            <li><a href="#live-video">शॉर्ट वीडियो रील्स</a></li>
          </ul>
        </div>
        <div class="explore-col">
          <h4>अन्य श्रेणियाँ</h4>
          <ul>
            <?php foreach (array_slice($categories, 4, 4) as $cat): ?>
              <li><button type="button" data-category="<?= esc($cat['slug']) ?>"><?= esc($cat['name']) ?></button></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div class="explore-col">
          <h4>इंटरैक्टिव &amp; CMS</h4>
          <ul>
            <li><a href="#games-section">Word Guess (दैनिक पहेली)</a></li>
            <li><a href="#poll-panel">जनमत पोल</a></li>
            <li><a href="#newsletter-section">ई-न्यूज़लेटर</a></li>
            <li><a href="/admin">Admin CMS Panel</a></li>
          </ul>
        </div>
      </div>
    </div>
  </header>

  <!-- Breaking News Bar (Continuous Running Marquee) -->
  <section class="breaking-bar" aria-label="ब्रेकिंग न्यूज़">
    <div class="breaking-inner">
      <span class="breaking-label" data-i18n="breaking"><?= esc($settings['breaking_label'] ?? 'ब्रेकिंग न्यूज़') ?></span>
      <div class="breaking-text" id="breaking-ticker-text">
        <div class="breaking-marquee-track">
          <?php foreach (array_merge($breakingArticles, $breakingArticles) as $b): ?>
            <a href="/news/<?= esc($b['slug']) ?>" class="breaking-marquee-item">
              <span>•</span>
              <span><?= esc($b['title']) ?></span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- Main Content -->
  <main class="page-main">
    <!-- Category Filter Strip -->
    <section class="category-filter-bar" id="category-filter-bar" aria-label="श्रेणी फ़िल्टर">
      <button type="button" class="filter-pill active" data-category="all">सभी खबरें</button>
      <?php foreach ($categories as $cat): ?>
        <button type="button" class="filter-pill" data-category="<?= esc($cat['slug']) ?>"><?= esc($cat['name']) ?></button>
      <?php endforeach; ?>
    </section>

    <!-- Dynamic Ordered Homepage Sections (Managed & Shuffled from /admin/sections) -->
    <?php foreach ($sections as $sec): ?>
      <?php if ($sec['section_type'] === 'hero'): ?>
        <!-- Hero & Top Stories Section -->
    <section class="hero-grid" id="top-stories" aria-label="प्रमुख समाचार">
      <?php
        $heroSlides = array_slice($allArticles, 0, 5);
      ?>
      <?php if (! empty($heroSlides)): ?>
        <div class="lead-card" id="hero-slider-card">
          <div class="hero-slider-viewport">
            <button type="button" class="hero-nav-btn hero-nav-prev" id="hero-prev-btn" aria-label="पिछली बड़ी ख़बर"><?= svg_icon('arrow-left', 15) ?></button>
            <button type="button" class="hero-nav-btn hero-nav-next" id="hero-next-btn" aria-label="अगली बड़ी ख़बर"><?= svg_icon('chevron-right', 15) ?></button>
            <div class="hero-dots" id="hero-dots">
              <?php foreach ($heroSlides as $i => $slide): ?>
                <button type="button" class="hero-dot <?= $i === 0 ? 'active' : '' ?>" data-hero-dot="<?= $i ?>" aria-label="Slide <?= $i + 1 ?>"></button>
              <?php endforeach; ?>
            </div>
            <div class="hero-slider-track" id="hero-slider-track">
              <?php foreach ($heroSlides as $slide): ?>
                <?php $slideBg = ! empty($slide['image_path']) ? "url('" . esc($slide['image_path']) . "') center/cover no-repeat" : esc($slide['gradient_css']); ?>
                <a href="/news/<?= esc($slide['slug']) ?>" class="hero-slide">
                  <div class="lead-media" style="background: <?= $slideBg ?>;">
                    <span class="lead-category-pill" data-i18n="leadBadge"><?= (int) $slide['is_lead'] === 1 ? 'बड़ी ख़बर' : esc($slide['category_name'] ?? 'ताजा') ?></span>
                    <div style="background:rgba(0,0,0,0.45);padding:4px 10px;border-radius:4px;">
                      <span class="story-meta" style="color: #fff;">
                        <span><?= esc($slide['location_name']) ?></span> • <span>ताजा</span>
                      </span>
                    </div>
                  </div>
                  <div class="lead-body">
                    <h1 class="lead-title"><?= esc($slide['title']) ?></h1>
                    <p class="lead-summary"><?= esc($slide['summary']) ?></p>
                    <div class="story-meta">
                      <span><?= esc($slide['author']) ?></span>
                      <span>•</span>
                      <span><?= esc($slide['category_name'] ?? 'देश') ?></span>
                    </div>
                  </div>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      <?php endif; ?>

      <aside class="side-stories" aria-label="ताजा ख़बरें">
        <div class="section-header-bar">
          <h2 class="subheading section-title-accent">
            <span class="section-dot" aria-hidden="true"></span>
            <span data-i18n="latestNews">ताजा ख़बरें</span>
          </h2>
          <button type="button" id="reset-category-btn" style="border:none;background:none;font-size:12px;color:var(--theme-color);font-weight:600;">सभी देखें</button>
        </div>
        <div id="side-stories-list">
          <?php $thumbs = ['thumb-teal', 'thumb-ochre', 'thumb-umber', 'thumb-purple']; ?>
          <?php foreach (array_slice($articles, 0, 4) as $idx => $a): ?>
            <a href="/news/<?= esc($a['slug']) ?>" class="compact-story">
              <?php if (! empty($a['image_path'])): ?>
                <img src="<?= esc($a['image_path']) ?>" alt="<?= esc($a['title']) ?>" class="compact-thumb" style="object-fit:cover;" />
              <?php else: ?>
                <div class="compact-thumb <?= $thumbs[$idx % count($thumbs)] ?>"><?= esc($a['category_name'] ?? 'ख़बर') ?></div>
              <?php endif; ?>
              <div>
                <div class="compact-title"><?= esc($a['title']) ?></div>
                <div class="story-meta"><?= esc($a['location_name']) ?></div>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      </aside>
    </section>

      <?php elseif ($sec['section_type'] === 'video'): ?>
        <!-- Dark Video Reel Section -->
    <section class="video-section" id="live-video" aria-label="ABP वीडियो रील्स">
      <div class="video-header">
        <h2>
          <span class="section-dot" aria-hidden="true"></span>
          <span data-i18n="videoHeading">वीडियो न्यूज़</span>
        </h2>
        <div class="video-controls">
          <div class="swiper-button swiper-prev-button" id="video-prev-btn" role="button" tabindex="0" aria-label="पिछला वीडियो"><?= svg_icon('arrow-left', 16) ?></div>
          <div class="swiper-button swiper-next-button" id="video-next-btn" role="button" tabindex="0" aria-label="अगला वीडियो"><?= svg_icon('chevron-right', 16) ?></div>
        </div>
      </div>
      <div class="video-carousel" id="video-carousel"></div>
    </section>

      <?php elseif ($sec['section_type'] === 'featured'): ?>
        <!-- Middle Split: Category News + Interactive Sidebar -->
    <section class="middle-split" id="category-news" aria-label="श्रेणी समाचार और गेम्स">
      <div id="taboola-below-category-thumbnails-pl1">
        <div class="section-header-bar">
          <h2 class="section-title-accent">
            <span class="section-dot" aria-hidden="true"></span>
            <span id="category-section-heading" data-i18n="featuredStories">प्रमुख श्रेणियाँ</span>
          </h2>
          <span id="category-count-badge" style="font-size:12px;color:var(--gray-color);font-weight:600;"></span>
        </div>
        <div class="category-cards-grid" id="category-cards-grid"></div>
      </div>

      <!-- Sidebar Stack -->
      <aside class="sidebar-stack">
        <!-- Word Guess Card -->
        <div class="games-panel" id="games-section" aria-label="दैनिक गेम्स">
          <div class="section-header-bar">
            <h3 class="section-title-accent">
              <span class="section-dot" aria-hidden="true"></span>
              <span data-i18n="gamesTitle">डेली गेम्स</span>
            </h3>
          </div>
          <a href="#word-guess" class="mw-card" id="open-word-guess">
            <div class="mw-card-art art-word">
              <span><?= esc($settings['daily_game_date'] ?? 'DEC 14') ?></span>
              <div class="mw-art-tiles" aria-hidden="true">
                <span class="mw-art-tile gold">W</span>
                <span class="mw-art-tile">O</span>
                <span class="mw-art-tile gold">R</span>
                <span class="mw-art-tile">D</span>
                <span class="mw-art-tile gold">S</span>
                <span class="mw-art-tile">!</span>
              </div>
            </div>
            <div class="mw-card-content">
              <span class="mw-card-date"><?= esc($settings['daily_game_date'] ?? 'DEC 14') ?></span>
              <span class="mw-card-title"><?= esc($settings['daily_game_title'] ?? 'Word Guess') ?></span>
              <span class="mw-card-desc"><?= esc($settings['daily_game_desc'] ?? "Six tries to crack today's five-letter word.") ?></span>
              <span class="mw-play-btn">PLAY</span>
            </div>
          </a>
        </div>

        <!-- Quick Poll Widget -->
        <?php if ($poll): ?>
          <div class="poll-panel" id="poll-panel" aria-label="जनमत पोल">
            <div class="section-header-bar">
              <h3 class="section-title-accent">
                <span class="section-dot" aria-hidden="true"></span>
                <span data-i18n="pollTitle">आज का सवाल</span>
              </h3>
            </div>
            <p class="poll-question"><?= esc($poll['question']) ?></p>
            <div class="poll-options" id="poll-options"></div>
            <div id="poll-total-votes" style="font-size:11px;color:var(--gray-color);"></div>
          </div>
        <?php endif; ?>

        <!-- Live Updates Timeline -->
        <div class="timeline-panel" aria-label="लाइव अपडेट्स">
          <div class="section-header-bar">
            <h3 class="section-title-accent">
              <span class="section-dot" aria-hidden="true"></span>
              <span data-i18n="liveUpdates">लाइव अपडेट्स</span>
            </h3>
          </div>
          <ul class="timeline-list">
            <?php foreach ($liveUpdates as $lu): ?>
              <li class="timeline-item">
                <span class="timeline-time"><?= esc($lu['time_label']) ?></span>
                <?= esc($lu['content']) ?>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </aside>
    </section>

      <?php elseif ($sec['section_type'] === 'category_block'): ?>
        <?php
          $secCatId = (int) ($sec['category_id'] ?? 0);
          $secArticles = $secCatId > 0
            ? array_values(array_filter($allArticles, static fn ($a) => (int) $a['category_id'] === $secCatId))
            : $allArticles;
          $secArticles = array_slice($secArticles, 0, max(1, (int) ($sec['max_items'] ?? 3)));
          $gridClass = ($sec['layout_style'] ?? 'grid-3') === 'grid-2' ? 'category-grid-2' : 'category-grid-3';
          $accentColor = $sec['badge_color'] ?? 'var(--theme-color)';
        ?>
        <?php if (! empty($secArticles)): ?>
          <section class="category-section-block" data-section-id="<?= (int) $sec['id'] ?>" aria-label="<?= esc($sec['title']) ?>">
            <div class="section-header-bar">
              <h2 class="section-title-accent">
                <span class="section-dot" style="background-color:<?= esc($accentColor) ?>;" aria-hidden="true"></span>
                <span><?= esc($sec['title']) ?></span>
              </h2>
              <?php if (! empty($sec['category_slug'])): ?>
                <button type="button" class="filter-pill" data-category="<?= esc($sec['category_slug']) ?>" style="padding:4px 12px;font-size:12px;">सभी देखें</button>
              <?php endif; ?>
            </div>
            <div class="<?= $gridClass ?>">
              <?php foreach ($secArticles as $sa): ?>
                <?php $cardBg = ! empty($sa['image_path']) ? "url('" . esc($sa['image_path']) . "') center/cover no-repeat" : esc($sa['gradient_css']); ?>
                <a href="/news/<?= esc($sa['slug']) ?>" class="news-card">
                  <div class="news-card-img" style="background: <?= $cardBg ?>;">
                    <span style="background:rgba(0,0,0,0.55);padding:2px 8px;border-radius:4px;"><?= esc($sa['category_name'] ?? '') ?></span>
                  </div>
                  <div class="news-card-body">
                    <span class="news-card-tag" style="color:<?= esc($accentColor) ?>;"><?= esc($sa['category_name'] ?? '') ?></span>
                    <div class="news-card-title"><?= esc($sa['title']) ?></div>
                    <div class="story-meta"><?= esc($sa['location_name']) ?> • <?= esc($sa['author']) ?></div>
                  </div>
                </a>
              <?php endforeach; ?>
            </div>
          </section>
        <?php endif; ?>

      <?php elseif ($sec['section_type'] === 'newsletter'): ?>
        <!-- Newsletter Subscription Banner -->
    <section class="newsletter-banner" id="newsletter-section" aria-label="न्यूज़लेटर">
      <div>
        <h3 style="color:var(--gudi-heading-color);" data-i18n="newsletterTitle"><?= esc($settings['newsletter_title'] ?? 'ABP डेली ब्रीफिंग') ?></h3>
        <p style="margin:4px 0 0;font-size:13px;color:var(--default-color);">
          <?= esc($settings['newsletter_subtitle'] ?? '') ?>
        </p>
      </div>
      <form class="newsletter-form" id="newsletter-form">
        <input type="email" id="newsletter-email" placeholder="अपना ईमेल दर्ज करें" aria-label="ईमेल" required />
        <button type="submit">सब्सक्राइब करें</button>
      </form>
      <div id="newsletter-feedback" style="width:100%;font-size:12px;font-weight:600;color:var(--default-category);"></div>
    </section>
      <?php endif; ?>
    <?php endforeach; ?>
  </main>

  <!-- Word Guess Interactive Modal -->
  <div class="modal-backdrop" id="word-guess-modal" role="dialog" aria-modal="true" aria-labelledby="word-modal-heading">
    <div class="word-modal">
      <div class="modal-header-row">
        <h3 id="word-modal-heading">Word Guess — DEC 13</h3>
        <button type="button" class="modal-close-btn" id="close-word-guess" aria-label="बंद करें"><?= svg_icon('close', 18) ?></button>
      </div>
      <div class="word-grid" id="word-grid"></div>
      <div class="word-input-row">
        <input id="word-guess-input" type="text" maxlength="5" placeholder="5-letter word" aria-label="Enter 5-letter word" />
        <button type="button" id="word-guess-submit">Try</button>
        <button type="button" id="word-guess-reset" style="background:var(--gray-color);">New</button>
      </div>
      <div class="word-keyboard" id="word-keyboard"></div>
      <div id="word-guess-status" style="font-size:12px;font-weight:600;color:var(--text-slate);"></div>
    </div>
  </div>

  <!-- Article Reader Modal -->
  <div class="modal-backdrop" id="article-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="article-modal-title">
    <div class="article-modal">
      <div class="modal-header-row">
        <span class="news-card-tag" id="article-modal-tag"></span>
        <button type="button" class="modal-close-btn" id="close-article-modal" aria-label="लेख बंद करें"><?= svg_icon('close', 18) ?></button>
      </div>
      <div class="article-hero-banner" id="article-modal-banner">
        <span id="article-modal-meta" style="font-size:12px;opacity:0.9;"></span>
      </div>
      <h2 id="article-modal-title"></h2>
      <div class="article-body-copy" id="article-modal-body"></div>
      <div class="article-actions-bar">
        <div style="display:flex;gap:8px;">
          <button type="button" class="action-chip-btn" id="article-like-btn"><?= svg_icon('thumbs-up', 14) ?> पसंद (<span id="article-like-count">0</span>)</button>
          <button type="button" class="action-chip-btn" id="article-copy-btn"><?= svg_icon('link', 14) ?> लिंक कॉपी करें</button>
        </div>
        <span id="article-copy-status" style="font-size:12px;color:var(--default-category);font-weight:600;"></span>
      </div>
    </div>
  </div>

  <!-- Video / Live TV Player Modal -->
  <div class="modal-backdrop" id="video-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="video-modal-title">
    <div class="video-modal">
      <div class="modal-header-row">
        <h3 id="video-modal-title" style="color:var(--white-color);"><?= esc($settings['live_tv_label'] ?? 'ABP लाइव टीवी') ?></h3>
        <button type="button" class="modal-close-btn" id="close-video-modal" aria-label="वीडियो बंद करें"><?= svg_icon('close', 18) ?></button>
      </div>
      <div class="video-stage" id="video-player-stage">
        <div class="play-circle" style="width:56px;height:56px;"><?= svg_icon('play', 22) ?></div>
        <div id="video-stage-caption" style="font-size:14px;font-weight:600;text-align:center;padding:0 16px;">
          <?= esc($settings['live_tv_caption'] ?? 'ABP न्यूज़ लाइव स्ट्रीम सक्रिय है') ?>
        </div>
        <div style="display:flex;gap:10px;">
          <button type="button" class="video-repeat-pill" id="video-mute-btn"><?= svg_icon('volume-on', 14) ?> ऑडियो: चालू</button>
          <button type="button" class="video-repeat-pill" id="video-quality-btn">HD 1080p</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer (Driven by Master Panel & Menus DB) -->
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
            <a href="<?= esc($fm['url'] ?: '#footer') ?>"><?= esc($fm['label']) ?></a>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="footer-bottom">
        <?= esc($settings['footer_copyright'] ?? '© 2026 ABP Network. All rights reserved.') ?>
      </div>
    </div>
  </footer>

  <script>
    window.ABP_CMS_DATA = {
      articles: <?= json_encode($allArticles, JSON_UNESCAPED_UNICODE) ?>,
      breaking: <?= json_encode(array_map(static fn ($b) => $b['title'], $breakingArticles), JSON_UNESCAPED_UNICODE) ?>,
      videos: <?= json_encode($videos, JSON_UNESCAPED_UNICODE) ?>,
      pollOptions: <?= json_encode($poll['options'] ?? [], JSON_UNESCAPED_UNICODE) ?>,
      liveTvCaption: <?= json_encode($settings['live_tv_caption'] ?? 'ABP न्यूज़ लाइव स्ट्रीम सक्रिय है', JSON_UNESCAPED_UNICODE) ?>,
      wordBank: <?= json_encode(array_values(array_filter(array_map('trim', explode(',', strtoupper($settings['daily_game_words'] ?? 'INDIA,NEWSY,MEDIA,PRESS,DAILY'))))), JSON_UNESCAPED_UNICODE) ?>
    };
  </script>
  <script src="/assets/js/portal.js"></script>
</body>
</html>
