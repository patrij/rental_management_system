<?php
require_once "includes/session_helper.php";
checkAuth();
if ($_SESSION['role'] !== 'client') {
    header("Location: sign_in.php");
    exit();
}

require_once "includes/db.php";
$con = dbConnect();

$user_id = $_SESSION['user_id'];

// Fetch full user row (includes new v2 columns if present)
$uStmt = $con->prepare("SELECT * FROM users WHERE id = ?");
$uStmt->execute([$user_id]);
$user = $uStmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    session_destroy();
    header("Location: sign_in.php");
    exit();
}

// Booking stats for this user
$bStats = $con->prepare(
    "SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN status='Completed' THEN 1 ELSE 0 END) AS completed,
        SUM(CASE WHEN status='Pending'   THEN 1 ELSE 0 END) AS pending,
        COALESCE(SUM(CASE WHEN status IN ('Confirmed','Completed') THEN total_amount ELSE 0 END),0) AS spent
     FROM bookings WHERE user_id = ?"
);
$bStats->execute([$user_id]);
$stats = $bStats->fetch(PDO::FETCH_ASSOC);

// Recent bookings
$recStmt = $con->prepare(
    "SELECT b.*, m.name AS vehicle_name
     FROM bookings b
     JOIN motorcycle m ON m.id = b.motorcycle_id
     WHERE b.user_id = ?
     ORDER BY b.created_at DESC LIMIT 5"
);
$recStmt->execute([$user_id]);
$recentBookings = $recStmt->fetchAll(PDO::FETCH_ASSOC);

