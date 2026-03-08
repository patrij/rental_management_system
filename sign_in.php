<?php
require_once "includes/session_helper.php";
if (isset($_SESSION['role'])) {
    header("Location: " . ($_SESSION['role'] === 'admin' ? 'admin_dashboard.php' : 'user_dashboard.php'));
    exit();
}
$csrf = getCSRFToken();
$mode = basename($_SERVER['PHP_SELF']) === 'sign_up.php' ? 'signup' : 'login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $mode === 'signup' ? 'Create Account' : 'Sign In' ?> — Zakay</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="Css/zakay-core.css">
  <style>
    body { background: var(--gray-50); min-height: 100vh; display: flex; flex-direction: column; }

    .auth-layout {
      flex: 1; display: grid; grid-template-columns: 1fr 1fr;
      min-height: 100vh;
    }

    /* Left panel — black brand side */
    .auth-brand {
      background: var(--black); color: var(--white);
      display: flex; flex-direction: column; justify-content: space-between;
      padding: clamp(40px,5vw,64px);
      position: relative; overflow: hidden;
    }
    .auth-brand::before {
      content: '';
      position: absolute; inset: 0;
      background-image: linear-gradient(rgba(255,255,255,.03) 1px, transparent 1px),
                        linear-gradient(90deg, rgba(255,255,255,.03) 1px, transparent 1px);
      background-size: 48px 48px;
    }
    .auth-brand-top { position: relative; z-index: 1; }
    .auth-logo { font-size: 1.6rem; font-weight: 800; letter-spacing: -.04em; }
    .auth-brand-mid {
      position: relative; z-index: 1;
    }
    .auth-brand-title { font-size: clamp(2.4rem,4vw,3.6rem); font-weight: 800; letter-spacing: -.04em; line-height: 1.05; margin-bottom: 16px; }
    .auth-brand-title em { font-style: italic; font-weight: 300; opacity: .7; }
    .auth-brand-sub { font-size: var(--body); color: rgba(255,255,255,.45); line-height: 1.7; max-width: 360px; }
    .auth-brand-stats { display: flex; gap: 32px; position: relative; z-index: 1; }
    .auth-stat-val { font-size: 1.4rem; font-weight: 800; letter-spacing: -.04em; }
    .auth-stat-key { font-size: var(--micro); text-transform: uppercase; letter-spacing: .1em; color: rgba(255,255,255,.4); margin-top: 3px; }

    /* Right panel — form side */
    .auth-form-panel {
      display: flex; flex-direction: column; justify-content: center;
      padding: clamp(40px,5vw,64px); background: var(--white);
      overflow-y: auto;
    }
    .auth-form-inner { max-width: 400px; width: 100%; margin: 0 auto; }
    .auth-form-title { font-size: var(--h3); font-weight: 800; letter-spacing: -.03em; margin-bottom: 6px; }
    .auth-form-sub { font-size: var(--body); color: var(--text-muted); margin-bottom: 32px; }

    /* OAuth buttons */
    .oauth-btns { display: flex; gap: 10px; margin-bottom: 24px; }
    .oauth-btn {
      flex: 1; padding: 11px 16px; background: var(--white);
      border: 1.5px solid var(--border); border-radius: var(--r-sm);
      display: flex; align-items: center; justify-content: center; gap: 8px;
      font-family: var(--font); font-size: var(--small); font-weight: 600; color: var(--text);
      cursor: pointer; transition: all var(--t-fast);
    }
    .oauth-btn:hover { background: var(--gray-50); border-color: var(--gray-300); }
    .oauth-btn img { width: 18px; height: 18px; }

    .auth-divider {
      display: flex; align-items: center; gap: 12px;
      font-size: var(--micro); color: var(--text-muted); text-transform: uppercase; letter-spacing: .08em;
      margin-bottom: 24px;
    }
    .auth-divider::before, .auth-divider::after { content: ''; flex: 1; height: 1px; background: var(--border); }

    .auth-form { display: flex; flex-direction: column; gap: 18px; }
    .form-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

    .input-pw-wrap { position: relative; }
    .input-pw-wrap .input { padding-right: 44px; }
    .pw-toggle {
      position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
      background: none; border: none; cursor: pointer;
      color: var(--text-muted); font-size: .85rem; padding: 4px;
    }
    .pw-toggle:hover { color: var(--text); }

    .checkbox-row { display: flex; align-items: flex-start; gap: 10px; }
    .checkbox-row input[type=checkbox] { width: 16px; height: 16px; margin-top: 2px; accent-color: var(--black); flex-shrink: 0; cursor: pointer; }
    .checkbox-row label { font-size: var(--small); color: var(--text-muted); cursor: pointer; line-height: 1.5; }
    .checkbox-row a { color: var(--text); text-decoration: underline; }

    .auth-submit {
      width: 100%; padding: 14px;
      background: var(--black); color: var(--white);
      border: none; border-radius: var(--r-sm);
      font-family: var(--font); font-size: var(--body); font-weight: 700;
      cursor: pointer; transition: all var(--t-base);
      display: flex; align-items: center; justify-content: center; gap: 8px;
    }
    .auth-submit:hover { background: var(--gray-700); transform: translateY(-1px); box-shadow: 0 6px 20px rgba(0,0,0,.2); }
    .auth-submit:active { transform: translateY(0); }

    .auth-switch { text-align: center; font-size: var(--small); color: var(--text-muted); margin-top: 20px; }
    .auth-switch a { color: var(--text); font-weight: 600; text-decoration: underline; }

    .auth-top-nav { padding: 16px var(--pad-x); border-bottom: 1px solid var(--border); background: var(--white); display: none; align-items: center; justify-content: space-between; }
    .auth-top-nav .nav-brand { font-size: 1.3rem; font-weight: 800; letter-spacing: -.04em; }

    @media(max-width: 768px) {
      .auth-layout { grid-template-columns: 1fr; }
      .auth-brand { display: none; }
      .auth-top-nav { display: flex; }
      .auth-form-panel { min-height: calc(100vh - 57px); }
    }
  </style>
