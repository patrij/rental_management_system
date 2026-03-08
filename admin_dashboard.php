<?php
require_once "includes/session_helper.php";
require_once "includes/db.php";
$con = dbConnect();
checkAdminAccess();

// ── DELETE VEHICLE ──────────────────────────────────────────
if (isset($_GET['delete_id'])) {
  if (!isset($_GET['csrf']) || !validateCSRFToken($_GET['csrf'])) {
    die("CSRF token validation failed.");
  }
  $id = (int) $_GET['delete_id'];
  $imgs = $con->prepare("SELECT image_path FROM motorcycle_images WHERE motorcycle_id=?");
  $imgs->execute([$id]);
  foreach ($imgs->fetchAll() as $img) {
    if (!empty($img['image_path']) && file_exists($img['image_path']))
      unlink($img['image_path']);
  }
  $con->prepare("DELETE FROM motorcycle_images WHERE motorcycle_id=?")->execute([$id]);
  $con->prepare("DELETE FROM motorcycle WHERE id=?")->execute([$id]);
  header("Location: admin_dashboard.php?tab=fleet&msg=Vehicle+deleted");
  exit;
}

// ── CANCEL BOOKING ──────────────────────────────────────────
if (isset($_GET['cancel_booking'])) {
  if (!isset($_GET['csrf']) || !validateCSRFToken($_GET['csrf'])) {
    die("CSRF token validation failed.");
  }
  $bid = (int) $_GET['cancel_booking'];
  $con->prepare("UPDATE bookings SET status='Cancelled' WHERE id=?")->execute([$bid]);
  header("Location: admin_dashboard.php?tab=bookings&msg=Booking+cancelled");
  exit;
}

// ── CONFIRM BOOKING ─────────────────────────────────────────
if (isset($_GET['confirm_booking'])) {
  if (!isset($_GET['csrf']) || !validateCSRFToken($_GET['csrf'])) {
    die("CSRF token validation failed.");
  }
  $bid = (int) $_GET['confirm_booking'];
  $con->prepare("UPDATE bookings SET status='Confirmed' WHERE id=?")->execute([$bid]);
  header("Location: admin_dashboard.php?tab=bookings&msg=Booking+confirmed");
  exit;
}

// ── DATA ────────────────────────────────────────────────────
$stmt = $con->query(
  "SELECT m.*, mi.image_path
     FROM motorcycle m
     LEFT JOIN motorcycle_images mi ON m.id=mi.motorcycle_id AND mi.is_main=1
     ORDER BY m.id DESC"
);
$motorcycles = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Bookings with renter + vehicle info
$bStmt = $con->query(
  "SELECT b.*,
            COALESCE(u.username, u.email) AS renter_name,
            u.email AS renter_email,
            m.name  AS vehicle_name
     FROM bookings b
     JOIN users      u ON u.id = b.user_id
     JOIN motorcycle m ON m.id = b.motorcycle_id
     ORDER BY b.created_at DESC"
);
$allBookings = $bStmt->fetchAll(PDO::FETCH_ASSOC);

// Stats
$total = count($motorcycles);
$available = count(array_filter($motorcycles, fn($m) => $m['status'] === 'Available'));
$bTotal = count($allBookings);
$bPending = count(array_filter($allBookings, fn($b) => $b['status'] === 'Pending'));
$revenue = $con->query("SELECT COALESCE(SUM(total_amount),0) FROM bookings WHERE status IN ('Confirmed','Completed')")->fetchColumn() ?: 0;

