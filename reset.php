<?php
require_once "db_connection/db.php";
require_once "includes/session_helper.php";
$con = dbConnect();

$selector = trim($_GET['selector'] ?? '');
$verifier = trim($_GET['verifier'] ?? '');

$error = '';
$success = false;

// ── VALIDATE TOKEN ───────────────────────────────────────────
if (!$selector || !$verifier) {
    $error = 'Invalid or missing reset link. Please request a new one.';
} else {
    $stmt = $con->prepare(
        "SELECT * FROM password_resets
         WHERE selector = ?
           AND expires_at > NOW()
           AND used = 0
         LIMIT 1"
    );
    $stmt->execute([$selector]);
    $reset = $stmt->fetch();

    if (!$reset) {
        $error = 'This link has expired or already been used. Please request a new one.';
    } elseif (!password_verify($verifier, $reset['token_hash'])) {
        $error = 'Invalid reset link. Please request a new one.';
    }
}

// ── PROCESS NEW PASSWORD ─────────────────────────────────────
if (!$error && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Protection
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }

    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $con->prepare("UPDATE users SET password = ? WHERE id = ?")
            ->execute([$hash, $reset['user_id']]);

        $con->prepare("UPDATE password_resets SET used = 1 WHERE id = ?")
            ->execute([$reset['id']]);

        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= $success ? 'Password Updated' : 'Set New Password' ?> — Zakay
    </title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="Css/zakay-core.css">
    <style>
        body {
            min-height: 100vh;
            background: var(--gray-50);
            display: flex;
            flex-direction: column;
        }

        .top-bar {
            height: var(--nav-h);
            background: var(--white);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            padding: 0 var(--pad-x);
            justify-content: space-between;
        }

        .top-bar-brand {
            font-size: 1.3rem;
            font-weight: 800;
            letter-spacing: -.04em;
            color: var(--black);
        }

        /* Split */
        .split {
            flex: 1;
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: calc(100vh - var(--nav-h));
        }

        .split-left {
            background: var(--black);
            color: var(--white);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: clamp(40px, 6vw, 80px);
            position: relative;
            overflow: hidden;
        }

        .split-left::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 255, 255, .03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, .03) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        .sl-icon {
            width: 52px;
            height: 52px;
            background: rgba(255, 255, 255, .08);
            border: 1px solid rgba(255, 255, 255, .1);
            border-radius: var(--r-md);
            display: grid;
            place-items: center;
            font-size: 1.3rem;
            color: var(--white);
            margin-bottom: 24px;
            position: relative;
            z-index: 1;
        }

        .sl-tag {
            font-size: var(--micro);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .12em;
            color: rgba(255, 255, 255, .3);
            margin-bottom: 12px;
            position: relative;
            z-index: 1;
        }

        .sl-title {
            font-size: var(--h2);
            font-weight: 800;
            letter-spacing: -.04em;
            line-height: 1.05;
            margin-bottom: 14px;
            position: relative;
            z-index: 1;
        }

        .sl-title em {
            font-style: italic;
            font-weight: 300;
        }

        .sl-sub {
            font-size: var(--body);
            color: rgba(255, 255, 255, .4);
            line-height: 1.7;
            max-width: 340px;
            position: relative;
            z-index: 1;
        }

        /* Password requirements */
        .req-list {
            margin-top: 28px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            position: relative;
            z-index: 1;
        }

        .req-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: var(--small);
            color: rgba(255, 255, 255, .4);
        }

        .req-item .ri {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .06);
            border: 1px solid rgba(255, 255, 255, .1);
            display: grid;
            place-items: center;
            font-size: .6rem;
            flex-shrink: 0;
        }

        .req-item.met {
            color: rgba(255, 255, 255, .75);
        }

        .req-item.met .ri {
            background: rgba(74, 222, 128, .2);
            border-color: rgba(74, 222, 128, .4);
            color: #4ade80;
        }

        /* Right */
        .split-right {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: clamp(32px, 5vw, 64px) var(--pad-x);
            background: var(--white);
        }

        .form-box {
            width: 100%;
            max-width: 400px;
        }

        .form-title {
            font-size: var(--h3);
            font-weight: 800;
            letter-spacing: -.03em;
            margin-bottom: 8px;
        }

        .form-sub {
            font-size: var(--body);
            color: var(--text-muted);
            margin-bottom: 28px;
            line-height: 1.6;
        }

        .form-stack {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* Password toggle */
        .pw-wrap {
            position: relative;
        }

        .pw-wrap .input {
            padding-right: 44px;
        }

        .pw-eye {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: .85rem;
            cursor: pointer;
            border: none;
            background: none;
            padding: 4px;
            transition: color var(--t-fast);
        }

        .pw-eye:hover {
            color: var(--text);
        }

        /* Strength bar */
        .strength-bar {
            height: 3px;
            border-radius: 3px;
            background: var(--gray-200);
            margin-top: 6px;
            overflow: hidden;
        }

        .strength-fill {
            height: 100%;
            border-radius: 3px;
            width: 0;
            transition: width .3s, background .3s;
        }

        /* Error card */
        .error-card {
            background: #fef2f2;
            border: 1.5px solid #fca5a5;
            border-radius: var(--r-lg);
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 12px;
        }

        .error-card i {
            font-size: 1.8rem;
            color: #dc2626;
        }

        .error-card h3 {
            font-size: var(--body-lg);
            font-weight: 700;
            color: #dc2626;
            margin: 0;
        }

        .error-card p {
            font-size: var(--small);
            color: #991b1b;
            margin: 0;
            line-height: 1.6;
        }

        /* Success card */
        .success-card {
            text-align: center;
        }

        .success-icon {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: #f0faf5;
            border: 2px solid #c3e8d5;
            display: grid;
            place-items: center;
            margin: 0 auto 20px;
            font-size: 1.6rem;
            color: #1a7a4a;
            animation: popIn .4s var(--ease) both;
        }

        @keyframes popIn {
            from {
                transform: scale(.5);
                opacity: 0
            }

            to {
                transform: scale(1);
                opacity: 1
            }
        }

        .success-title {
            font-size: var(--h3);
            font-weight: 800;
            letter-spacing: -.03em;
            margin-bottom: 10px;
        }

        .success-text {
            font-size: var(--body);
            color: var(--text-muted);
            line-height: 1.7;
            margin-bottom: 24px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .split {
                grid-template-columns: 1fr;
                min-height: auto;
            }

            .split-left {
                display: none;
            }

            .split-right {
                padding: 40px var(--pad-x);
                min-height: calc(100vh - var(--nav-h));
            }
        }
    </style>
</head>

<body>

    <div class="top-bar">
        <a href="index.php" class="top-bar-brand">Zakay</a>
        <a href="sign_in.php" class="btn btn-ghost btn-sm">
            <i class="fas fa-arrow-left"></i> Sign In
        </a>
    </div>

    <div class="split">

        <!-- LEFT PANEL -->
        <div class="split-left">
            <div class="sl-icon"><i class="fas fa-key"></i></div>
            <div class="sl-tag">Set New Password</div>
            <h2 class="sl-title">Choose a<br><em>strong</em> password.</h2>
            <p class="sl-sub">Your new password must be different from your previous one and meet the requirements.</p>
            <div class="req-list" id="reqList">
                <div class="req-item" id="req-len">
                    <div class="ri"><i class="fas fa-check"></i></div>At least 8 characters
                </div>
                <div class="req-item" id="req-upper">
                    <div class="ri"><i class="fas fa-check"></i></div>One uppercase letter
                </div>
                <div class="req-item" id="req-num">
                    <div class="ri"><i class="fas fa-check"></i></div>One number
                </div>
                <div class="req-item" id="req-match">
                    <div class="ri"><i class="fas fa-check"></i></div>Passwords match
                </div>
            </div>
        </div>

        <!-- RIGHT PANEL -->
        <div class="split-right">
            <div class="form-box">

                <?php if ($success): ?>
                    <!-- SUCCESS -->
                    <div class="success-card anim-fade-up">
                        <div class="success-icon"><i class="fas fa-check"></i></div>
                        <h2 class="success-title">Password updated!</h2>
                        <p class="success-text">Your password has been changed successfully. You can now sign in with your
                            new password.</p>
                        <a href="sign_in.php" class="btn btn-primary btn-lg" style="width:100%;justify-content:center">
                            <i class="fas fa-right-to-bracket"></i> Sign In Now
                        </a>
                    </div>

                <?php elseif ($error): ?>
                    <!-- ERROR / EXPIRED -->
                    <div class="error-card anim-fade-up">
                        <i class="fas fa-circle-exclamation"></i>
                        <h3>Link Invalid or Expired</h3>
                        <p>
                            <?= htmlspecialchars($error) ?>
                        </p>
                    </div>
                    <div style="margin-top:20px;display:flex;flex-direction:column;gap:10px">
                        <a href="forgot_password.php" class="btn btn-primary" style="justify-content:center">
                            <i class="fas fa-rotate-right"></i> Request a New Link
                        </a>
                        <a href="sign_in.php" class="btn btn-ghost" style="justify-content:center">
                            Back to Sign In
                        </a>
                    </div>

                <?php else: ?>
                    <!-- FORM -->
                    <h2 class="form-title anim-fade-up">Set new password</h2>
                    <p class="form-sub anim-fade-up anim-delay-1">
                        Create a strong password for your Zakay account.
                    </p>

                    <?php if (isset($_POST['password']) && $error): ?>
                        <div
                            style="background:#fef2f2;border:1.5px solid #fca5a5;border-radius:var(--r-sm);padding:12px 16px;font-size:var(--small);color:#dc2626;font-weight:600;display:flex;align-items:center;gap:8px;margin-bottom:16px">
                            <i class="fas fa-circle-exclamation"></i>
                            <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" class="form-stack anim-fade-up anim-delay-2" id="resetForm">
                        <input type="hidden" name="csrf_token" value="<?= getCSRFToken() ?>">
                        <div class="field">
                            <label class="label-upper" for="pw1">New Password</label>
                            <div class="pw-wrap">
                                <input class="input" type="password" id="pw1" name="password"
                                    placeholder="At least 8 characters" required minlength="8" oninput="checkStrength()">
                                <button type="button" class="pw-eye" onclick="togglePw('pw1',this)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="strength-bar">
                                <div class="strength-fill" id="strengthFill"></div>
                            </div>
                        </div>

                        <div class="field">
                            <label class="label-upper" for="pw2">Confirm Password</label>
                            <div class="pw-wrap">
                                <input class="input" type="password" id="pw2" name="confirm_password"
                                    placeholder="Repeat new password" required oninput="checkStrength()">
                                <button type="button" class="pw-eye" onclick="togglePw('pw2',this)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg"
                            style="width:100%;justify-content:center;margin-top:4px" id="submitBtn">
                            <i class="fas fa-lock"></i> Update Password
                        </button>
                    </form>

                <?php endif; ?>
            </div>
        </div>

    </div>

    <script>
        function togglePw(id, btn) {
            const inp = document.getElementById(id);
            const show = inp.type === 'password';
            inp.type = show ? 'text' : 'password';
            btn.querySelector('i').className = 'fas ' + (show ? 'fa-eye-slash' : 'fa-eye');
        }

        function setReq(id, met) {
            const el = document.getElementById(id);
            if (!el) return;
            el.classList.toggle('met', met);
        }

        function checkStrength() {
            const pw = document.getElementById('pw1')?.value || '';
            const pw2 = document.getElementById('pw2')?.value || '';

            const lenOk = pw.length >= 8;
            const upperOk = /[A-Z]/.test(pw);
            const numOk = /[0-9]/.test(pw);
            const matchOk = pw.length > 0 && pw === pw2;

            setReq('req-len', lenOk);
            setReq('req-upper', upperOk);
            setReq('req-num', numOk);
            setReq('req-match', matchOk);

            // Strength bar
            const score = [lenOk, upperOk, numOk, pw.length >= 12].filter(Boolean).length;
            const fill = document.getElementById('strengthFill');
            if (fill) {
                const widths = ['0%', '30%', '55%', '80%', '100%'];
                const colors = ['transparent', '#dc2626', '#f59e0b', '#3b82f6', '#22c55e'];
                fill.style.width = widths[score];
                fill.style.background = colors[score];
            }
        }
    </script>
</body>

</html>