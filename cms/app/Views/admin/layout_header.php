<!DOCTYPE html>
<html lang="hi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= esc($pageTitle ?? 'ABP CMS Admin') ?> — ABP Master CMS</title>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet" />
  <style>
    * { box-sizing: border-box; }
    body { margin: 0; font-family: "Noto Sans Devanagari", Poppins, sans-serif; background: #f3f4f6; color: #1f2937; font-size: 14px; }
    .cms-shell { display: flex; min-height: 100vh; }
    .cms-sidebar { width: 250px; background: #111827; color: #f9fafb; display: flex; flex-direction: column; flex-shrink: 0; }
    .cms-brand { padding: 18px 20px; border-bottom: 1px solid #1f2937; display: flex; align-items: center; gap: 10px; }
    .cms-brand-badge { background: #F00000; color: #fff; font-family: Poppins, sans-serif; font-weight: 700; padding: 4px 10px; border-radius: 4px; font-size: 16px; }
    .cms-nav { padding: 12px; display: flex; flex-direction: column; gap: 4px; flex: 1; }
    .cms-nav a { color: #d1d5db; text-decoration: none; padding: 10px 12px; border-radius: 6px; font-weight: 500; display: flex; align-items: center; gap: 8px; }
    .cms-nav a:hover, .cms-nav a.active { background: #F00000; color: #fff; }
    .cms-main { flex: 1; display: flex; flex-direction: column; min-width: 0; }
    .cms-topbar { background: #fff; border-bottom: 1px solid #e5e7eb; padding: 14px 24px; display: flex; align-items: center; justify-content: space-between; gap: 12px; }
    .cms-topbar h1 { margin: 0; font-size: 18px; font-weight: 600; }
    .cms-content { padding: 24px; max-width: 1200px; width: 100%; }
    .card { background: #fff; border: 1px solid #e5e7eb; border-radius: 10px; padding: 20px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
    .card h2 { margin: 0 0 14px; font-size: 16px; font-weight: 600; border-bottom: 1px solid #f3f4f6; padding-bottom: 8px; }
    .grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; }
    .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
    .grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
    .form-group { display: flex; flex-direction: column; gap: 6px; margin-bottom: 12px; }
    .form-group label { font-weight: 600; font-size: 13px; color: #374151; }
    .form-control { width: 100%; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-family: inherit; font-size: 14px; }
    .color-row { display: flex; align-items: center; gap: 8px; }
    .color-row input[type="color"] { width: 44px; height: 38px; border: 1px solid #d1d5db; border-radius: 6px; padding: 2px; cursor: pointer; }
    .btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 9px 16px; border-radius: 6px; border: none; font-family: inherit; font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none; }
    .btn-primary { background: #F00000; color: #fff; }
    .btn-secondary { background: #374151; color: #fff; }
    .btn-outline { background: #fff; border: 1px solid #d1d5db; color: #111827; }
    .btn-sm { padding: 5px 10px; font-size: 12px; }
    .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-weight: 600; }
    .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    table { width: 100%; border-collapse: collapse; font-size: 13px; }
    th, td { text-align: left; padding: 10px 12px; border-bottom: 1px solid #e5e7eb; vertical-align: middle; }
    th { background: #f9fafb; font-weight: 600; color: #374151; }
    .badge { display: inline-block; padding: 2px 8px; border-radius: 12px; font-size: 11px; font-weight: 700; }
    .badge-green { background: #dcfce7; color: #166534; }
    .badge-red { background: #fee2e2; color: #991b1b; }
    .badge-gray { background: #f3f4f6; color: #374151; }
    @media (max-width: 900px) {
      .cms-shell { flex-direction: column; }
      .cms-sidebar { width: 100%; }
      .grid-2, .grid-3, .grid-4 { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
  <div class="cms-shell">
    <aside class="cms-sidebar">
      <div class="cms-brand">
        <span class="cms-brand-badge">abp</span>
        <div>
          <div style="font-weight:700;">Master CMS</div>
          <div style="font-size:11px;color:#9ca3af;">CodeIgniter 4 + MySQL</div>
        </div>
      </div>
      <nav class="cms-nav">
        <a href="/admin" class="<?= ($activeNav ?? '') === 'dashboard' ? 'active' : '' ?>"><?= svg_icon('dashboard', 16) ?> डैशबोर्ड</a>
        <a href="/admin/master" class="<?= ($activeNav ?? '') === 'master' ? 'active' : '' ?>"><?= svg_icon('palette', 16) ?> मास्टर पैनल (Logo &amp; Colors)</a>
        <a href="/admin/sections" class="<?= ($activeNav ?? '') === 'sections' ? 'active' : '' ?>"><?= svg_icon('dashboard', 16) ?> होम सेक्शंस &amp; अनुक्रम</a>
        <a href="/admin/menus" class="<?= ($activeNav ?? '') === 'menus' ? 'active' : '' ?>"><?= svg_icon('navigation', 16) ?> हेडर &amp; फ़ुटर मेन्यू</a>
        <a href="/admin/articles" class="<?= ($activeNav ?? '') === 'articles' ? 'active' : '' ?>"><?= svg_icon('newspaper', 16) ?> समाचार (Articles)</a>
        <a href="/admin/categories" class="<?= ($activeNav ?? '') === 'categories' ? 'active' : '' ?>"><?= svg_icon('folder', 16) ?> श्रेणियाँ (Categories)</a>
        <a href="/admin/videos" class="<?= ($activeNav ?? '') === 'videos' ? 'active' : '' ?>"><?= svg_icon('video', 16) ?> वीडियो न्यूज़</a>
        <a href="/admin/engagement" class="<?= ($activeNav ?? '') === 'engagement' ? 'active' : '' ?>"><?= svg_icon('poll', 16) ?> पोल, लाइव अपडेट्स &amp; ईमेल</a>
        <a href="/admin/pages" class="<?= ($activeNav ?? '') === 'pages' ? 'active' : '' ?>"><?= svg_icon('folder', 16) ?> पेज (Pages)</a>
        <a href="/admin/users" class="<?= ($activeNav ?? '') === 'users' ? 'active' : '' ?>"><?= svg_icon('users', 16) ?> एडमिन यूज़र्स</a>
        <a href="/" target="_blank" style="margin-top:auto;border-top:1px solid #1f2937;"><?= svg_icon('globe', 16) ?> लाइव वेबसाइट देखें</a>
        <a href="/admin/logout" style="color:#fca5a5;"><?= svg_icon('logout', 16) ?> लॉगआउट</a>
      </nav>
    </aside>
    <div class="cms-main">
      <header class="cms-topbar">
        <h1><?= esc($pageTitle ?? 'Admin Panel') ?></h1>
        <div style="display:flex;align-items:center;gap:12px;">
          <span style="font-size:13px;color:#4b5563;display:inline-flex;align-items:center;gap:6px;"><?= svg_icon('user', 15) ?> <?= esc(session()->get('admin_name') ?? 'Admin') ?></span>
          <a href="/" target="_blank" class="btn btn-outline btn-sm">Live Site <?= svg_icon('external', 13) ?></a>
        </div>
      </header>
      <main class="cms-content">
        <?php if (session()->getFlashdata('success')): ?>
          <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
          <div class="alert alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>