$csrf = getCSRFToken();
$activeTab = $_GET['tab'] ?? 'fleet';
$flashMsg = $_GET['msg'] ?? '';
$adminName = htmlspecialchars($_SESSION['username'] ?? 'Admin');
$adminInit = strtoupper(substr($adminName, 0, 1));
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard — Zakay</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="Css/zakay-core.css">
  <style>
    /* ── PAGE SHELL ────────────────────────────────────── */
    html,
    body {
      height: 100%;
    }

    body {
      background: var(--gray-50);
      display: flex;
      overflow-x: hidden;
    }

    /* ── SIDEBAR ────────────────────────────────────────── */
    .sb {
      width: 240px;
      flex-shrink: 0;
      background: var(--black);
      height: 100vh;
      position: sticky;
      top: 0;
      display: flex;
      flex-direction: column;
      padding: 24px 14px;
      overflow-y: auto;
      z-index: 100;
    }

    .sb-logo {
      font-size: 1.4rem;
      font-weight: 800;
      letter-spacing: -.04em;
      color: var(--white);
      margin-bottom: 28px;
      padding: 0 8px;
      flex-shrink: 0;
    }

    .sb-section {
      font-size: var(--micro);
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .1em;
      color: rgba(255, 255, 255, .2);
      padding: 0 8px;
      margin: 14px 0 6px;
    }

    .sb-link {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 12px;
      border-radius: var(--r-sm);
      font-size: var(--small);
      font-weight: 500;
      color: rgba(255, 255, 255, .45);
      transition: all var(--t-fast);
      cursor: pointer;
      border: none;
      background: none;
      width: 100%;
      text-align: left;
      font-family: var(--font);
      text-decoration: none;
    }

    .sb-link i {
      width: 16px;
      text-align: center;
      font-size: .85rem;
      flex-shrink: 0;
    }

    .sb-link:hover {
      background: rgba(255, 255, 255, .06);
      color: rgba(255, 255, 255, .85);
    }

    .sb-link.active {
      background: var(--white);
      color: var(--black);
      font-weight: 600;
    }

    .sb-link .sb-badge {
      margin-left: auto;
      background: rgba(255, 255, 255, .14);
      color: rgba(255, 255, 255, .7);
      font-size: var(--micro);
      padding: 2px 8px;
      border-radius: 10px;
      font-weight: 700;
      flex-shrink: 0;
    }

    .sb-link.active .sb-badge {
      background: rgba(0, 0, 0, .1);
      color: var(--black);
    }

    .sb-foot {
      margin-top: auto;
      padding-top: 14px;
      border-top: 1px solid rgba(255, 255, 255, .07);
      flex-shrink: 0;
    }

    .sb-user {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 8px 10px;
      border-radius: var(--r-sm);
      margin-bottom: 4px;
    }

    .sb-avatar {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      background: rgba(255, 255, 255, .1);
      display: grid;
      place-items: center;
      color: var(--white);
      font-weight: 800;
      font-size: var(--small);
      flex-shrink: 0;
    }

    .sb-uname {
      font-size: var(--small);
      font-weight: 600;
      color: rgba(255, 255, 255, .75);
    }

    .sb-urole {
      font-size: var(--micro);
      color: rgba(255, 255, 255, .3);
    }

    /* ── SIDEBAR OVERLAY (mobile) ───────────────────────── */
    .sb-overlay {
      display: none;
      position: fixed;
      inset: 0;
      z-index: 99;
      background: rgba(0, 0, 0, .5);
      backdrop-filter: blur(2px);
    }

    .sb-overlay.show {
      display: block;
    }

    /* ── MAIN AREA ──────────────────────────────────────── */
    .main {
      flex: 1;
      min-width: 0;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* Top bar */
    .topbar {
      height: var(--nav-h);
      background: var(--white);
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 var(--pad-x);
      gap: 12px;
      position: sticky;
      top: 0;
      z-index: 50;
      flex-shrink: 0;
    }

    .topbar-left {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .topbar-title {
      font-size: var(--h4);
      font-weight: 800;
      letter-spacing: -.03em;
    }

    .topbar-right {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    /* Ham button — hidden desktop */
    .ham-btn {
      display: none;
      width: 38px;
      height: 38px;
      border-radius: var(--r-sm);
      align-items: center;
      justify-content: center;
      background: var(--gray-100);
      border: 1px solid var(--border);
      color: var(--text);
      font-size: 1rem;
      cursor: pointer;
      flex-shrink: 0;
    }

    /* Page content */
    .content {
      padding: clamp(20px, 3vw, 36px) var(--pad-x);
      flex: 1;
    }

    /* Tab panels */
    .tab-panel {
      display: none;
    }

    .tab-panel.active {
      display: block;
    }

    /* ── STATS ROW ──────────────────────────────────────── */
    .stats-row {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
      gap: 14px;
      margin-bottom: 28px;
    }

    .sc {
      background: var(--white);
      border: 1.5px solid var(--border);
      border-radius: var(--r-lg);
      padding: 22px;
      transition: box-shadow var(--t-base);
    }

    .sc:hover {
      box-shadow: var(--shadow-sm);
    }

    .sc-icon {
      width: 42px;
      height: 42px;
      border-radius: var(--r-sm);
      display: grid;
      place-items: center;
      font-size: 1rem;
      margin-bottom: 14px;
    }

    .sc-val {
      font-size: 1.8rem;
      font-weight: 800;
      letter-spacing: -.04em;
      line-height: 1;
    }

    .sc-key {
      font-size: var(--micro);
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: .08em;
      color: var(--text-muted);
      margin-top: 5px;
    }

    /* ── TABLE CARD ─────────────────────────────────────── */
    .tcard {
      background: var(--white);
      border: 1.5px solid var(--border);
      border-radius: var(--r-lg);
      overflow: hidden;
    }

    .tcard-head {
      padding: 18px 20px;
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      flex-wrap: wrap;
    }

    .tcard-title {
      font-size: var(--body-lg);
      font-weight: 700;
      letter-spacing: -.02em;
    }

    .tcard-tools {
      display: flex;
      align-items: center;
      gap: 8px;
      flex-wrap: wrap;
    }

    /* Search input */
    .t-search-wrap {
      position: relative;
    }

    .t-search-icon {
      position: absolute;
      left: 11px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--text-muted);
      font-size: .78rem;
      pointer-events: none;
    }

    .t-search {
      padding: 8px 12px 8px 32px;
      background: var(--gray-50);
      border: 1.5px solid var(--border);
      border-radius: var(--r-sm);
      font-family: var(--font);
      font-size: var(--small);
      color: var(--text);
      outline: none;
      width: 200px;
      transition: border-color var(--t-fast), width var(--t-base), background var(--t-fast);
    }

    .t-search:focus {
      border-color: var(--black);
      background: var(--white);
      width: 260px;
    }

    /* Filter select */
    .t-filter {
      padding: 8px 32px 8px 12px;
      background: var(--gray-50) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='7'%3E%3Cpath d='M1 1l4 4 4-4' stroke='%23888' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E") no-repeat right 10px center;
      border: 1.5px solid var(--border);
      border-radius: var(--r-sm);
      font-family: var(--font);
      font-size: var(--small);
      color: var(--text);
      outline: none;
      cursor: pointer;
      appearance: none;
      -webkit-appearance: none;
      transition: border-color var(--t-fast);
    }

    .t-filter:focus {
      border-color: var(--black);
    }

    /* Table */
    .t-scroll {
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      min-width: 600px;
    }

    thead th {
      background: var(--gray-50);
      padding: 10px 16px;
      text-align: left;
      font-size: var(--micro);
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .07em;
      color: var(--text-muted);
      border-bottom: 1px solid var(--border);
      white-space: nowrap;
    }

    tbody td {
      padding: 13px 16px;
      border-bottom: 1px solid var(--border);
      font-size: var(--small);
      color: var(--text);
      vertical-align: middle;
    }

    tbody tr:last-child td {
      border-bottom: none;
    }

    tbody tr:hover td {
      background: var(--gray-50);
    }

    /* Vehicle cell */
    .v-cell {
      display: flex;
      align-items: center;
      gap: 11px;
    }

    .v-thumb {
      width: 54px;
      height: 40px;
      border-radius: var(--r-xs);
      object-fit: cover;
      background: var(--gray-100);
      flex-shrink: 0;
      display: block;
    }

    .v-thumb-ph {
      width: 54px;
      height: 40px;
      border-radius: var(--r-xs);
      background: var(--gray-100);
      display: grid;
      place-items: center;
      flex-shrink: 0;
      color: var(--gray-300);
      font-size: .95rem;
    }

    .v-name {
      font-weight: 700;
      font-size: var(--body);
    }

    .v-sub {
      font-size: var(--micro);
      color: var(--text-muted);
      margin-top: 2px;
    }

    /* Booking ref */
    .b-ref {
      font-size: var(--micro);
      font-weight: 700;
      letter-spacing: .04em;
      color: var(--text-muted);
    }

    .b-name {
      font-weight: 600;
      font-size: var(--small);
      margin-top: 2px;
    }

    /* Actions */
    .act-group {
      display: flex;
      gap: 5px;
    }

    .act-btn {
      width: 30px;
      height: 30px;
      border-radius: var(--r-xs);
      display: grid;
      place-items: center;
      font-size: .75rem;
      border: 1px solid var(--border);
      background: var(--white);
      color: var(--text-muted);
      cursor: pointer;
      transition: all var(--t-fast);
      text-decoration: none;
    }

    .act-btn:hover {
      background: var(--gray-100);
      color: var(--text);
      border-color: var(--gray-300);
    }

    .act-btn.danger:hover {
      background: #fef2f2;
      border-color: #fca5a5;
      color: #dc2626;
    }

    /* Empty state */
    .empty-state {
      text-align: center;
      padding: 56px 20px;
      color: var(--text-muted);
    }

    .empty-state i {
      font-size: 2.2rem;
      opacity: .12;
      display: block;
      margin-bottom: 14px;
    }

    .empty-state h3 {
      font-size: var(--body-lg);
      font-weight: 700;
      color: var(--text);
      margin-bottom: 6px;
    }

    .empty-state p {
      font-size: var(--small);
    }

    /* ── VEHICLE MODAL ──────────────────────────────────── */
    .add-form {
      display: flex;
      flex-direction: column;
      gap: 14px;
    }

    .row-2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
    }

    .row-3 {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr;
      gap: 12px;
    }

    .upload-zone {
      border: 2px dashed var(--border);
      border-radius: var(--r-md);
      padding: 28px 16px;
      text-align: center;
      cursor: pointer;
      transition: all var(--t-base);
      background: var(--gray-50);
    }

    .upload-zone:hover {
      border-color: var(--black);
      background: var(--white);
    }

    .upload-zone input[type=file] {
      display: none;
    }

    .upload-zone i {
      font-size: 1.8rem;
      color: var(--gray-300);
      margin-bottom: 8px;
    }

    .upload-zone p {
      font-size: var(--small);
      color: var(--text-muted);
    }

    .upload-zone span {
      font-size: var(--micro);
      color: var(--gray-400);
    }

    .prev-row {
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
      margin-top: 10px;
    }

    .prev-item {
      width: 68px;
      height: 52px;
      border-radius: var(--r-xs);
      overflow: hidden;
      position: relative;
      background: var(--gray-100);
    }

    .prev-item img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .prev-star {
      position: absolute;
      bottom: 3px;
      right: 3px;
      width: 18px;
      height: 18px;
      background: rgba(0, 0, 0, .55);
      border-radius: 3px;
      display: grid;
      place-items: center;
      cursor: pointer;
      color: rgba(255, 255, 255, .55);
      font-size: .6rem;
      border: none;
    }

    .prev-star.main {
      background: rgba(0, 0, 0, .8);
      color: #fbbf24;
    }

    .modal-submit {
      width: 100%;
      padding: 13px;
      background: var(--black);
      color: var(--white);
      border: none;
      border-radius: var(--r-sm);
      font-family: var(--font);
      font-size: var(--body);
      font-weight: 700;
      cursor: pointer;
      transition: background var(--t-base);
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }

    .modal-submit:hover {
      background: var(--gray-700);
    }

    /* ── RESPONSIVE ─────────────────────────────────────── */
    @media (max-width: 900px) {

      /* Sidebar off-canvas */
      .sb {
        position: fixed;
        left: 0;
        top: 0;
        bottom: 0;
        transform: translateX(-100%);
        transition: transform var(--t-slow) var(--ease);
        z-index: 200;
        height: 100%;
        width: 260px;
      }

      .sb.open {
        transform: translateX(0);
      }

      .main {
        margin-left: 0 !important;
      }

      .ham-btn {
        display: flex;
      }

      .stats-row {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 540px) {
      .content {
        padding: 16px;
      }

      .stats-row {
        grid-template-columns: 1fr 1fr;
        gap: 10px;
      }

      .sc {
        padding: 16px;
      }

      .sc-val {
        font-size: 1.5rem;
      }

      .topbar {
        padding: 0 16px;
      }

      .tcard-head {
        flex-direction: column;
        align-items: stretch;
      }

      .tcard-tools {
        flex-direction: column;
      }

      .t-search,
      .t-search:focus {
        width: 100%;
      }

      .t-filter {
        width: 100%;
      }

      .row-2,
      .row-3 {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 360px) {
      .stats-row {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>

<body>

  <!-- ── MOBILE OVERLAY ──────────────────────────────────────── -->
  <div class="sb-overlay" id="sbOverlay" onclick="closeSidebar()"></div>

  <!-- ── SIDEBAR ────────────────────────────────────────────── -->
  <aside class="sb" id="sidebar">
    <div class="sb-logo">Zakay</div>

    <div class="sb-section">Overview</div>
    <button class="sb-link <?= $activeTab === 'fleet' ? 'active' : '' ?>" id="sb-fleet" onclick="switchTab('fleet')">
      <i class="fas fa-gauge-high"></i> Dashboard
    </button>

    <div class="sb-section">Manage</div>
    <button class="sb-link <?= $activeTab === 'bookings' ? 'active' : '' ?>" id="sb-bookings"
      onclick="switchTab('bookings')">
      <i class="fas fa-calendar-days"></i> Bookings
      <?php if ($bPending > 0): ?>
        <span class="sb-badge">
          <?= $bPending ?>
        </span>
      <?php else: ?>
        <span class="sb-badge">
          <?= $bTotal ?>
        </span>
      <?php endif; ?>
    </button>
    <button class="sb-link <?= $activeTab === 'fleet' ? 'active' : '' ?>" id="sb-fleet2" onclick="switchTab('fleet')">
      <i class="fas fa-motorcycle"></i> Fleet
      <span class="sb-badge">
        <?= $total ?>
      </span>
    </button>

    <div class="sb-foot">
      <div class="sb-user">
        <div class="sb-avatar">
          <?= $adminInit ?>
        </div>
        <div>
          <div class="sb-uname">
            <?= $adminName ?>
          </div>
          <div class="sb-urole">Administrator</div>
        </div>
      </div>
      <a href="logout.php" class="sb-link">
        <i class="fas fa-right-from-bracket"></i> Sign Out
      </a>
    </div>
  </aside>

  <!-- ── MAIN AREA ───────────────────────────────────────────── -->
  <div class="main">

    <!-- TOP BAR -->
    <div class="topbar">
      <div class="topbar-left">
        <button class="ham-btn" id="hamBtn" onclick="openSidebar()" aria-label="Open menu">
          <i class="fas fa-bars"></i>
        </button>
        <div class="topbar-title" id="pageTitle">
          <?= $activeTab === 'bookings' ? 'Bookings' : 'Dashboard' ?>
        </div>
      </div>
      <div class="topbar-right">
        <button class="btn btn-primary btn-sm" onclick="openAddModal()">
          <i class="fas fa-plus"></i> Add Vehicle
        </button>
      </div>
    </div>

    <!-- CONTENT -->
    <div class="content">

      <!-- STATS (always visible) -->
      <div class="stats-row">
        <div class="sc">
          <div class="sc-icon" style="background:var(--gray-100);color:var(--text)"><i class="fas fa-motorcycle"></i>
          </div>
          <div class="sc-val">
            <?= $total ?>
          </div>
          <div class="sc-key">Total Fleet</div>
        </div>
        <div class="sc">
          <div class="sc-icon" style="background:#f0fdf4;color:#16a34a"><i class="fas fa-circle-check"></i></div>
          <div class="sc-val">
            <?= $available ?>
          </div>
          <div class="sc-key">Available</div>
        </div>
        <div class="sc">
          <div class="sc-icon" style="background:#fffbeb;color:#d97706"><i class="fas fa-calendar-days"></i></div>
          <div class="sc-val">
            <?= $bTotal ?>
          </div>
          <div class="sc-key">Total Bookings</div>
        </div>
        <div class="sc">
          <div class="sc-icon" style="background:#f0f9ff;color:#0284c7"><i class="fas fa-peso-sign"></i></div>
          <div class="sc-val">₱
            <?= number_format($revenue) ?>
          </div>
          <div class="sc-key">Revenue</div>
        </div>
      </div>

      <!-- ══════════════════════════════════════════════════════
         TAB: FLEET
    ══════════════════════════════════════════════════════════ -->
      <div class="tab-panel <?= $activeTab === 'fleet' ? 'active' : '' ?>" id="tab-fleet">
        <div class="tcard">
          <div class="tcard-head">
            <div class="tcard-title">Fleet Management</div>
            <div class="tcard-tools">
              <div class="t-search-wrap">
                <i class="fas fa-search t-search-icon"></i>
                <input class="t-search" type="text" id="fleetSearch" placeholder="Search vehicles…"
                  oninput="filterFleet()">
              </div>
              <select class="t-filter" id="statusFilter" onchange="filterFleet()">
                <option value="">All statuses</option>
                <option value="Available">Available</option>
                <option value="Not Available">Not Available</option>
              </select>
              <button class="btn btn-primary btn-sm" onclick="openAddModal()">
                <i class="fas fa-plus"></i> Add
              </button>
            </div>
          </div>
          <div class="t-scroll">
            <table id="fleetTable">
              <thead>
                <tr>
                  <th>Vehicle</th>
                  <th>Color</th>
                  <th>Fuel</th>
                  <th>Type</th>
                  <th>Price / 12hr</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($motorcycles)): ?>
                  <tr>
                    <td colspan="7">
                      <div class="empty-state">
                        <i class="fas fa-motorcycle"></i>
                        <h3>No vehicles yet</h3>
                        <p>Click "Add Vehicle" to list your first unit.</p>
                      </div>
                    </td>
                  </tr>
                <?php else:
                  foreach ($motorcycles as $m):
                    $img = (!empty($m['image_path']) && file_exists($m['image_path'])) ? $m['image_path'] : '';
                    $avail = $m['status'] === 'Available';
                    ?>
                    <tr data-name="<?= htmlspecialchars(strtolower($m['name'])) ?>"
                      data-status="<?= htmlspecialchars($m['status']) ?>">
                      <td>
                        <div class="v-cell">
                          <?php if ($img): ?>
                            <img class="v-thumb" src="<?= htmlspecialchars($img) ?>" alt="">
                          <?php else: ?>
                            <div class="v-thumb-ph"><i class="fas fa-motorcycle"></i></div>
                          <?php endif; ?>
                          <div>
                            <div class="v-name">
                              <?= htmlspecialchars($m['name']) ?>
                            </div>
                            <div class="v-sub">ID #
                              <?= $m['id'] ?>
                            </div>
                          </div>
                        </div>
                      </td>
                      <td>
                        <?= htmlspecialchars($m['color'] ?? '—') ?>
                      </td>
                      <td>
                        <?= htmlspecialchars($m['fuel'] ?? '—') ?>
                      </td>
                      <td>
                        <?= htmlspecialchars($m['type'] ?? '—') ?>
                      </td>
                      <td style="font-weight:700">₱
                        <?= number_format($m['price']) ?>
                      </td>
                      <td>
                        <span class="badge <?= $avail ? 'badge-available' : 'badge-unavailable' ?>">
                          <?= htmlspecialchars($m['status']) ?>
                        </span>
                      </td>
                      <td>
                        <div class="act-group">
                          <button class="act-btn" title="Edit"
                            onclick='openEditModal(<?= htmlspecialchars(json_encode($m), ENT_QUOTES) ?>)'>
                            <i class="fas fa-pen"></i>
                          </button>
                          <a class="act-btn danger" href="admin_dashboard.php?delete_id=<?= $m['id'] ?>&csrf=<?= $csrf ?>" title="Delete"
                            onclick="return confirm('Delete <?= htmlspecialchars(addslashes($m['name'])) ?>?\nThis cannot be undone.')">
                            <i class="fas fa-trash"></i>
                          </a>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; endif; ?>
              </tbody>
            </table>
          </div><!-- /t-scroll -->
        </div><!-- /tcard -->
      </div><!-- /tab-fleet -->

      <!-- ══════════════════════════════════════════════════════
         TAB: BOOKINGS
    ══════════════════════════════════════════════════════════ -->
      <div class="tab-panel <?= $activeTab === 'bookings' ? 'active' : '' ?>" id="tab-bookings">
        <div class="tcard">
          <div class="tcard-head">
            <div class="tcard-title">
              All Bookings
              <?php if ($bPending > 0): ?>
                <span class="badge badge-pending" style="margin-left:8px;vertical-align:middle">
                  <?= $bPending ?> pending
                </span>
              <?php endif; ?>
            </div>
            <div class="tcard-tools">
              <div class="t-search-wrap">
                <i class="fas fa-search t-search-icon"></i>
                <input class="t-search" type="text" id="bookingSearch" placeholder="Search renter or vehicle…"
                  oninput="filterBookings()">
              </div>
              <select class="t-filter" id="bookingStatusFilter" onchange="filterBookings()">
                <option value="">All statuses</option>
                <option value="Pending">Pending</option>
                <option value="Confirmed">Confirmed</option>
                <option value="Active">Active</option>
                <option value="Completed">Completed</option>
                <option value="Cancelled">Cancelled</option>
              </select>
            </div>
          </div>
          <div class="t-scroll">
            <table id="bookingsTable">
              <thead>
                <tr>
                  <th>Ref / Renter</th>
                  <th>Vehicle</th>
                  <th>Pick-Up</th>
                  <th>Return</th>
                  <th>Amount</th>
                  <th>Payment</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($allBookings)): ?>
                  <tr>
                    <td colspan="8">
                      <div class="empty-state">
                        <i class="fas fa-calendar-xmark"></i>
                        <h3>No bookings yet</h3>
                        <p>Bookings placed by customers will appear here.</p>
                      </div>
                    </td>
                  </tr>
                <?php else:
                  foreach ($allBookings as $b):
                    $statusClass = match ($b['status']) {
                      'Confirmed' => 'badge-available',
                      'Pending' => 'badge-pending',
                      'Cancelled' => 'badge-unavailable',
                      default => 'badge-outline',
                    };
                    ?>
                    <tr data-renter="<?= htmlspecialchars(strtolower($b['renter_name'])) ?>"
                      data-vehicle="<?= htmlspecialchars(strtolower($b['vehicle_name'])) ?>"
                      data-status="<?= htmlspecialchars($b['status']) ?>">
                      <td>
                        <div class="b-ref">#
                          <?= str_pad($b['id'], 5, '0', STR_PAD_LEFT) ?>
                        </div>
                        <div class="b-name">
                          <?= htmlspecialchars($b['renter_name']) ?>
                        </div>
                        <div style="font-size:var(--micro);color:var(--text-muted)">
                          <?= htmlspecialchars($b['renter_email']) ?>
                        </div>
                      </td>
                      <td style="font-weight:600">
                        <?= htmlspecialchars($b['vehicle_name']) ?>
                      </td>
                      <td>
                        <?= htmlspecialchars($b['pickup_date']) ?>
                      </td>
                      <td>
                        <?= htmlspecialchars($b['return_date']) ?>
                      </td>
                      <td style="font-weight:700">₱
                        <?= number_format($b['total_amount']) ?>
                      </td>
                      <td>
                        <?= htmlspecialchars($b['payment_method'] ?? '—') ?>
                      </td>
                      <td><span class="badge <?= $statusClass ?>">
                          <?= htmlspecialchars($b['status']) ?>
                        </span></td>
                      <td>
                        <div class="act-group">
                          <?php if ($b['status'] === 'Pending'): ?>
                            <a class="act-btn" style="color:#16a34a;border-color:#c3e8d5"
                              href="admin_dashboard.php?confirm_booking=<?= $b['id'] ?>&csrf=<?= $csrf ?>" title="Confirm booking"
                              onclick="return confirm('Confirm this booking?')">
                              <i class="fas fa-check"></i>
                            </a>
                          <?php endif; ?>
                          <?php if (!in_array($b['status'], ['Cancelled', 'Completed'])): ?>
                            <a class="act-btn danger" href="admin_dashboard.php?cancel_booking=<?= $b['id'] ?>&csrf=<?= $csrf ?>"
                              title="Cancel booking"
                              onclick="return confirm('Cancel booking #<?= str_pad($b['id'], 5, '0', STR_PAD_LEFT) ?>?')">
                              <i class="fas fa-ban"></i>
                            </a>
                          <?php endif; ?>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; endif; ?>
              </tbody>
            </table>
          </div><!-- /t-scroll -->
        </div><!-- /tcard -->
      </div><!-- /tab-bookings -->

    </div><!-- /content -->
  </div><!-- /main -->

  <!-- ══════════════════════════════════════════════════════════
     VEHICLE ADD / EDIT MODAL
══════════════════════════════════════════════════════════════ -->
  <div class="modal-overlay" id="vehicleModal" onclick="closeVehicleModal(event)">
    <div class="modal">
      <div class="modal-header">
        <div>
          <h3 style="font-size:var(--h4);font-weight:800;letter-spacing:-.02em" id="modalTitle">Add New Vehicle</h3>
          <p style="font-size:var(--small);color:var(--text-muted);margin-top:3px">Fill in the vehicle details below</p>
        </div>
        <button class="modal-close" onclick="closeVehicleModal()" aria-label="Close"><i
            class="fas fa-xmark"></i></button>
      </div>
      <div class="modal-body">
        <form id="vehicleForm" action="CRUD/upload.php" method="POST" enctype="multipart/form-data" class="add-form">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
          <input type="hidden" name="motorcycle_id" id="editId">

          <div class="field">
            <label class="label-upper">Vehicle Name</label>
            <input class="input" type="text" name="name" id="vName" placeholder="e.g. Honda CB500F" required>
          </div>

          <div class="row-3">
            <div class="field">
              <label class="label-upper">Color</label>
              <input class="input" type="text" name="color" id="vColor" placeholder="Black">
            </div>
            <div class="field">
              <label class="label-upper">Fuel</label>
              <select class="input" name="fuel" id="vFuel">
                <option value="Premium">Premium</option>
                <option value="Unleaded">Unleaded</option>
                <option value="Diesel">Diesel</option>
              </select>
            </div>
            <div class="field">
              <label class="label-upper">Transmission</label>
              <select class="input" name="type" id="vType">
                <option value="Automatic">Automatic</option>
                <option value="Manual">Manual</option>
              </select>
            </div>
          </div>

          <div class="row-2">
            <div class="field">
              <label class="label-upper">Price / 12hr (₱)</label>
              <input class="input" type="number" name="price" id="vPrice" placeholder="600" min="1" step="1" required>
            </div>
            <div class="field">
              <label class="label-upper">Status</label>
              <select class="input" name="status" id="vStatus">
                <option value="Available">Available</option>
                <option value="Not Available">Not Available</option>
              </select>
            </div>
          </div>

          <div id="uploadWrap">
            <label class="label-upper" style="display:block;margin-bottom:8px">Vehicle Photos</label>
            <div class="upload-zone" onclick="document.getElementById('imgInput').click()">
              <i class="fas fa-cloud-arrow-up"></i>
              <p>Click to upload photos</p>
              <span>JPG, PNG · Up to 4 images · First = cover</span>
              <input type="file" name="images[]" id="imgInput" multiple accept="image/jpeg,image/png,image/webp"
                onchange="previewImgs(event)">
            </div>
            <div class="prev-row" id="prevRow"></div>
            <input type="hidden" name="main_image_index" id="mainIdx" value="0">
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button class="modal-submit" onclick="submitVehicleForm()">
          <i class="fas fa-check"></i>
          <span id="modalSubmitLabel">Add Vehicle</span>
        </button>
      </div>
    </div>
  </div>

  <!-- TOAST -->
  <div class="toast-wrap">
    <div class="toast" id="toast"></div>
  </div>

  <script>
    // ── SIDEBAR TOGGLE ───────────────────────────────────────────
    function openSidebar() {
      document.getElementById('sidebar').classList.add('open');
      document.getElementById('sbOverlay').classList.add('show');
      document.body.style.overflow = 'hidden';
    }
    function closeSidebar() {
      document.getElementById('sidebar').classList.remove('open');
      document.getElementById('sbOverlay').classList.remove('show');
      document.body.style.overflow = '';
    }

    // ── TAB SWITCHING ────────────────────────────────────────────
    function switchTab(name) {
      // Update panels
      document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
      const panel = document.getElementById('tab-' + name);
      if (panel) panel.classList.add('active');

      // Update sidebar links
      document.querySelectorAll('.sb-link').forEach(l => l.classList.remove('active'));
      document.getElementById('sb-' + name)?.classList.add('active');
      if (name === 'fleet') document.getElementById('sb-fleet2')?.classList.add('active');

      // Update page title
      const titles = { fleet: 'Dashboard', bookings: 'Bookings' };
      document.getElementById('pageTitle').textContent = titles[name] || 'Dashboard';

      // Close mobile sidebar after navigation
      closeSidebar();

      // Update URL without reload
      const url = new URL(window.location);
      url.searchParams.set('tab', name);
      window.history.replaceState({}, '', url);
    }

    // ── FLEET FILTER ─────────────────────────────────────────────
    function filterFleet() {
      const q = document.getElementById('fleetSearch').value.toLowerCase();
      const st = document.getElementById('statusFilter').value;
      document.querySelectorAll('#fleetTable tbody tr[data-name]').forEach(row => {
        const nameMatch = !q || row.dataset.name.includes(q);
        const statusMatch = !st || row.dataset.status === st;
        row.style.display = (nameMatch && statusMatch) ? '' : 'none';
      });
    }

    // ── BOOKING FILTER ───────────────────────────────────────────
    function filterBookings() {
      const q = document.getElementById('bookingSearch').value.toLowerCase();
      const st = document.getElementById('bookingStatusFilter').value;
      document.querySelectorAll('#bookingsTable tbody tr[data-renter]').forEach(row => {
        const textMatch = !q || row.dataset.renter.includes(q) || row.dataset.vehicle.includes(q);
        const statusMatch = !st || row.dataset.status === st;
        row.style.display = (textMatch && statusMatch) ? '' : 'none';
      });
    }

    // ── VEHICLE MODAL ────────────────────────────────────────────
    function openAddModal() {
      document.getElementById('modalTitle').textContent = 'Add New Vehicle';
      document.getElementById('modalSubmitLabel').textContent = 'Add Vehicle';
      document.getElementById('vehicleForm').action = 'CRUD/upload.php';
      document.getElementById('editId').value = '';
      document.getElementById('vehicleForm').reset();
      document.getElementById('prevRow').innerHTML = '';
      document.getElementById('uploadWrap').style.display = 'block';
      document.getElementById('vehicleModal').classList.add('open');
      document.body.style.overflow = 'hidden';
    }

    function openEditModal(motor) {
      document.getElementById('modalTitle').textContent = 'Edit Vehicle';
      document.getElementById('modalSubmitLabel').textContent = 'Save Changes';
      document.getElementById('vehicleForm').action = 'CRUD/update.php';
      document.getElementById('editId').value = motor.id;
      document.getElementById('vName').value = motor.name || '';
      document.getElementById('vColor').value = motor.color || '';
      document.getElementById('vFuel').value = motor.fuel || 'Premium';
      document.getElementById('vType').value = motor.type || 'Automatic';
      document.getElementById('vPrice').value = motor.price || '';
      document.getElementById('vStatus').value = motor.status || 'Available';
      document.getElementById('uploadWrap').style.display = 'none';
      document.getElementById('vehicleModal').classList.add('open');
      document.body.style.overflow = 'hidden';
    }

    function closeVehicleModal(e) {
      if (!e || e.target === document.getElementById('vehicleModal')) {
        document.getElementById('vehicleModal').classList.remove('open');
        document.body.style.overflow = '';
      }
    }

    function submitVehicleForm() { document.getElementById('vehicleForm').submit(); }

    // ── IMAGE PREVIEWS ───────────────────────────────────────────
    function previewImgs(e) {
      const files = Array.from(e.target.files).slice(0, 4);
      const row = document.getElementById('prevRow');
      row.innerHTML = '';
      files.forEach((f, i) => {
        const url = URL.createObjectURL(f);
        const div = document.createElement('div');
        div.className = 'prev-item';
        div.innerHTML = `<img src="${url}">
      <button type="button" class="prev-star${i === 0 ? ' main' : ''}"
              onclick="setMainImg(${i},this)" title="Set as cover">★</button>`;
        row.appendChild(div);
      });
    }
    function setMainImg(idx, btn) {
      document.getElementById('mainIdx').value = idx;
      document.querySelectorAll('.prev-star').forEach((b, i) => b.classList.toggle('main', i === idx));
    }

    // ── TOAST ────────────────────────────────────────────────────
    function showToast(msg, type = 'success') {
      const t = document.getElementById('toast');
      t.textContent = msg; t.className = 'toast ' + type + ' show';
      setTimeout(() => t.classList.remove('show'), 4000);
    }
<?php if ($flashMsg): ?>
        showToast('<?= htmlspecialchars(addslashes(urldecode($flashMsg))) ?>');
<?php endif; ?>
  </script>
</body>

</html>