// Handle profile update
$flashMsg = '';
$flashType = 'success';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {

    // CSRF Protection
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }

    // ── UPDATE PROFILE ────────────────────────────
    if ($_POST['action'] === 'update_profile') {
        $fullName = trim($_POST['full_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $bio = trim($_POST['host_bio'] ?? '');

        // Only update columns that exist — safe fallback
        try {
            $con->prepare(
                "UPDATE users SET full_name=?, phone=?, host_bio=? WHERE id=?"
            )->execute([$fullName ?: null, $phone ?: null, $bio ?: null, $user_id]);

            // Refresh user row
            $uStmt->execute([$user_id]);
            $user = $uStmt->fetch(PDO::FETCH_ASSOC);
            $flashMsg = 'Profile updated successfully.';
        } catch (\Throwable $e) {
            $flashMsg = 'Could not update profile. Make sure the database patch has been applied.';
            $flashType = 'error';
        }
    }

    // ── CHANGE PASSWORD ───────────────────────────
    if ($_POST['action'] === 'change_password') {
        $current = $_POST['current_password'] ?? '';
        $newPw = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if (strlen($newPw) < 8) {
            $flashMsg = 'New password must be at least 8 characters.';
            $flashType = 'error';
        } elseif ($newPw !== $confirm) {
            $flashMsg = 'Passwords do not match.';
            $flashType = 'error';
        } elseif (!password_verify($current, $user['password'])) {
            $flashMsg = 'Current password is incorrect.';
            $flashType = 'error';
        } else {
            $hash = password_hash($newPw, PASSWORD_BCRYPT);
            $con->prepare("UPDATE users SET password=? WHERE id=?")->execute([$hash, $user_id]);
            $flashMsg = 'Password changed successfully.';
        }
    }
}

// Display values
$username = htmlspecialchars($user['username'] ?? '');
$email = htmlspecialchars($user['email'] ?? '');
$fullName = htmlspecialchars($user['full_name'] ?? '');
$phone = htmlspecialchars($user['phone'] ?? '');
$bio = htmlspecialchars($user['host_bio'] ?? '');
$joined = !empty($user['created_at']) ? date('F j, Y', strtotime($user['created_at'])) : '—';
$initial = strtoupper(substr($username ?: $email, 0, 1));
$csrf = getCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Profile — Zakay</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="Css/zakay-core.css">
  <style>
    body { background: var(--gray-50); }

    /* ── NAV (matches user_dashboard) ──────────────────── */
    .dash-nav {
      position: sticky; top: 0; z-index: 200;
      height: var(--nav-h); background: var(--white);
      border-bottom: 1px solid var(--border);
      display: flex; align-items: center; padding: 0 var(--pad-x);
    }
    .dash-nav-brand {
      font-size: 1.3rem; font-weight: 800; letter-spacing: -.04em;
      color: var(--black); flex-shrink: 0; margin-right: 20px;
    }
    .dash-nav-links { display: flex; gap: 2px; }
    .dash-nav-link  {
      padding: 7px 12px; border-radius: var(--r-sm);
      font-size: var(--small); font-weight: 500; color: var(--text-muted);
      transition: all var(--t-fast);
    }
    .dash-nav-link:hover, .dash-nav-link.active { background: var(--gray-100); color: var(--text); }
    .dash-nav-right { margin-left: auto; display: flex; align-items: center; gap: 8px; flex-shrink: 0; }
    .user-chip {
      display: flex; align-items: center; gap: 8px;
      padding: 5px 12px 5px 5px;
      border: 1.5px solid var(--border); border-radius: var(--r-pill);
      background: var(--white); cursor: pointer; transition: border-color var(--t-fast);
      text-decoration: none; color: inherit;
    }
    .user-chip:hover { border-color: var(--gray-300); }
    .user-chip-av {
      width: 28px; height: 28px; border-radius: 50%; background: var(--black);
      color: var(--white); display: grid; place-items: center;
      font-size: var(--micro); font-weight: 800; flex-shrink: 0;
    }
    .user-chip-name { font-size: var(--small); font-weight: 600; }
    .nav-ham {
      display: none; width: 38px; height: 38px; border-radius: var(--r-sm);
      align-items: center; justify-content: center; background: var(--gray-100);
      border: 1px solid var(--border); color: var(--text); font-size: 1rem;
      cursor: pointer; flex-shrink: 0; margin-left: auto;
    }

    /* ── PROFILE HERO STRIP ─────────────────────────────── */
    .profile-hero {
      background: var(--black); color: var(--white);
      padding: clamp(32px,5vw,56px) var(--pad-x);
      position: relative; overflow: hidden;
    }
    .profile-hero::before {
      content: ''; position: absolute; inset: 0;
      background-image:
        linear-gradient(rgba(255,255,255,.025) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,.025) 1px, transparent 1px);
      background-size: 44px 44px;
    }
    .profile-hero-inner {
      max-width: var(--max-w); margin: 0 auto;
      display: flex; align-items: center; gap: 24px;
      position: relative; z-index: 1; flex-wrap: wrap;
    }
    .profile-hero-av {
      width: 72px; height: 72px; border-radius: 50%;
      background: rgba(255,255,255,.1); border: 2px solid rgba(255,255,255,.15);
      display: grid; place-items: center;
      font-size: 1.8rem; font-weight: 800; color: var(--white); flex-shrink: 0;
    }
    .profile-hero-info { flex: 1; min-width: 0; }
    .profile-hero-name { font-size: var(--h3); font-weight: 800; letter-spacing: -.03em; line-height: 1.1; }
    .profile-hero-email { font-size: var(--small); color: rgba(255,255,255,.45); margin-top: 4px; }
    .profile-hero-joined { font-size: var(--micro); color: rgba(255,255,255,.3); margin-top: 6px; display: flex; align-items: center; gap: 6px; }

    /* Stats strip */
    .profile-stats {
      display: flex; gap: 0;
      background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.08);
      border-radius: var(--r-md); overflow: hidden; margin-left: auto; flex-shrink: 0;
    }
    .ps-item {
      padding: 14px 20px; text-align: center; border-right: 1px solid rgba(255,255,255,.08);
      min-width: 90px;
    }
    .ps-item:last-child { border-right: none; }
    .ps-val { font-size: 1.4rem; font-weight: 800; letter-spacing: -.04em; }
    .ps-key { font-size: var(--micro); color: rgba(255,255,255,.35); text-transform: uppercase; letter-spacing: .08em; margin-top: 3px; }

    /* ── MAIN LAYOUT ────────────────────────────────────── */
    .profile-layout {
      max-width: var(--max-w); margin: 0 auto;
      padding: clamp(24px,3vw,40px) var(--pad-x);
      display: grid;
      grid-template-columns: 280px 1fr;
      gap: 24px;
      align-items: start;
    }

    /* ── SIDEBAR NAV ────────────────────────────────────── */
    .profile-sidenav {
      background: var(--white); border: 1.5px solid var(--border);
      border-radius: var(--r-lg); overflow: hidden;
      position: sticky; top: calc(var(--nav-h) + 20px);
    }
    .ps-nav-head {
      padding: 20px; border-bottom: 1px solid var(--border);
      display: flex; align-items: center; gap: 12px;
    }
    .ps-nav-av {
      width: 44px; height: 44px; border-radius: 50%; background: var(--black);
      display: grid; place-items: center; color: var(--white);
      font-size: 1.1rem; font-weight: 800; flex-shrink: 0;
    }
    .ps-nav-name  { font-size: var(--body); font-weight: 700; }
    .ps-nav-email { font-size: var(--micro); color: var(--text-muted); margin-top: 1px; }

    .ps-nav-links { padding: 8px; display: flex; flex-direction: column; gap: 1px; }
    .ps-nav-link {
      display: flex; align-items: center; gap: 10px;
      padding: 10px 12px; border-radius: var(--r-sm);
      font-size: var(--small); font-weight: 500; color: var(--text-muted);
      transition: all var(--t-fast); cursor: pointer;
      border: none; background: none; text-align: left; width: 100%;
      font-family: var(--font); text-decoration: none;
    }
    .ps-nav-link i { width: 16px; text-align: center; font-size: .85rem; flex-shrink: 0; }
    .ps-nav-link:hover  { background: var(--gray-100); color: var(--text); }
    .ps-nav-link.active { background: var(--black); color: var(--white); font-weight: 600; }
    .ps-nav-divider { height: 1px; background: var(--border); margin: 6px 0; }

    /* ── CONTENT CARDS ──────────────────────────────────── */
    .profile-cards { display: flex; flex-direction: column; gap: 18px; }

    /* Generic section panel */
    .pcard {
      background: var(--white); border: 1.5px solid var(--border);
      border-radius: var(--r-lg); overflow: hidden;
    }
    .pcard-head {
      padding: 18px 22px; border-bottom: 1px solid var(--border);
      display: flex; align-items: center; justify-content: space-between; gap: 12px;
    }
    .pcard-title { font-size: var(--body-lg); font-weight: 700; letter-spacing: -.02em; }
    .pcard-body  { padding: 22px; }

    /* Tab content */
    .ptab { display: none; }
    .ptab.active { display: block; }

    /* ── PROFILE FORM ───────────────────────────────────── */
    .detail-grid  { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .detail-field { display: flex; flex-direction: column; gap: 5px; }
    .detail-field.full { grid-column: 1 / -1; }
    .detail-lbl { font-size: var(--micro); font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: var(--text-muted); }

    /* Read-only display value */
    .detail-val {
      font-size: var(--body); font-weight: 500; color: var(--text);
      padding: 10px 0; border-bottom: 1.5px solid transparent;
    }

    /* Inline edit toggle */
    .edit-toggle-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; }
    .edit-toggle-row h4 { font-size: var(--body-lg); font-weight: 700; }

    /* Form in edit mode */
    .edit-fields   { display: none; flex-direction: column; gap: 14px; }
    .edit-fields.show { display: flex; }
    .edit-grid     { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .edit-grid .full { grid-column: 1 / -1; }

    /* ── BOOKINGS TABLE ─────────────────────────────────── */
    .bk-table { width: 100%; border-collapse: collapse; }
    .bk-table thead th {
      background: var(--gray-50); padding: 10px 14px; text-align: left;
      font-size: var(--micro); font-weight: 700; text-transform: uppercase;
      letter-spacing: .07em; color: var(--text-muted);
      border-bottom: 1px solid var(--border); white-space: nowrap;
    }
    .bk-table tbody td {
      padding: 13px 14px; border-bottom: 1px solid var(--border);
      font-size: var(--small); color: var(--text); vertical-align: middle;
    }
    .bk-table tbody tr:last-child td { border-bottom: none; }
    .bk-table tbody tr:hover td { background: var(--gray-50); }
    .bk-ref  { font-size: var(--micro); font-weight: 700; letter-spacing: .04em; color: var(--text-muted); }
    .bk-veh  { font-weight: 700; }

    /* ── PASSWORD FORM ──────────────────────────────────── */
    .pw-form { display: flex; flex-direction: column; gap: 14px; max-width: 420px; }
    .pw-input-wrap { position: relative; }
    .pw-input-wrap .input { padding-right: 44px; }
    .pw-toggle {
      position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
      color: var(--text-muted); font-size: .85rem; cursor: pointer; border: none; background: none;
      transition: color var(--t-fast);
    }
    .pw-toggle:hover { color: var(--text); }

    /* ── EMPTY STATE ────────────────────────────────────── */
    .empty-st { text-align: center; padding: 40px 20px; color: var(--text-muted); }
    .empty-st i { font-size: 2rem; opacity: .12; display: block; margin-bottom: 12px; }
    .empty-st p { font-size: var(--small); }

    /* ── RESPONSIVE ─────────────────────────────────────── */
    @media (max-width: 900px) {
      .profile-layout { grid-template-columns: 1fr; }
      .profile-sidenav { position: static; }
      .ps-nav-links { flex-direction: row; flex-wrap: wrap; padding: 10px; gap: 4px; }
      .ps-nav-link  { flex: 1; min-width: 120px; justify-content: center; gap: 6px; }
      .ps-nav-head  { padding: 16px; }
      .profile-stats { flex-wrap: wrap; }
    }
    @media (max-width: 600px) {
      .profile-hero-inner { flex-direction: column; align-items: flex-start; }
      .profile-stats { width: 100%; }
      .ps-item { flex: 1; padding: 12px; }
      .detail-grid, .edit-grid { grid-template-columns: 1fr; }
      .detail-field.full, .edit-grid .full { grid-column: 1; }
      .bk-table { min-width: 500px; }
      .bk-scroll { overflow-x: auto; }
      .dash-nav-links { display: none; }
      .nav-ham { display: flex; }
      .dash-nav-brand { margin-right: 0; }
    }
    @media (max-width: 480px) {
      .dash-nav-right .user-chip-name { display: none; }
    }
  </style>
</head>
<body>

<!-- ── NAV ───────────────────────────────────────────────── -->
<nav class="dash-nav">
  <a href="index.php" class="dash-nav-brand">Zakay</a>
  <div class="dash-nav-links">
    <a href="user_dashboard.php" class="dash-nav-link">Browse</a>
    <a href="user_dashboard.php?tab=bookings" class="dash-nav-link">My Bookings</a>
    <a href="user_profile.php"   class="dash-nav-link active">Profile</a>
  </div>
  <div class="dash-nav-right">
    <a href="user_profile.php" class="user-chip">
      <div class="user-chip-av"><?= $initial ?></div>
      <span class="user-chip-name"><?= $username ?></span>
    </a>
    <a href="logout.php" class="btn btn-ghost btn-sm">Sign Out</a>
  </div>
  <button class="nav-ham" id="hamBtn"><i class="fas fa-bars"></i></button>
</nav>

<!-- ── PROFILE HERO ──────────────────────────────────────── -->
<div class="profile-hero">
  <div class="profile-hero-inner">
    <div class="profile-hero-av"><?= $initial ?></div>
    <div class="profile-hero-info">
      <div class="profile-hero-name"><?= $fullName ?: $username ?></div>
      <div class="profile-hero-email"><?= $email ?></div>
      <div class="profile-hero-joined">
        <i class="fas fa-calendar-alt" style="font-size:.7rem"></i>
        Member since <?= $joined ?>
      </div>
    </div>
    <div class="profile-stats">
      <div class="ps-item">
        <div class="ps-val"><?= (int) $stats['total'] ?></div>
        <div class="ps-key">Total</div>
      </div>
      <div class="ps-item">
        <div class="ps-val"><?= (int) $stats['completed'] ?></div>
        <div class="ps-key">Completed</div>
      </div>
      <div class="ps-item">
        <div class="ps-val">₱<?= number_format((float) $stats['spent']) ?></div>
        <div class="ps-key">Spent</div>
      </div>
    </div>
  </div>
</div>

<!-- ── LAYOUT ─────────────────────────────────────────────── -->
<div class="profile-layout">

  <!-- Side nav -->
  <div class="profile-sidenav">
    <div class="ps-nav-head">
      <div class="ps-nav-av"><?= $initial ?></div>
      <div>
        <div class="ps-nav-name"><?= $fullName ?: $username ?></div>
        <div class="ps-nav-email"><?= $email ?></div>
      </div>
    </div>
    <div class="ps-nav-links">
      <button class="ps-nav-link active" id="nav-info"     onclick="showTab('info')">
        <i class="fas fa-user"></i> Personal Info
      </button>
      <button class="ps-nav-link"        id="nav-bookings" onclick="showTab('bookings')">
        <i class="fas fa-calendar-days"></i> My Bookings
      </button>
      <button class="ps-nav-link"        id="nav-security" onclick="showTab('security')">
        <i class="fas fa-lock"></i> Security
      </button>
      <div class="ps-nav-divider"></div>
      <a href="user_dashboard.php" class="ps-nav-link">
        <i class="fas fa-arrow-left"></i> Back to Browse
      </a>
      <a href="logout.php" class="ps-nav-link" style="color:#dc2626">
        <i class="fas fa-right-from-bracket"></i> Sign Out
      </a>
    </div>
  </div>

  <!-- Cards -->
  <div class="profile-cards">

    <?php if ($flashMsg): ?>
        <div class="pcard" style="border-color:<?= $flashType === 'error' ? '#fca5a5' : '#c3e8d5' ?>;background:<?= $flashType === 'error' ? '#fef2f2' : '#f0faf5' ?>">
          <div style="padding:14px 20px;display:flex;align-items:center;gap:10px;font-size:var(--small);font-weight:600;color:<?= $flashType === 'error' ? '#dc2626' : '#1a7a4a' ?>">
            <i class="fas <?= $flashType === 'error' ? 'fa-circle-exclamation' : 'fa-circle-check' ?>"></i>
            <?= htmlspecialchars($flashMsg) ?>
          </div>
        </div>
    <?php endif; ?>

    <!-- ══ TAB: PERSONAL INFO ══════════════════════════════ -->
    <div class="ptab active" id="tab-info">
      <div class="pcard">
        <div class="pcard-head">
          <div class="pcard-title">Personal Information</div>
          <button class="btn btn-outline btn-sm" id="editToggleBtn" onclick="toggleEdit()">
            <i class="fas fa-pen" id="editIcon"></i>
            <span id="editLabel">Edit Profile</span>
          </button>
        </div>
        <div class="pcard-body">

          <!-- Read-only view -->
          <div id="profileReadView">
            <div class="detail-grid">
              <div class="detail-field">
                <div class="detail-lbl">Username</div>
                <div class="detail-val"><?= $username ?></div>
              </div>
              <div class="detail-field">
                <div class="detail-lbl">Email Address</div>
                <div class="detail-val"><?= $email ?></div>
              </div>
              <div class="detail-field">
                <div class="detail-lbl">Full Name</div>
                <div class="detail-val"><?= $fullName ?: '<span style="color:var(--text-muted);font-style:italic">Not set</span>' ?></div>
              </div>
              <div class="detail-field">
                <div class="detail-lbl">Phone</div>
                <div class="detail-val"><?= $phone ?: '<span style="color:var(--text-muted);font-style:italic">Not set</span>' ?></div>
              </div>
              <div class="detail-field">
                <div class="detail-lbl">Account Type</div>
                <div class="detail-val" style="text-transform:capitalize"><?= htmlspecialchars($user['role'] ?? 'client') ?></div>
              </div>
              <div class="detail-field">
                <div class="detail-lbl">Member Since</div>
                <div class="detail-val"><?= $joined ?></div>
              </div>
              <?php if ($bio): ?>
                  <div class="detail-field full">
                    <div class="detail-lbl">About Me</div>
                    <div class="detail-val"><?= $bio ?></div>
                  </div>
              <?php endif; ?>
            </div>
          </div>

          <!-- Edit form -->
          <form method="POST" id="profileEditForm" style="display:none">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
            <input type="hidden" name="action" value="update_profile">
            <div class="edit-fields show">
              <div class="edit-grid">
                <div class="field">
                  <label class="label-upper">Full Name</label>
                  <input class="input" type="text" name="full_name"
                         value="<?= htmlspecialchars($user['full_name'] ?? '') ?>"
                         placeholder="Your full legal name">
                </div>
                <div class="field">
                  <label class="label-upper">Phone</label>
                  <input class="input" type="tel" name="phone"
                         value="<?= htmlspecialchars($user['phone'] ?? '') ?>"
                         placeholder="e.g. 09XX XXX XXXX">
                </div>
                <div class="field">
                  <label class="label-upper">Username</label>
                  <input class="input" type="text" value="<?= $username ?>" disabled
                         style="opacity:.5;cursor:not-allowed">
                </div>
                <div class="field">
                  <label class="label-upper">Email</label>
                  <input class="input" type="email" value="<?= $email ?>" disabled
                         style="opacity:.5;cursor:not-allowed">
                </div>
                <div class="field full">
                  <label class="label-upper">About Me <span style="font-weight:400;text-transform:none;letter-spacing:0">(optional)</span></label>
                  <textarea class="input" name="host_bio" rows="3"
                            placeholder="Short bio visible on bookings…"
                            style="resize:vertical"><?= htmlspecialchars($user['host_bio'] ?? '') ?></textarea>
                </div>
              </div>
              <div style="display:flex;gap:10px;padding-top:4px">
                <button type="submit" class="btn btn-primary">
                  <i class="fas fa-check"></i> Save Changes
                </button>
                <button type="button" class="btn btn-ghost" onclick="toggleEdit()">Cancel</button>
              </div>
            </div>
          </form>

        </div>
      </div>
    </div>

    <!-- ══ TAB: MY BOOKINGS ════════════════════════════════ -->
    <div class="ptab" id="tab-bookings">
      <div class="pcard">
        <div class="pcard-head">
          <div class="pcard-title">My Bookings</div>
          <a href="user_dashboard.php" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> New Booking
          </a>
        </div>
        <div class="bk-scroll">
          <table class="bk-table">
            <thead>
              <tr>
                <th>#</th>
                <th>Vehicle</th>
                <th>Pick-Up</th>
                <th>Return</th>
                <th>Amount</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
            <?php if (empty($recentBookings)): ?>
                  <tr><td colspan="6">
                    <div class="empty-st">
                      <i class="fas fa-calendar-xmark"></i>
                      <p>No bookings yet. <a href="user_dashboard.php" style="color:var(--black);font-weight:600">Browse vehicles →</a></p>
                    </div>
                  </td></tr>
            <?php else:
                foreach ($recentBookings as $b):
                    $statusClass = match ($b['status']) {
                        'Confirmed' => 'badge-available',
                        'Pending' => 'badge-pending',
                        'Cancelled' => 'badge-unavailable',
                        default => 'badge-outline',
                    };
                    ?>
                      <tr>
                        <td><div class="bk-ref">#<?= str_pad($b['id'], 5, '0', STR_PAD_LEFT) ?></div></td>
                        <td><div class="bk-veh"><?= htmlspecialchars($b['vehicle_name']) ?></div></td>
                        <td><?= htmlspecialchars($b['pickup_date']) ?></td>
                        <td><?= htmlspecialchars($b['return_date']) ?></td>
                        <td style="font-weight:700">₱<?= number_format($b['total_amount']) ?></td>
                        <td><span class="badge <?= $statusClass ?>"><?= htmlspecialchars($b['status']) ?></span></td>
                      </tr>
                <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>
        <?php if (count($recentBookings) >= 5): ?>
            <div style="padding:14px 22px;border-top:1px solid var(--border);text-align:center">
              <a href="user_dashboard.php?tab=bookings" class="btn btn-ghost btn-sm">
                View all bookings <i class="fas fa-arrow-right"></i>
              </a>
            </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- ══ TAB: SECURITY ══════════════════════════════════ -->
    <div class="ptab" id="tab-security">
      <div class="pcard">
        <div class="pcard-head">
          <div class="pcard-title">Change Password</div>
        </div>
        <div class="pcard-body">
          <form method="POST" class="pw-form">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
            <input type="hidden" name="action" value="change_password">

            <div class="field">
              <label class="label-upper">Current Password</label>
              <div class="pw-input-wrap">
                <input class="input" type="password" name="current_password"
                       id="pw0" placeholder="Your current password" required>
                <button type="button" class="pw-toggle" onclick="togglePw('pw0',this)">
                  <i class="fas fa-eye"></i>
                </button>
              </div>
            </div>

            <div class="field">
              <label class="label-upper">New Password</label>
              <div class="pw-input-wrap">
                <input class="input" type="password" name="new_password"
                       id="pw1" placeholder="At least 8 characters" required minlength="8">
                <button type="button" class="pw-toggle" onclick="togglePw('pw1',this)">
                  <i class="fas fa-eye"></i>
                </button>
              </div>
            </div>

            <div class="field">
              <label class="label-upper">Confirm New Password</label>
              <div class="pw-input-wrap">
                <input class="input" type="password" name="confirm_password"
                       id="pw2" placeholder="Repeat new password" required>
                <button type="button" class="pw-toggle" onclick="togglePw('pw2',this)">
                  <i class="fas fa-eye"></i>
                </button>
              </div>
            </div>

            <div style="padding-top:4px">
              <button type="submit" class="btn btn-primary">
                <i class="fas fa-lock"></i> Update Password
              </button>
            </div>
          </form>

          <div style="margin-top:24px;padding-top:20px;border-top:1px solid var(--border)">
            <div style="font-size:var(--small);font-weight:700;margin-bottom:12px">Account Actions</div>
            <div style="display:flex;gap:10px;flex-wrap:wrap">
              <a href="forgot_password.php" class="btn btn-ghost btn-sm">
                <i class="fas fa-envelope"></i> Reset via email
              </a>
              <a href="logout.php" class="btn btn-ghost btn-sm" style="color:#dc2626;border-color:#fca5a5">
                <i class="fas fa-right-from-bracket"></i> Sign Out
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div><!-- /profile-cards -->
</div><!-- /profile-layout -->

<!-- TOAST -->
<div class="toast-wrap">
  <div class="toast" id="toast"></div>
</div>

<script>
// ── TABS ──────────────────────────────────────────────────
function showTab(name) {
  document.querySelectorAll('.ptab').forEach(t => t.classList.remove('active'));
  document.querySelectorAll('.ps-nav-link').forEach(l => l.classList.remove('active'));
  document.getElementById('tab-'  + name)?.classList.add('active');
  document.getElementById('nav-'  + name)?.classList.add('active');
}

// ── EDIT TOGGLE ───────────────────────────────────────────
let editing = false;
function toggleEdit() {
  editing = !editing;
  document.getElementById('profileReadView').style.display  = editing ? 'none' : 'block';
  document.getElementById('profileEditForm').style.display  = editing ? 'block' : 'none';
  document.getElementById('editLabel').textContent = editing ? 'Cancel' : 'Edit Profile';
  document.getElementById('editIcon').className   = 'fas ' + (editing ? 'fa-xmark' : 'fa-pen');
  document.getElementById('editToggleBtn').classList.toggle('btn-outline', !editing);
  document.getElementById('editToggleBtn').classList.toggle('btn-ghost',   editing);
}

// ── PASSWORD VISIBILITY ───────────────────────────────────
function togglePw(id, btn) {
  const inp = document.getElementById(id);
  const show = inp.type === 'password';
  inp.type = show ? 'text' : 'password';
  btn.querySelector('i').className = 'fas ' + (show ? 'fa-eye-slash' : 'fa-eye');
}

// ── TOAST ─────────────────────────────────────────────────
function showToast(msg, type='success') {
  const t = document.getElementById('toast');
  t.textContent = msg; t.className = 'toast ' + type + ' show';
  setTimeout(() => t.classList.remove('show'), 4000);
}

// Show toast if flash message exists from PHP
<?php if ($flashMsg): ?>
    showToast('<?= htmlspecialchars(addslashes($flashMsg)) ?>', '<?= $flashType ?>');
<?php endif; ?>

// Auto-open correct tab after form submit
<?php if (isset($_POST['action'])): ?>
    <?php if ($_POST['action'] === 'change_password'): ?>showTab('security');<?php endif; ?>
    <?php if ($_POST['action'] === 'update_profile'): ?>toggleEdit();<?php endif; ?>
<?php endif; ?>
</script>
</body>
</html>