<?php
// Redirect logged-in users away
if (session_status() === PHP_SESSION_NONE)
    session_start();
if (!empty($_SESSION['user_id'])) {
    header("Location: user_dashboard.php");
    exit;
}

$sent = isset($_GET['sent']); // Show success state after form submit
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= $sent ? 'Check Your Email' : 'Forgot Password' ?> — Zakay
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

        /* ── TOP BAR ─────────────────────────────────────── */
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

        /* ── SPLIT LAYOUT ────────────────────────────────── */
        .split {
            flex: 1;
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: calc(100vh - var(--nav-h));
        }

        /* Left — black brand panel */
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
            width: 56px;
            height: 56px;
            background: rgba(255, 255, 255, .08);
            border: 1px solid rgba(255, 255, 255, .1);
            border-radius: var(--r-md);
            display: grid;
            place-items: center;
            font-size: 1.4rem;
            color: var(--white);
            margin-bottom: 28px;
            position: relative;
            z-index: 1;
        }

        .sl-tag {
            font-size: var(--micro);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .12em;
            color: rgba(255, 255, 255, .3);
            margin-bottom: 14px;
            position: relative;
            z-index: 1;
        }

        .sl-title {
            font-size: var(--h2);
            font-weight: 800;
            letter-spacing: -.04em;
            line-height: 1.05;
            margin-bottom: 16px;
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
            max-width: 360px;
            position: relative;
            z-index: 1;
        }

        .sl-steps {
            margin-top: 36px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            position: relative;
            z-index: 1;
        }

        .sl-step {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .sl-step-num {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .1);
            border: 1px solid rgba(255, 255, 255, .15);
            display: grid;
            place-items: center;
            font-size: var(--micro);
            font-weight: 800;
            color: rgba(255, 255, 255, .6);
            flex-shrink: 0;
            margin-top: 1px;
        }

        .sl-step-text {
            font-size: var(--small);
            color: rgba(255, 255, 255, .45);
            line-height: 1.6;
        }

        /* Right — form panel */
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
            margin-bottom: 32px;
            line-height: 1.6;
        }

        .form-stack {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* ── SUCCESS STATE ────────────────────────────────── */
        .success-box {
            text-align: center;
            padding: 8px 0;
        }

        .success-icon-wrap {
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
                transform: scale(0.5);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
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
            max-width: 340px;
            margin: 0 auto 28px;
        }

        .success-steps {
            background: var(--gray-50);
            border: 1.5px solid var(--border);
            border-radius: var(--r-lg);
            padding: 18px 20px;
            text-align: left;
            margin-bottom: 24px;
        }

        .ss-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: var(--small);
            color: var(--text-muted);
            padding: 6px 0;
            border-bottom: 1px solid var(--border);
            line-height: 1.5;
        }

        .ss-item:last-child {
            border-bottom: none;
        }

        .ss-item i {
            color: var(--black);
            margin-top: 2px;
            font-size: .8rem;
            flex-shrink: 0;
        }

        /* ── BACK LINK ────────────────────────────────────── */
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: var(--small);
            font-weight: 600;
            color: var(--text-muted);
            margin-top: 20px;
            transition: color var(--t-fast);
        }

        .back-link:hover {
            color: var(--black);
        }

        /* ── RESPONSIVE ───────────────────────────────────── */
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

    <!-- TOP BAR -->
    <div class="top-bar">
        <a href="index.php" class="top-bar-brand">Zakay</a>
        <a href="sign_in.php" class="btn btn-ghost btn-sm">
            <i class="fas fa-arrow-left"></i> Back to Sign In
        </a>
    </div>

    <div class="split">

        <!-- LEFT PANEL -->
        <div class="split-left">
            <div class="sl-icon"><i class="fas fa-lock-open"></i></div>
            <div class="sl-tag">Account Recovery</div>
            <h2 class="sl-title">Forgot your<br><em>password?</em></h2>
            <p class="sl-sub">No worries. Enter your email and we'll send you a secure link to create a new one.</p>
            <div class="sl-steps">
                <div class="sl-step">
                    <div class="sl-step-num">1</div>
                    <div class="sl-step-text">Enter the email linked to your Zakay account.</div>
                </div>
                <div class="sl-step">
                    <div class="sl-step-num">2</div>
                    <div class="sl-step-text">Check your inbox for a password reset link (valid 15 min).</div>
                </div>
                <div class="sl-step">
                    <div class="sl-step-num">3</div>
                    <div class="sl-step-text">Click the link and choose a new secure password.</div>
                </div>
            </div>
        </div>

        <!-- RIGHT PANEL -->
        <div class="split-right">
            <div class="form-box">

                <?php if ($sent): ?>
                    <!-- ── SUCCESS STATE ─────────────────────────── -->
                    <div class="success-box anim-fade-up">
                        <div class="success-icon-wrap"><i class="fas fa-envelope-circle-check"></i></div>
                        <h2 class="success-title">Check your inbox</h2>
                        <p class="success-text">
                            If a Zakay account exists for that address, we've sent a password reset link.
                            It expires in <strong>15 minutes</strong>.
                        </p>
                        <div class="success-steps">
                            <div class="ss-item">
                                <i class="fas fa-inbox"></i>
                                Check your <strong>Primary</strong> inbox first
                            </div>
                            <div class="ss-item">
                                <i class="fas fa-folder"></i>
                                Also check <strong>Spam / Junk</strong> if it's not there
                            </div>
                            <div class="ss-item">
                                <i class="fas fa-clock"></i>
                                Link expires in <strong>15 minutes</strong> — request a new one if needed
                            </div>
                        </div>
                        <a href="forgot_password.php" class="btn btn-outline" style="width:100%;justify-content:center">
                            <i class="fas fa-rotate-right"></i> Send Another Link
                        </a>
                    </div>

                <?php else: ?>
                    <!-- ── REQUEST FORM ──────────────────────────── -->
                    <h2 class="form-title anim-fade-up">Reset password</h2>
                    <p class="form-sub anim-fade-up anim-delay-1">
                        Enter your account email and we'll send you a secure reset link.
                    </p>

                    <form method="POST" action="CRUD/update.php" class="form-stack anim-fade-up anim-delay-2">
                        <div class="field">
                            <label class="label-upper" for="emailInput">Email Address</label>
                            <div class="input-group">
                                <i class="fas fa-envelope input-icon"></i>
                                <input class="input" type="email" id="emailInput" name="email" placeholder="you@example.com"
                                    required autofocus>
                            </div>
                        </div>

                        <button type="submit" name="changepd" class="btn btn-primary btn-lg"
                            style="width:100%;justify-content:center;margin-top:4px">
                            Send Reset Link <i class="fas fa-arrow-right"></i>
                        </button>
                    </form>

                    <a href="sign_in.php" class="back-link">
                        <i class="fas fa-arrow-left"></i> Back to Sign In
                    </a>

                <?php endif; ?>
            </div>
        </div>

    </div><!-- /split -->

</body>

</html>