<!DOCTYPE html>
<html lang="hi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ABP CMS Admin Login</title>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet" />
  <style>
    body { margin: 0; font-family: "Noto Sans Devanagari", Poppins, sans-serif; background: linear-gradient(135deg, #4B0505, #0F0F0F); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 16px; }
    .login-card { background: #fff; border-radius: 14px; padding: 28px; width: 100%; max-width: 380px; box-shadow: 0 20px 40px rgba(0,0,0,0.35); }
    .brand { display: flex; align-items: center; gap: 10px; margin-bottom: 18px; }
    .mark { background: #F00000; color: #fff; font-family: Poppins, sans-serif; font-weight: 700; padding: 6px 12px; border-radius: 4px; font-size: 20px; }
    .form-group { display: flex; flex-direction: column; gap: 6px; margin-bottom: 14px; }
    label { font-size: 13px; font-weight: 600; color: #374151; }
    input { padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; }
    button { width: 100%; background: #F00000; color: #fff; border: none; border-radius: 6px; padding: 11px; font-size: 15px; font-weight: 700; cursor: pointer; }
    .err { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 12px; font-size: 13px; font-weight: 600; }
    .ok { background: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; margin-bottom: 12px; font-size: 13px; font-weight: 600; }
  </style>
</head>
<body>
  <div class="login-card">
    <div class="brand">
      <span class="mark">abp</span>
      <div>
        <div style="font-size:18px;font-weight:700;">CMS Admin Login</div>
        <div style="font-size:12px;color:#6b7280;">CodeIgniter 4 + MySQL</div>
      </div>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="err"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('success')): ?>
      <div class="ok"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <form action="/admin/login" method="post">
      <?= csrf_field() ?>
      <div class="form-group">
        <label for="email">ईमेल</label>
        <input id="email" type="email" name="email" value="<?= esc(old('email') ?: 'admin@abplive.com') ?>" required />
      </div>
      <div class="form-group">
        <label for="password">पासवर्ड</label>
        <input id="password" type="password" name="password" placeholder="••••••••" required />
      </div>
      <button type="submit">लॉगिन करें</button>
    </form>

    <div style="margin-top:14px;font-size:12px;color:#6b7280;text-align:center;">
      Default: <code>admin@abplive.com</code> / <code>admin123</code> · <a href="/" style="color:#F00000;font-weight:600;">लाइव साइट ↗</a>
    </div>
  </div>
</body>
</html>