</head>
<body>

<div class="auth-top-nav">
  <a href="index.php" class="nav-brand">Zakay</a>
  <a href="index.php" class="btn btn-ghost btn-sm">← Home</a>
</div>

<div class="auth-layout">

  <!-- Brand side -->
  <div class="auth-brand">
    <div class="auth-brand-top">
      <a href="index.php" class="auth-logo">Zakay</a>
    </div>
    <div class="auth-brand-mid">
      <h2 class="auth-brand-title">
        <?php if($mode === 'signup'): ?>
        Join the<br>community.
        <?php else: ?>
        Welcome<br><em>back.</em>
        <?php endif; ?>
      </h2>
      <p class="auth-brand-sub">
        <?php if($mode === 'signup'): ?>
        Have a car or motorcycle? Earn as a host. Looking for a ride? Browse locally-owned vehicles near you.
        <?php else: ?>
        The best local rental services in Albay. Log in to browse, book, and manage your vehicles.
        <?php endif; ?>
      </p>
    </div>
    <div class="auth-brand-stats">
      <div><div class="auth-stat-val">500+</div><div class="auth-stat-key">Active hosts</div></div>
      <div><div class="auth-stat-val">14k</div><div class="auth-stat-key">Happy renters</div></div>
      <div><div class="auth-stat-val">4.9★</div><div class="auth-stat-key">Avg rating</div></div>
    </div>
  </div>

  <!-- Form side -->
  <div class="auth-form-panel">
    <div class="auth-form-inner">
      <h2 class="auth-form-title"><?= $mode === 'signup' ? 'Create your account' : 'Sign in to Zakay' ?></h2>
      <p class="auth-form-sub"><?= $mode === 'signup' ? 'Join over 500+ customers around Albay.' : 'Enter your credentials to continue.' ?></p>

      <!-- OAuth -->
      <div class="oauth-btns">
        <button class="oauth-btn" type="button">
          <svg width="18" height="18" viewBox="0 0 18 18"><path d="M17.64 9.2c0-.637-.057-1.251-.164-1.84H9v3.481h4.844a4.14 4.14 0 0 1-1.796 2.716v2.259h2.908c1.702-1.567 2.684-3.875 2.684-6.615z" fill="#4285F4"/><path d="M9 18c2.43 0 4.467-.806 5.956-2.18l-2.908-2.259c-.806.54-1.837.86-3.048.86-2.344 0-4.328-1.584-5.036-3.711H.957v2.332A8.997 8.997 0 0 0 9 18z" fill="#34A853"/><path d="M3.964 10.71A5.41 5.41 0 0 1 3.682 9c0-.593.102-1.17.282-1.71V4.958H.957A8.996 8.996 0 0 0 0 9c0 1.452.348 2.827.957 4.042l3.007-2.332z" fill="#FBBC05"/><path d="M9 3.58c1.321 0 2.508.454 3.44 1.345l2.582-2.58C13.463.891 11.426 0 9 0A8.997 8.997 0 0 0 .957 4.958L3.964 7.29C4.672 5.163 6.656 3.58 9 3.58z" fill="#EA4335"/></svg>
          Google
        </button>
        <button class="oauth-btn" type="button">
          <svg width="18" height="18" viewBox="0 0 18 18"><path d="M18 9a9 9 0 1 0-10.406 8.892v-6.29H5.253V9h2.341V7.014c0-2.31 1.376-3.586 3.481-3.586.694 0 1.42.052 2.113.156v2.296H12.05c-1.173 0-1.539.728-1.539 1.475V9h2.618l-.418 2.602H10.51v6.29A9.003 9.003 0 0 0 18 9z" fill="#1877F2"/></svg>
          Facebook
        </button>
      </div>

      <div class="auth-divider">or continue with email</div>

      <form class="auth-form" action="login_process.php" method="POST" id="authForm">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

        <?php if($mode === 'signup'): ?>
        <div class="field">
          <label class="label" for="name">Full Name</label>
          <input class="input" type="text" id="name" name="name" placeholder="Juan dela Cruz" required autocomplete="name">
        </div>
        <?php endif; ?>

        <div class="field">
          <label class="label" for="email">Email address</label>
          <input class="input" type="email" id="email" name="email" placeholder="you@email.com" required autocomplete="email">
        </div>

        <div class="field">
          <label class="label" for="password">Password</label>
          <div class="input-pw-wrap">
            <input class="input" type="password" id="password" name="password" placeholder="<?= $mode === 'signup' ? 'Min. 8 characters' : 'Your password' ?>" required autocomplete="<?= $mode === 'signup' ? 'new-password' : 'current-password' ?>">
            <button type="button" class="pw-toggle" onclick="togglePw(this)" aria-label="Toggle password">
              <i class="fas fa-eye"></i>
            </button>
          </div>
        </div>

        <?php if($mode === 'signup'): ?>
        <div class="checkbox-row">
          <input type="checkbox" id="terms" name="terms" required>
          <label for="terms">I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a></label>
        </div>
        <?php else: ?>
        <div class="flex-between">
          <div class="checkbox-row">
            <input type="checkbox" id="remember" name="remember">
            <label for="remember">Remember me</label>
          </div>
          <a href="forgot_password.php" style="font-size:var(--small);font-weight:600;color:var(--text)">Forgot password?</a>
        </div>
        <?php endif; ?>

        <button type="submit" name="<?= $mode ?>" class="auth-submit">
          <?= $mode === 'signup' ? 'Create Account' : 'Sign In' ?>
          <i class="fas fa-arrow-right"></i>
        </button>
      </form>

      <p class="auth-switch">
        <?php if($mode === 'signup'): ?>
        Already have an account? <a href="sign_in.php">Sign in</a>
        <?php else: ?>
        Don't have an account? <a href="sign_up.php">Create one</a>
        <?php endif; ?>
      </p>
    </div>
  </div>
</div>

<script>
function togglePw(btn) {
  const input = btn.closest('.input-pw-wrap').querySelector('input');
  const isText = input.type === 'text';
  input.type = isText ? 'password' : 'text';
  btn.querySelector('i').className = isText ? 'fas fa-eye' : 'fas fa-eye-slash';
}
</script>
</body>
</html>
