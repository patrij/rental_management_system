# Zakay v2 — Redesign Summary & Architecture Guide

## Folder Structure (Improved)

```
zakay_v2/
│
├── index.php                  ← Landing page (public)
├── sign_in.php                ← Login (shared file handles both modes)
├── sign_up.php                ← Signup (same template as sign_in, mode=signup)
├── user_dashboard.php         ← Client: browse + book + history
├── admin_dashboard.php        ← Admin: fleet + stats + CRUD
├── user_profile.php           ← Profile settings
├── logout.php
├── forgot_password.php
├── reset.php
│
├── includes/                  ← Server logic (unchanged from v1)
│   ├── config.php
│   ├── db.php
│   └── session_helper.php
│
├── CRUD/                      ← Data handlers (unchanged from v1)
│   ├── booking.php
│   ├── create.php
│   ├── delete.php
│   ├── login_process.php
│   ├── read.php
│   ├── update.php
│   └── upload.php
│
├── Css/
│   └── zakay-core.css         ← ✅ SINGLE source of truth (replaces 8 files)
│
├── js/
│   └── zakay.js               ← ✅ SINGLE JS utility file (optional)
│
├── uploads/
│   └── motors/
│       └── .htaccess
│
└── Assets/                    ← Logos, icons
```

---

## What Changed vs v1

### CSS Architecture (MAJOR improvement)
**Before:** 8 separate CSS files (`admin.css`, `auth.css`, `base.css`, `drivee.css`,
`landing.css`, `login.css`, `user_dashboard.css`, `zakay-core.css`)
- No shared tokens
- Conflicting variable names across files
- Copy-pasted resets in each file

**After:** 1 single `zakay-core.css` containing:
- CSS custom properties (design tokens) as the single source of truth
- Reusable utility classes (layout, typography, buttons, forms, badges)
- Component classes (cards, modals, toasts, nav, footer)
- Responsive breakpoints in one place
- Every page imports only `zakay-core.css` + minimal page-specific `<style>` blocks

### Design Improvements

| Element | Before | After |
|---|---|---|
| **Hero** | Full-width image overlay | Split grid: text left / B&W SVG illustration right |
| **Typography** | No hierarchy system | Clear H1→H2→H3→body scale with `clamp()` fluid sizes |
| **Buttons** | Inconsistent styles | 5 variants: primary, outline, ghost, white, icon — all from one class |
| **Forms** | Raw unstyled inputs | Labeled field groups, focus states, password toggle |
| **Auth page** | Plain form | Split-screen: brand panel (black) + form panel (white) |
| **Admin nav** | Image-icon PNG sidebar | Clean text sidebar with active states, no external assets |
| **Cards** | Flat, no hover | Hover lift, border to shadow transition |
| **Search bar** | Basic `<input>` | Segmented search strip with labeled fields |
| **Status badges** | CSS pill classes | Semantic: available (green), unavailable (red), pending (yellow) |
| **Modals** | Basic overlay | Blur backdrop, scale-in animation, mobile-safe scroll |
| **Booking flow** | Form in modal, no feedback | Live price breakdown preview before submission |

### UX Improvements

1. **Booking flow**: Live price calculator shows days × rate = total before confirming
2. **Search**: Instant client-side filter across name, fuel, transmission simultaneously
3. **Feedback**: Toast notifications for success/error states (replace URL param alerts)
4. **Navigation**: User's name shown in nav chip; active link highlighting
5. **Empty states**: Designed empty states with CTAs (not blank tables)
6. **Mobile**: Mobile-first responsive, hamburger nav slide-in panel
7. **Auth**: Password visibility toggle, remember me, single file for both modes

---

## CSS Architecture — Reusable Classes

### Layout
```css
.container     /* max-width centered */
.section       /* vertical padding */
.grid-2/3/4    /* fixed columns */
.auto-grid     /* auto-fill minmax grid */
.flex          /* flex row + center-y */
.flex-between  /* space-between */
.flex-center   /* center both axes */
.stack         /* flex column */
```

### Typography
```css
.text-display  /* hero H1 */
.text-h2/h3/h4 /* section headers */
.text-body     /* body copy */
.text-muted    /* secondary text */
.text-upper    /* uppercase label */
.section-label /* label with left line */
```

### Buttons
```css
.btn            /* base */
.btn-primary    /* black fill */
.btn-outline    /* black border */
.btn-ghost      /* gray border */
.btn-white      /* white fill (on dark bg) */
.btn-sm/lg      /* size modifiers */
.btn-pill       /* full radius */
.btn-icon       /* square icon button */
```

### Components
```css
.card/.card-flat      /* vehicle / content cards */
.badge-*              /* status labels */
.modal-overlay/.modal /* dialog system */
.input                /* form inputs */
.field                /* label + input group */
.label/.label-upper   /* form labels */
.avatar               /* user profile images */
.skeleton             /* loading placeholder */
.toast/.toast-wrap    /* notification system */
.nav                  /* sticky top nav */
.footer               /* dark footer */
```

---

## Scalability Suggestions

### CSS
- Use CSS custom properties for ALL design decisions — never hardcode values
- Page-specific styles in `<style>` blocks in the page itself (not extra files)
- If a component is used on 3+ pages, move it to `zakay-core.css`

### PHP
- Add a `components/` folder for reusable PHP partials:
  ```
  components/
    nav.php         ← shared navigation
    footer.php      ← shared footer  
    vehicle-card.php ← reusable card template
    booking-modal.php ← shared booking form
  ```
- Use `include 'components/nav.php'` instead of copy-pasting HTML

### Database
- Add indexes on `motorcycle.status`, `bookings.user_id`, `bookings.motorcycle_id`
- Add a `reviews` table: `(id, booking_id, user_id, motorcycle_id, rating, comment)`
- Add `motorcycle.location` column to enable city-based filtering

### Performance
- Lazy-load vehicle images with `loading="lazy"`
- Cache dashboard stats in PHP sessions (refresh every 5 min)
- Minify `zakay-core.css` for production

### Security (already in v1, confirm in v2)
- CSRF tokens on all POST forms ✅
- PDO prepared statements ✅
- `session_regenerate_id()` on login ✅
- `.htaccess` blocking in uploads ✅
- `htmlspecialchars()` on all output ✅
