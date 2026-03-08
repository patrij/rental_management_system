<?php
require_once "includes/session_helper.php";
checkAuth();
if ($_SESSION['role'] !== 'client') { header("Location: sign_in.php"); exit(); }
require_once "includes/db.php";
$con = dbConnect();
$stmt = $con->query("SELECT m.*, mi.image_path FROM motorcycle m LEFT JOIN motorcycle_images mi ON m.id = mi.motorcycle_id AND mi.is_main = 1");
$motorcycles = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Booking history
$bStmt = $con->prepare("SELECT b.*, m.name AS motor_name FROM bookings b JOIN motorcycle m ON b.motorcycle_id=m.id WHERE b.user_id=? ORDER BY b.created_at DESC LIMIT 10");
$bStmt->execute([$_SESSION['user_id']]);
$bookings = $bStmt->fetchAll(PDO::FETCH_ASSOC);

$csrf = getCSRFToken();
$username = htmlspecialchars($_SESSION['username'] ?? 'User');
$initial  = strtoupper(substr($_SESSION['username'] ?? 'U', 0, 1));

// Flash messages
$success = $_GET['success'] ?? '';
$error   = $_GET['error']   ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Browse Vehicles — Zakay</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="Css/zakay-core.css">
  <style>
    body { background: var(--gray-50); }

    /* ── DASHBOARD NAV ─────────────────────────────────── */
    .dash-nav {
      position: sticky; top: 0; z-index: 200;
      height: var(--nav-h); background: var(--white);
      border-bottom: 1px solid var(--border);
      display: flex; align-items: center; padding: 0 var(--pad-x);
      gap: 16px;
    }
    .dash-nav-brand { font-size: 1.3rem; font-weight: 800; letter-spacing: -.04em; color: var(--black); }
    .dash-nav-links { display: flex; gap: 4px; margin-left: 24px; }
    .dash-nav-link  { padding: 7px 12px; border-radius: var(--r-sm); font-size: var(--small); font-weight: 500; color: var(--text-muted); transition: all var(--t-fast); }
    .dash-nav-link:hover, .dash-nav-link.active { background: var(--gray-100); color: var(--text); }
    .dash-nav-right { margin-left: auto; display: flex; align-items: center; gap: 10px; }
    .user-chip { display: flex; align-items: center; gap: 8px; padding: 6px 14px 6px 6px; border: 1.5px solid var(--border); border-radius: var(--r-pill); background: var(--white); cursor: pointer; transition: border-color var(--t-fast); }
    .user-chip:hover { border-color: var(--gray-300); }
    .user-chip-avatar { width: 28px; height: 28px; border-radius: 50%; background: var(--black); color: var(--white); display: grid; place-items: center; font-size: var(--micro); font-weight: 800; flex-shrink: 0; }
    .user-chip-name { font-size: var(--small); font-weight: 600; }

    /* ── HERO SEARCH BAR ─────────────────────────────── */
    .dash-hero { background: var(--black); color: var(--white); padding: clamp(40px,5vw,64px) var(--pad-x); }
    .dash-hero-inner { max-width: var(--max-w); margin: 0 auto; }
    .dash-hero h1 { font-size: clamp(1.8rem,4vw,2.8rem); font-weight: 800; letter-spacing: -.04em; margin-bottom: 8px; }
    .dash-hero p  { font-size: var(--body); color: rgba(255,255,255,.5); margin-bottom: 28px; }

    /* Search row */
    .search-row {
      background: var(--white); border-radius: var(--r-md);
      display: flex; align-items: stretch; overflow: hidden;
      box-shadow: var(--shadow-lg);
    }
    .search-seg { flex: 1; min-width: 0; padding: 12px 18px; display: flex; flex-direction: column; border-right: 1px solid var(--border); }
    .search-seg:last-of-type { border-right: none; }
    .search-seg__label { font-size: var(--micro); font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: var(--text-subtle); margin-bottom: 4px; }
    .search-seg__input { border: none; outline: none; background: transparent; font-family: var(--font); font-size: var(--body); color: var(--text); font-weight: 500; width: 100%; }
    .search-seg__input::placeholder { color: var(--gray-400); font-weight: 400; }
    .search-btn-wrap { padding: 8px; flex-shrink: 0; }
    .search-btn-wrap .btn { height: 100%; border-radius: var(--r-sm); padding: 0 24px; }

    /* Filter chips */
    .filter-row { display: flex; gap: 8px; margin-top: 16px; flex-wrap: wrap; }
    .filter-chip {
      padding: 6px 14px; border-radius: var(--r-pill);
      background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12);
      color: rgba(255,255,255,.6); font-size: var(--micro); font-weight: 600;
      cursor: pointer; transition: all var(--t-fast);
    }
    .filter-chip:hover, .filter-chip.active { background: var(--white); color: var(--black); border-color: var(--white); }

    /* ── CONTENT AREA ────────────────────────────────── */
    .dash-content { max-width: var(--max-w); margin: 0 auto; padding: 36px var(--pad-x); }

    .section-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 12px; }
    .section-header h2 { font-size: var(--h4); font-weight: 700; letter-spacing: -.02em; }
    .result-count { font-size: var(--small); color: var(--text-muted); }

    /* Vehicle cards */
    .v-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 18px; }
    .v-card {
      background: var(--white); border: 1.5px solid var(--border);
      border-radius: var(--r-lg); overflow: hidden;
      transition: all var(--t-base) var(--ease);
    }
    .v-card:hover { border-color: var(--gray-300); box-shadow: var(--shadow-md); transform: translateY(-3px); }
    .v-card__img { aspect-ratio: 4/3; width: 100%; object-fit: cover; background: var(--gray-100); display: block; }
    .v-card__img-ph { aspect-ratio: 4/3; background: var(--gray-100); display: grid; place-items: center; }
    .v-card__body { padding: 18px; }
    .v-card__row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 4px; }
    .v-card__name { font-size: var(--body-lg); font-weight: 700; letter-spacing: -.02em; }
    .v-status-dot { width: 8px; height: 8px; border-radius: 50%; background: #4ade80; flex-shrink: 0; }
    .v-status-dot.unavailable { background: #f87171; }
    .v-card__specs { display: flex; gap: 14px; margin: 10px 0 14px; flex-wrap: wrap; }
    .v-spec { display: flex; align-items: center; gap: 5px; font-size: var(--micro); font-weight: 500; color: var(--text-muted); }
    .v-spec i { font-size: .7rem; }
    .v-card__footer { display: flex; align-items: center; justify-content: space-between; padding-top: 14px; border-top: 1px solid var(--border); }
    .v-price-val { font-size: var(--h4); font-weight: 800; letter-spacing: -.03em; }
    .v-price-unit { font-size: var(--micro); color: var(--text-muted); font-weight: 400; }

    /* ── BOOKING MODAL ────────────────────────────────── */
    .booking-vehicle-info {
      display: flex; align-items: center; gap: 12px;
      padding: 16px; background: var(--gray-50); border-radius: var(--r-sm); margin-bottom: 24px;
    }
    .booking-vehicle-img { width: 64px; height: 48px; border-radius: 6px; object-fit: cover; background: var(--gray-200); flex-shrink: 0; }
    .booking-vehicle-name { font-weight: 700; font-size: var(--body); }
    .booking-vehicle-meta { font-size: var(--small); color: var(--text-muted); margin-top: 2px; }

    .booking-fields { display: flex; flex-direction: column; gap: 16px; }
    .field-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

    .price-breakdown {
      background: var(--gray-50); border: 1px solid var(--border); border-radius: var(--r-sm);
      padding: 16px; display: none;
    }
    .price-breakdown.show { display: block; }
    .pb-row { display: flex; justify-content: space-between; font-size: var(--small); padding: 5px 0; color: var(--text-muted); }
    .pb-row.total { font-weight: 800; font-size: var(--body); color: var(--text); border-top: 1px solid var(--border); margin-top: 6px; padding-top: 10px; }

    .booking-submit {
      width: 100%; padding: 15px; background: var(--black); color: var(--white);
      border: none; border-radius: var(--r-sm);
      font-family: var(--font); font-size: var(--body); font-weight: 700;
      cursor: pointer; transition: all var(--t-base);
      display: flex; align-items: center; justify-content: center; gap: 8px;
    }
    .booking-submit:hover { background: var(--gray-700); }
    .booking-submit:disabled { opacity: .5; cursor: not-allowed; }

    /* ── BOOKING HISTORY ──────────────────────────────── */
    .bookings-table { width: 100%; border-collapse: collapse; font-size: var(--small); }
    .bookings-table th { font-size: var(--micro); font-weight: 700; text-transform: uppercase; letter-spacing: .07em; color: var(--text-muted); padding: 10px 14px; text-align: left; background: var(--gray-50); border-bottom: 1px solid var(--border); }
    .bookings-table td { padding: 14px; border-bottom: 1px solid var(--border); color: var(--text); vertical-align: middle; }
    .bookings-table tr:last-child td { border-bottom: none; }
    .bookings-table tr:hover td { background: var(--gray-50); }
    .booking-ref { font-family: var(--font); font-weight: 700; font-size: var(--micro); color: var(--text-muted); letter-spacing: .04em; }

    /* ── EMPTY STATE ──────────────────────────────────── */
    .empty-state { text-align: center; padding: 64px 20px; color: var(--text-muted); }
    .empty-state i { font-size: 2.5rem; opacity: .15; display: block; margin-bottom: 16px; }
    .empty-state h3 { font-size: var(--body-lg); font-weight: 700; color: var(--text); margin-bottom: 8px; }

    @media(max-width: 768px) {
      .dash-nav-links { display: none; }
      .search-row { flex-direction: column; }
      .search-seg { border-right: none; border-bottom: 1px solid var(--border); }
      .search-seg:last-of-type { border-bottom: none; }
      .field-row-2 { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

<!-- DASH NAV -->
<nav class="dash-nav" id="dashNav">
  <a href="index.php" class="dash-nav-brand">Zakay</a>
  <div class="dash-nav-links">
    <a href="#browse"   class="dash-nav-link active" id="nav-browse">Browse</a>
    <a href="#bookings" class="dash-nav-link" id="nav-bookings">My Bookings</a>
  </div>
  <div class="dash-nav-right">
    <a href="user_profile.php" class="user-chip">
      <div class="user-chip-avatar"><?= $initial ?></div>
      <span class="user-chip-name"><?= $username ?></span>
    </a>
    <a href="logout.php" class="btn btn-ghost btn-sm">Sign out</a>
  </div>
</nav>

<!-- HERO SEARCH -->
<div class="dash-hero">
  <div class="dash-hero-inner">
    <h1>Find your next ride.</h1>
    <p>Browse <?= count($motorcycles) ?> vehicle<?= count($motorcycles) !== 1 ? 's' : '' ?> available near you.</p>
    <div class="search-row">
      <div class="search-seg">
        <div class="search-seg__label">Search</div>
        <input class="search-seg__input" type="text" id="searchInput" placeholder="Name, type, color…">
      </div>
      <div class="search-seg">
        <div class="search-seg__label">Fuel type</div>
        <select class="search-seg__input" id="filterFuel" style="background:transparent">
          <option value="">Any fuel</option>
          <option value="Premium">Premium</option>
          <option value="Unleaded">Unleaded</option>
          <option value="Diesel">Diesel</option>
        </select>
      </div>
      <div class="search-seg">
        <div class="search-seg__label">Transmission</div>
        <select class="search-seg__input" id="filterType" style="background:transparent">
          <option value="">Any type</option>
          <option value="Automatic">Automatic</option>
          <option value="Manual">Manual</option>
        </select>
      </div>
      <div class="search-btn-wrap">
        <button class="btn btn-primary" onclick="applyFilters()"><i class="fas fa-search"></i> Search</button>
      </div>
    </div>
    <div class="filter-row">
      <button class="filter-chip active" onclick="setSort('all',this)">All</button>
      <button class="filter-chip" onclick="setSort('price-asc',this)">Price ↑</button>
      <button class="filter-chip" onclick="setSort('price-desc',this)">Price ↓</button>
      <button class="filter-chip" onclick="filterStatus('Available',this)">Available now</button>
    </div>
  </div>
</div>

<!-- CONTENT -->
<div class="dash-content">

  <!-- BROWSE SECTION -->
  <div id="browseSection">
    <div class="section-header">
      <h2>All Vehicles <span class="result-count" id="resultCount">(<?= count($motorcycles) ?> results)</span></h2>
    </div>

    <?php if(empty($motorcycles)): ?>
    <div class="empty-state">
      <i class="fas fa-motorcycle"></i>
      <h3>No vehicles yet</h3>
      <p>The admin hasn't listed any vehicles. Check back soon.</p>
    </div>
    <?php else: ?>
    <div class="v-grid" id="vehicleGrid">
      <?php foreach($motorcycles as $m):
        $img  = (!empty($m['image_path']) && file_exists($m['image_path'])) ? $m['image_path'] : '';
        $avail = $m['status'] === 'Available';
      ?>
      <div class="v-card" data-name="<?= htmlspecialchars(strtolower($m['name'])) ?>" data-status="<?= htmlspecialchars($m['status']) ?>" data-fuel="<?= htmlspecialchars($m['fuel'] ?? '') ?>" data-type="<?= htmlspecialchars($m['type'] ?? '') ?>" data-price="<?= $m['price'] ?>">
        <?php if($img): ?>
          <img class="v-card__img" src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($m['name']) ?>" loading="lazy">
        <?php else: ?>
          <div class="v-card__img-ph"><i class="fas fa-motorcycle" style="font-size:2.5rem;color:var(--gray-300)"></i></div>
        <?php endif; ?>
        <div class="v-card__body">
          <div class="v-card__row">
            <div class="v-card__name"><?= htmlspecialchars($m['name']) ?></div>
            <div class="v-status-dot <?= $avail ? '' : 'unavailable' ?>" title="<?= htmlspecialchars($m['status']) ?>"></div>
          </div>
          <div class="v-card__specs">
            <?php if(!empty($m['color'])): ?>
            <div class="v-spec"><i class="fas fa-circle" style="color:<?= strtolower($m['color']) === 'black' ? '#000' : (strtolower($m['color']) === 'white' ? '#ccc' : 'currentColor') ?>"></i> <?= htmlspecialchars($m['color']) ?></div>
            <?php endif; ?>
            <?php if(!empty($m['fuel'])): ?>
            <div class="v-spec"><i class="fas fa-gas-pump"></i> <?= htmlspecialchars($m['fuel']) ?></div>
            <?php endif; ?>
            <?php if(!empty($m['type'])): ?>
            <div class="v-spec"><i class="fas fa-gear"></i> <?= htmlspecialchars($m['type']) ?></div>
            <?php endif; ?>
          </div>
          <div class="v-card__footer">
            <div>
              <div class="v-price-val">₱<?= number_format($m['price']) ?></div>
              <div class="v-price-unit">per 12 hours</div>
            </div>
            <?php if($avail): ?>
            <button class="btn btn-primary btn-sm"
              onclick="openBooking(<?= $m['id'] ?>, '<?= htmlspecialchars(addslashes($m['name'])) ?>', <?= $m['price'] ?>, '<?= htmlspecialchars(addslashes($img)) ?>')">
              Book Now
            </button>
            <?php else: ?>
            <span class="badge badge-unavailable">Unavailable</span>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <!-- BOOKING HISTORY SECTION -->
  <div id="bookingsSection" style="display:none;margin-top:16px">
    <div class="section-header">
      <h2>My Bookings</h2>
    </div>
    <?php if(empty($bookings)): ?>
    <div class="card-flat" style="padding:0;overflow:hidden">
      <div class="empty-state">
        <i class="fas fa-calendar-xmark"></i>
        <h3>No bookings yet</h3>
        <p>Once you book a vehicle, it'll show up here.</p>
        <button class="btn btn-outline btn-sm" style="margin-top:16px" onclick="showSection('browse')">Browse vehicles</button>
      </div>
    </div>
    <?php else: ?>
    <div class="card-flat" style="overflow:hidden">
      <table class="bookings-table">
        <thead>
          <tr>
            <th>Vehicle</th>
            <th>Pick-up</th>
            <th>Return</th>
            <th>Amount</th>
            <th>Payment</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach($bookings as $b): ?>
          <tr>
            <td>
              <div class="booking-ref">#<?= str_pad($b['id'], 5, '0', STR_PAD_LEFT) ?></div>
              <div style="font-weight:600;margin-top:2px"><?= htmlspecialchars($b['motor_name']) ?></div>
            </td>
            <td><?= htmlspecialchars($b['pickup_date']) ?></td>
            <td><?= htmlspecialchars($b['return_date']) ?></td>
            <td style="font-weight:700">₱<?= number_format($b['total_amount']) ?></td>
            <td><?= htmlspecialchars($b['payment_method'] ?? '—') ?></td>
            <td>
              <span class="badge <?= strtolower($b['status'] ?? '') === 'pending' ? 'badge-pending' : (strtolower($b['status'] ?? '') === 'confirmed' ? 'badge-available' : 'badge-outline') ?>">
                <?= htmlspecialchars($b['status'] ?? 'Pending') ?>
              </span>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>

</div><!-- /dash-content -->

<!-- ── BOOKING MODAL ───────────────────────────────────────── -->
<div class="modal-overlay" id="bookingModal" onclick="closeModal(event)">
  <div class="modal">
    <div class="modal-header">
      <div>
        <h3 style="font-size:var(--h4);font-weight:800;letter-spacing:-.02em">Book Vehicle</h3>
        <p style="font-size:var(--small);color:var(--text-muted);margin-top:4px">Fill in your booking details</p>
      </div>
      <button class="modal-close" onclick="closeBookingModal()"><i class="fas fa-xmark"></i></button>
    </div>
    <div class="modal-body">
      <form id="bookingForm" action="CRUD/booking.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
        <input type="hidden" name="book" value="1">
        <input type="hidden" name="motorcycle_id" id="bookMotorcycleId">

        <div class="booking-vehicle-info">
          <img class="booking-vehicle-img" id="bookVehicleImg" src="" alt="" onerror="this.style.display='none'">
          <div>
            <div class="booking-vehicle-name" id="bookVehicleName">—</div>
            <div class="booking-vehicle-meta" id="bookVehiclePrice">—</div>
          </div>
        </div>

        <div class="booking-fields">
          <div class="field-row-2">
            <div class="field">
              <label class="label-upper" for="pickup_date">Pick-Up Date</label>
              <input class="input" type="date" name="pickup_date" id="pickup_date" required min="<?= date('Y-m-d') ?>">
            </div>
            <div class="field">
              <label class="label-upper" for="return_date">Return Date</label>
              <input class="input" type="date" name="return_date" id="return_date" required>
            </div>
          </div>
          <div class="field">
            <label class="label-upper" for="pickup_location">Pickup Location</label>
            <input class="input" type="text" name="pickup_location" id="pickup_location" placeholder="e.g. SM City Legazpi" required>
          </div>
          <div class="field">
            <label class="label-upper" for="payment_method">Payment Method</label>
            <select class="input" name="payment_method" id="payment_method">
              <option value="Cash">Cash on Pickup</option>
              <option value="GCash">GCash</option>
              <option value="Maya">Maya</option>
              <option value="Bank Transfer">Bank Transfer</option>
            </select>
          </div>
        </div>

        <!-- Price breakdown -->
        <div class="price-breakdown" id="priceBreakdown" style="margin-top:20px">
          <div class="pb-row"><span>Rate</span><span id="pbRate">—</span></div>
          <div class="pb-row"><span>Duration</span><span id="pbDays">—</span></div>
          <div class="pb-row total"><span>Total</span><span id="pbTotal">—</span></div>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="booking-submit" id="bookSubmitBtn" onclick="submitBooking()">
        <i class="fas fa-calendar-check"></i> Confirm Booking
      </button>
      <p style="text-align:center;font-size:var(--micro);color:var(--text-muted);margin-top:12px">
        You can cancel up to 24 hours before pickup at no charge.
      </p>
    </div>
  </div>
</div>

<!-- TOAST -->
<div class="toast-wrap">
  <div class="toast" id="mainToast"></div>
</div>

<script>
// ── BOOKING STATE ────────────────────────────────────────────
let currentVehicle = { id: 0, name: '', price: 0 };
let sortMode = 'all';
let statusFilter = '';

// ── SHOW/HIDE SECTIONS ───────────────────────────────────────
function showSection(name) {
  document.getElementById('browseSection').style.display  = name === 'browse'   ? 'block' : 'none';
  document.getElementById('bookingsSection').style.display = name === 'bookings' ? 'block' : 'none';
  document.getElementById('nav-browse').classList.toggle('active',   name === 'browse');
  document.getElementById('nav-bookings').classList.toggle('active', name === 'bookings');
}
document.getElementById('nav-browse').onclick   = e => { e.preventDefault(); showSection('browse'); };
document.getElementById('nav-bookings').onclick = e => { e.preventDefault(); showSection('bookings'); };

// ── FILTERS ──────────────────────────────────────────────────
function applyFilters() {
  const q    = document.getElementById('searchInput').value.toLowerCase().trim();
  const fuel = document.getElementById('filterFuel').value;
  const type = document.getElementById('filterType').value;
  const cards = [...document.querySelectorAll('.v-card')];
  let visible = 0;

  cards.forEach(c => {
    const nameMatch   = !q    || c.dataset.name.includes(q);
    const fuelMatch   = !fuel || c.dataset.fuel === fuel;
    const typeMatch   = !type || c.dataset.type === type;
    const statusMatch = !statusFilter || c.dataset.status === statusFilter;
    const show = nameMatch && fuelMatch && typeMatch && statusMatch;
    c.style.display = show ? '' : 'none';
    if (show) visible++;
  });
  document.getElementById('resultCount').textContent = `(${visible} results)`;
}

document.getElementById('searchInput').addEventListener('input', applyFilters);
document.getElementById('filterFuel').addEventListener('change', applyFilters);
document.getElementById('filterType').addEventListener('change', applyFilters);

function setSort(mode, btn) {
  sortMode = mode; statusFilter = '';
  document.querySelectorAll('.filter-chip').forEach(c => c.classList.remove('active'));
  btn.classList.add('active');
  applyFilters();
}
function filterStatus(status, btn) {
  statusFilter = status;
  document.querySelectorAll('.filter-chip').forEach(c => c.classList.remove('active'));
  btn.classList.add('active');
  applyFilters();
}

// ── BOOKING MODAL ─────────────────────────────────────────────
function openBooking(id, name, price, img) {
  currentVehicle = { id, name, price };
  document.getElementById('bookMotorcycleId').value  = id;
  document.getElementById('bookVehicleName').textContent = name;
  document.getElementById('bookVehiclePrice').textContent = '₱' + price.toLocaleString() + ' per 12 hours';
  const imgEl = document.getElementById('bookVehicleImg');
  imgEl.src = img || ''; imgEl.style.display = img ? 'block' : 'none';
  document.getElementById('pickup_date').min = new Date().toISOString().split('T')[0];
  document.getElementById('priceBreakdown').classList.remove('show');
  document.getElementById('bookingModal').classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closeBookingModal() {
  document.getElementById('bookingModal').classList.remove('open');
  document.body.style.overflow = '';
}
function closeModal(e) {
  if (e.target === document.getElementById('bookingModal')) closeBookingModal();
}

// Price preview
function updatePriceBreakdown() {
  const from  = document.getElementById('pickup_date').value;
  const to    = document.getElementById('return_date').value;
  const bd    = document.getElementById('priceBreakdown');
  if (!from || !to || to < from) { bd.classList.remove('show'); return; }
  const days  = Math.max(1, Math.ceil((new Date(to) - new Date(from)) / 86400000));
  const total = currentVehicle.price * days;
  document.getElementById('pbRate').textContent  = '₱' + currentVehicle.price.toLocaleString() + '/12hr';
  document.getElementById('pbDays').textContent  = days + ' day' + (days > 1 ? 's' : '');
  document.getElementById('pbTotal').textContent = '₱' + total.toLocaleString();
  bd.classList.add('show');
}
document.getElementById('pickup_date').addEventListener('change', function() {
  document.getElementById('return_date').min = this.value;
  updatePriceBreakdown();
});
document.getElementById('return_date').addEventListener('change', updatePriceBreakdown);

function submitBooking() {
  const form = document.getElementById('bookingForm');
  if (!form.checkValidity()) { form.reportValidity(); return; }
  const btn = document.getElementById('bookSubmitBtn');
  btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Booking…';
  form.submit();
}

// ── TOAST ─────────────────────────────────────────────────────
function showToast(msg, type='success') {
  const t = document.getElementById('mainToast');
  t.textContent = msg; t.className = 'toast ' + type + ' show';
  setTimeout(() => t.classList.remove('show'), 4000);
}

// Auto-show toasts from URL params
<?php if($success): ?>
showToast('<?= $success === 'booking_placed' ? 'Booking placed successfully! Awaiting confirmation.' : htmlspecialchars($success) ?>');
<?php elseif($error): ?>
showToast('<?= $error === 'invalid_dates' ? 'Invalid booking dates. Please try again.' : htmlspecialchars($error) ?>', 'error');
<?php endif; ?>
</script>
</body>
</html>
