<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zakay — Unlock Endless Driving</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="Css/zakay-core.css">
    <!-- Poppins is already imported inside zakay-core.css -->

    <style>
        /* ================================================================
       HOMEPAGE — page-scoped styles only.
       All design tokens come from zakay-core.css.
       ================================================================ */

        /* ── [1] HEADER / NAV ──────────────────────────────────────── */
        .site-nav {
            position: sticky;
            top: 0;
            z-index: 200;
            height: var(--nav-h);
            background: var(--white);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            padding: 0 var(--pad-x);
            gap: 0;
            transition: box-shadow var(--t-base);
        }

        .site-nav.scrolled {
            box-shadow: var(--shadow-sm);
        }

        .nav-brand {
            flex-shrink: 0;
            margin-right: 20px;
            font-size: 1.3rem;
            font-weight: 800;
            letter-spacing: -.04em;
        }

        .nav-links {
            flex: 1;
            min-width: 0;
            display: flex;
            align-items: center;
            gap: 2px;
        }

        .nav-link {
            padding: 7px 12px;
            border-radius: var(--r-sm);
            font-size: var(--small);
            font-weight: 500;
            color: var(--text-muted);
            transition: all var(--t-fast);
        }

        .nav-link:hover {
            background: var(--gray-100);
            color: var(--text);
        }

        .nav-actions {
            flex-shrink: 0;
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-ham {
            display: none;
            flex-shrink: 0;
            margin-left: auto;
            width: 40px;
            height: 40px;
            border-radius: var(--r-sm);
            align-items: center;
            justify-content: center;
            background: var(--gray-100);
            border: 1px solid var(--border);
            color: var(--text);
            font-size: 1rem;
            cursor: pointer;
        }

        /* Mobile nav drawer */
        .mnav-overlay {
            position: fixed;
            inset: 0;
            z-index: 300;
            background: rgba(0, 0, 0, .4);
            backdrop-filter: blur(4px);
            opacity: 0;
            pointer-events: none;
            transition: opacity var(--t-base);
        }

        .mnav-overlay.open {
            opacity: 1;
            pointer-events: all;
        }

        .mnav {
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            width: min(300px, 85vw);
            z-index: 301;
            background: var(--white);
            display: flex;
            flex-direction: column;
            transform: translateX(100%);
            transition: transform var(--t-slow) var(--ease);
            box-shadow: var(--shadow-xl);
        }

        .mnav.open {
            transform: translateX(0);
        }

        .mnav-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 18px;
            border-bottom: 1px solid var(--border);
        }

        .mnav-logo {
            font-size: 1.2rem;
            font-weight: 800;
            letter-spacing: -.04em;
        }

        .mnav-x {
            width: 34px;
            height: 34px;
            border-radius: var(--r-sm);
            background: var(--gray-100);
            display: grid;
            place-items: center;
            color: var(--text);
            font-size: .85rem;
            cursor: pointer;
            border: none;
            transition: background var(--t-fast);
        }

        .mnav-x:hover {
            background: var(--gray-200);
        }

        .mnav-links {
            flex: 1;
            padding: 10px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .mnav-link {
            padding: 12px 14px;
            border-radius: var(--r-sm);
            font-size: .95rem;
            font-weight: 600;
            color: var(--text);
            display: block;
            transition: background var(--t-fast);
        }

        .mnav-link:hover {
            background: var(--gray-100);
        }

        .mnav-foot {
            padding: 14px 18px;
            border-top: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .mnav-foot .btn {
            justify-content: center;
        }

        /* ── [2] HERO ───────────────────────────────────────────────── */
        .hero {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: calc(100vh - var(--nav-h));
        }

        .hero-left {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: clamp(36px, 6vw, 80px) clamp(20px, 4vw, 52px) clamp(36px, 6vw, 80px) var(--pad-x);
        }

        .hero-right {
            background: var(--black);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: flex-end;
        }

        .hero-kicker {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: var(--micro);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .12em;
            color: var(--text-muted);
            margin-bottom: 16px;
        }

        .hero-kicker span {
            width: 26px;
            height: 1px;
            background: currentColor;
            display: block;
        }

        .hero-title {
            font-size: var(--h1);
            font-weight: 800;
            line-height: 1.02;
            letter-spacing: -.04em;
            margin-bottom: 18px;
        }

        .hero-title em {
            font-style: italic;
            font-weight: 300;
        }

        .hero-sub {
            font-size: var(--body-lg);
            color: var(--text-muted);
            line-height: 1.7;
            max-width: 400px;
            margin-bottom: 28px;
        }

        .hero-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 32px;
        }


        /* Right panel */
        .hero-right-grid {
            position: absolute;
            inset: 0;
            opacity: .035;
            background-image: linear-gradient(rgba(255, 255, 255, .8) 1px, transparent 1px), linear-gradient(90deg, rgba(255, 255, 255, .8) 1px, transparent 1px);
            background-size: 44px 44px;
            pointer-events: none;
        }

        .hero-car {
            width: 100%;
            position: relative;
            z-index: 1;
        }

        /* Floating cards */
        .hero-float {
            position: absolute;
            z-index: 2;
            border-radius: var(--r-md);
        }

        .hero-float-top {
            top: 40px;
            right: 32px;
            background: rgba(255, 255, 255, .07);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, .1);
            padding: 13px 17px;
            color: var(--white);
            min-width: 140px;
            animation: fadeUp .6s .4s both;
        }

        .hero-float-bot {
            bottom: 68px;
            left: 28px;
            background: var(--white);
            border-radius: var(--r-md);
            padding: 13px 15px;
            min-width: 180px;
            box-shadow: var(--shadow-xl);
            animation: fadeUp .6s .55s both;
        }

        .hf-num {
            font-size: 1.55rem;
            font-weight: 800;
            letter-spacing: -.04em;
        }

        .hf-lbl {
            font-size: var(--micro);
            text-transform: uppercase;
            letter-spacing: .1em;
            opacity: .5;
            margin-top: 2px;
        }

        .hf-icon {
            width: 32px;
            height: 32px;
            background: var(--black);
            border-radius: var(--r-sm);
            display: grid;
            place-items: center;
            color: var(--white);
            font-size: .75rem;
            margin-bottom: 8px;
        }

        .hf-badge-lbl {
            font-size: var(--micro);
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--text-muted);
        }

        .hf-badge-val {
            font-size: var(--small);
            font-weight: 700;
            color: var(--text);
            margin-top: 2px;
        }

        /* ── [3] BOOKING FORM ───────────────────────────────────────── */
        .booking-bar {
            background: var(--white);
            border: 1.5px solid var(--border);
            border-radius: var(--r-md);
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr auto;
            box-shadow: var(--shadow-md);
            max-width: 560px;
        }

        .booking-bar-seg {
            padding: 11px 14px;
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .booking-bar-seg:last-of-type {
            border-right: none;
        }

        .booking-bar-label {
            font-size: var(--micro);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--text-subtle);
            margin-bottom: 3px;
        }

        .booking-bar-input {
            border: none;
            outline: none;
            background: transparent;
            font-family: var(--font);
            font-size: var(--small);
            color: var(--text);
            font-weight: 500;
            width: 100%;
            min-width: 0;
        }

        .booking-bar-input::placeholder {
            color: var(--gray-400);
            font-weight: 400;
        }

        .booking-bar-cta {
            padding: 6px;
            display: flex;
            align-items: center;
            flex-shrink: 0;
        }

        .booking-bar-cta .btn {
            padding: 10px 16px;
            border-radius: var(--r-sm);
        }

        /* ── MARQUEE ─────────────────────────────────────────────────── */
        .marquee-strip {
            background: var(--black);
            overflow: hidden;
            padding: 16px 0;
            border-bottom: 1px solid #1a1a1a;
        }

        .marquee-track {
            display: flex;
            animation: marquee 28s linear infinite;
            white-space: nowrap;
        }

        .marquee-item {
            padding: 0 36px;
            font-size: var(--micro);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .14em;
            color: rgba(255, 255, 255, .35);
            display: flex;
            align-items: center;
            gap: 16px;
            flex-shrink: 0;
        }

        .marquee-item::after {
            content: '✦';
            color: rgba(255, 255, 255, .15);
            font-size: .55rem;
        }

        @keyframes marquee {
            from {
                transform: translateX(0)
            }

            to {
                transform: translateX(-50%)
            }
        }

        /* ── [4] FEATURED VEHICLES ───────────────────────────────────── */
        #vehicles {
            background: var(--gray-50);
            border-top: 1px solid var(--border);
        }

        .vehicles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 16px;
        }

        .vehicle-card {
            background: var(--white);
            border: 1.5px solid var(--border);
            border-radius: var(--r-lg);
            overflow: hidden;
            transition: all var(--t-base) var(--ease);
        }

        .vehicle-card:hover {
            border-color: var(--gray-300);
            box-shadow: var(--shadow-md);
            transform: translateY(-3px);
        }

        .vehicle-card-img {
            aspect-ratio: 16/10;
            overflow: hidden;
            background: var(--gray-100);
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .vehicle-card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .5s;
        }

        .vehicle-card:hover .vehicle-card-img img {
            transform: scale(1.05);
        }

        .vehicle-card-tag {
            position: absolute;
            top: 10px;
            left: 10px;
            background: var(--black);
            color: var(--white);
            font-size: var(--micro);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .07em;
            padding: 3px 8px;
            border-radius: var(--r-xs);
        }

        .vehicle-card-body {
            padding: 16px;
        }

        .vehicle-card-name {
            font-size: var(--body-lg);
            font-weight: 700;
            letter-spacing: -.02em;
            margin-bottom: 7px;
        }

        .vehicle-card-specs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 12px;
        }

        .vehicle-spec-item {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: var(--micro);
            font-weight: 500;
            color: var(--text-muted);
        }

        .vehicle-spec-item i {
            font-size: .65rem;
        }

        .vehicle-card-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 12px;
            border-top: 1px solid var(--border);
        }

        .vehicle-price-val {
            font-size: var(--h4);
            font-weight: 800;
            letter-spacing: -.03em;
        }

        .vehicle-price-unit {
            font-size: var(--micro);
            color: var(--text-muted);
        }

        /* ── [5] VEHICLE CATEGORIES ──────────────────────────────────── */
        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 12px;
        }

        .category-card {
            border: 1.5px solid var(--border);
            border-radius: var(--r-lg);
            padding: 18px 14px;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 9px;
            background: var(--white);
            cursor: pointer;
            user-select: none;
            transition: all var(--t-base);
        }

        .category-card:hover {
            border-color: var(--black);
            box-shadow: var(--shadow-sm);
        }

        .category-card.is-active {
            background: var(--black);
            border-color: var(--black);
        }

        .category-icon-wrap {
            width: 40px;
            height: 40px;
            background: var(--gray-100);
            border-radius: var(--r-sm);
            display: grid;
            place-items: center;
            transition: background var(--t-fast);
        }

        .category-card.is-active .category-icon-wrap {
            background: rgba(255, 255, 255, .1);
        }

        .category-icon {
            font-size: 1rem;
            color: var(--text);
            transition: color var(--t-fast);
        }

        .category-card.is-active .category-icon {
            color: var(--white);
        }

        .category-name {
            font-size: var(--small);
            font-weight: 700;
            color: var(--text);
        }

        .category-count {
            font-size: var(--micro);
            color: var(--text-muted);
        }

        .category-card.is-active .category-name,
        .category-card.is-active .category-count {
            color: var(--white);
        }

        /* ── [6] WHY CHOOSE US ───────────────────────────────────────── */
        #why-us {
            background: var(--white);
            border-top: 1px solid var(--border);
        }

        .why-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }

        .why-card {
            border: 1.5px solid var(--border);
            border-radius: var(--r-lg);
            padding: 28px 22px;
            background: var(--white);
            transition: box-shadow var(--t-base), border-color var(--t-base);
        }

        .why-card:hover {
            box-shadow: var(--shadow-sm);
            border-color: var(--gray-300);
        }

        .why-icon-wrap {
            width: 48px;
            height: 48px;
            border-radius: var(--r-sm);
            background: var(--gray-100);
            display: grid;
            place-items: center;
            font-size: 1.2rem;
            margin-bottom: 16px;
        }

        .why-card-title {
            font-size: var(--body-lg);
            font-weight: 700;
            margin-bottom: 8px;
        }

        .why-card-text {
            font-size: var(--small);
            color: var(--text-muted);
            line-height: 1.75;
        }

        /* ── [7] HOW IT WORKS ────────────────────────────────────────── */
        #how-it-works {
            background: var(--black);
        }

        .hiw-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1px;
            background: rgba(255, 255, 255, .07);
            border: 1px solid rgba(255, 255, 255, .07);
            border-radius: var(--r-lg);
            overflow: hidden;
        }

        .hiw-step {
            background: var(--black);
            padding: 32px 26px;
            transition: background var(--t-base);
        }

        .hiw-step:hover {
            background: var(--gray-900);
        }

        .hiw-step-num {
            font-size: 4rem;
            font-weight: 900;
            letter-spacing: -.06em;
            color: rgba(255, 255, 255, .04);
            line-height: 1;
            margin-bottom: 12px;
            user-select: none;
        }

        .hiw-step-icon {
            width: 42px;
            height: 42px;
            background: rgba(255, 255, 255, .08);
            border-radius: var(--r-sm);
            display: grid;
            place-items: center;
            color: var(--white);
            font-size: .95rem;
            margin-bottom: 16px;
        }

        .hiw-step-title {
            font-size: var(--body-lg);
            font-weight: 700;
            color: var(--white);
            margin-bottom: 7px;
        }

        .hiw-step-text {
            font-size: var(--small);
            color: rgba(255, 255, 255, .38);
            line-height: 1.75;
        }

        /* ── [8] REVIEWS ─────────────────────────────────────────────── */
        .reviews-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 16px;
        }

        .review-card {
            background: var(--white);
            border: 1.5px solid var(--border);
            border-radius: var(--r-lg);
            padding: 26px;
            transition: box-shadow var(--t-base), border-color var(--t-base);
        }

        .review-card:hover {
            box-shadow: var(--shadow-md);
            border-color: var(--gray-300);
        }

        .review-stars {
            display: flex;
            gap: 2px;
            color: var(--black);
            font-size: .72rem;
            margin-bottom: 12px;
        }

        .review-text {
            font-size: var(--body);
            line-height: 1.8;
            color: var(--text-muted);
            margin-bottom: 20px;
        }

        .review-author {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .review-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--gray-200);
            display: grid;
            place-items: center;
            font-weight: 700;
            color: var(--text);
            font-size: var(--small);
            flex-shrink: 0;
        }

        .review-name {
            font-weight: 700;
            font-size: var(--small);
        }

        .review-role {
            font-size: var(--micro);
            color: var(--text-muted);
        }

        /* ── CTA BAND ────────────────────────────────────────────────── */
        .cta-band {
            background: var(--black);
            color: var(--white);
            padding: clamp(48px, 8vw, 96px) var(--pad-x);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 28px;
            flex-wrap: wrap;
            position: relative;
            overflow: hidden;
        }

        .cta-band::after {
            content: 'ZAKAY';
            position: absolute;
            right: 4%;
            top: 50%;
            transform: translateY(-50%);
            font-size: 13vw;
            font-weight: 900;
            letter-spacing: -.06em;
            color: rgba(255, 255, 255, .025);
            line-height: 1;
            user-select: none;
            pointer-events: none;
        }

        .cta-title {
            font-size: var(--h2);
            font-weight: 800;
            letter-spacing: -.04em;
            line-height: 1.1;
        }

        .cta-sub {
            font-size: var(--body);
            color: rgba(255, 255, 255, .45);
            margin-top: 7px;
            max-width: 460px;
        }

        /* ── [9] SPECIAL OFFERS ──────────────────────────────────────── */
        #offers {
            background: var(--gray-50);
            border-top: 1px solid var(--border);
        }

        .offers-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 16px;
        }

        .offer-card {
            background: var(--white);
            border: 1.5px solid var(--border);
            border-radius: var(--r-lg);
            overflow: hidden;
            transition: all var(--t-base);
        }

        .offer-card:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-3px);
        }

        .offer-card-accent {
            background: var(--black);
            color: var(--white);
            padding: 10px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .offer-badge {
            font-size: var(--micro);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .1em;
        }

        .offer-expiry {
            font-size: var(--micro);
            color: rgba(255, 255, 255, .45);
        }

        .offer-card-body {
            padding: 20px 18px;
        }

        .offer-title {
            font-size: var(--body-lg);
            font-weight: 700;
            margin-bottom: 6px;
        }

        .offer-desc {
            font-size: var(--small);
            color: var(--text-muted);
            line-height: 1.7;
            margin-bottom: 16px;
        }

        .offer-card-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .offer-discount {
            font-size: var(--h3);
            font-weight: 800;
            letter-spacing: -.04em;
        }

        /* ── [10] CONTACT ────────────────────────────────────────────── */
        #contact {
            border-top: 1px solid var(--border);
        }

        .contact-layout {
            display: grid;
            grid-template-columns: 1fr 1.3fr;
            gap: 40px;
            align-items: start;
        }

        .contact-info-stack {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .contact-info-card {
            background: var(--white);
            border: 1.5px solid var(--border);
            border-radius: var(--r-lg);
            padding: 20px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }

        .contact-info-icon {
            width: 42px;
            height: 42px;
            background: var(--black);
            border-radius: var(--r-sm);
            display: grid;
            place-items: center;
            color: var(--white);
            font-size: .9rem;
            flex-shrink: 0;
        }

        .contact-info-label {
            font-size: var(--micro);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--text-muted);
            margin-bottom: 4px;
        }

        .contact-info-value {
            font-size: var(--body);
            font-weight: 600;
        }

        .contact-info-value a {
            color: var(--text);
            transition: color var(--t-fast);
        }

        .contact-info-value a:hover {
            color: var(--gray-600);
        }

        .map-wrapper {
            border-radius: var(--r-lg);
            overflow: hidden;
            border: 1.5px solid var(--border);
            aspect-ratio: 4/3;
            background: var(--gray-100);
            display: grid;
            place-items: center;
        }

        .map-wrapper iframe {
            width: 100%;
            height: 100%;
            border: none;
            display: block;
        }

        .map-placeholder {
            text-align: center;
            color: var(--text-muted);
            padding: 32px;
        }

        .map-placeholder i {
            font-size: 2.5rem;
            opacity: .15;
            display: block;
            margin-bottom: 12px;
        }

        /* ── FAQ ─────────────────────────────────────────────────────── */
        .faq-list {
            max-width: 700px;
            margin: 0 auto;
        }

        .faq-item {
            border-bottom: 1px solid var(--border);
        }

        .faq-q {
            width: 100%;
            padding: 17px 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            font-size: var(--body);
            font-weight: 600;
            color: var(--text);
            text-align: left;
            cursor: pointer;
            background: none;
            border: none;
            font-family: var(--font);
        }

        .faq-q i {
            font-size: .72rem;
            color: var(--text-muted);
            transition: transform var(--t-base);
            flex-shrink: 0;
        }

        .faq-item.open .faq-q i {
            transform: rotate(180deg);
        }

        .faq-a {
            font-size: var(--body);
            color: var(--text-muted);
            line-height: 1.8;
            padding-bottom: 17px;
            display: none;
        }

        .faq-item.open .faq-a {
            display: block;
        }

        /* ── [11] FOOTER ─────────────────────────────────────────────── */
        .site-footer {
            background: var(--black);
            color: var(--white);
        }

        .footer-inner {
            padding: clamp(48px, 7vw, 80px) var(--pad-x) 0;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.4fr repeat(3, 1fr);
            gap: 40px;
        }

        .footer-brand {
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: -.04em;
            color: var(--white);
            margin-bottom: 12px;
        }

        .footer-tagline {
            font-size: var(--small);
            color: rgba(255, 255, 255, .4);
            line-height: 1.7;
            max-width: 240px;
        }

        .footer-social {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .footer-social a {
            width: 34px;
            height: 34px;
            border-radius: var(--r-sm);
            background: rgba(255, 255, 255, .07);
            border: 1px solid rgba(255, 255, 255, .1);
            display: grid;
            place-items: center;
            color: rgba(255, 255, 255, .5);
            font-size: .8rem;
            transition: all var(--t-fast);
        }

        .footer-social a:hover {
            background: rgba(255, 255, 255, .14);
            color: var(--white);
        }

        .footer-col h5 {
            font-size: var(--small);
            font-weight: 700;
            color: rgba(255, 255, 255, .6);
            text-transform: uppercase;
            letter-spacing: .1em;
            margin-bottom: 16px;
        }

        .footer-col ul {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .footer-col a {
            font-size: var(--small);
            color: rgba(255, 255, 255, .35);
            transition: color var(--t-fast);
        }

        .footer-col a:hover {
            color: var(--white);
        }

        .footer-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            padding: 20px 0;
            margin-top: 48px;
            border-top: 1px solid rgba(255, 255, 255, .07);
            font-size: var(--micro);
            color: rgba(255, 255, 255, .25);
        }

        /* ── SCROLL REVEAL & ANIMATIONS ──────────────────────────────── */
        .reveal {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity .55s var(--ease), transform .55s var(--ease);
        }

        .reveal.visible {
            opacity: 1;
            transform: none;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(20px)
            }

            to {
                opacity: 1;
                transform: none
            }
        }

        .anim-fade-up {
            animation: fadeUp .6s var(--ease) both;
        }

        .anim-delay-1 {
            animation-delay: .1s;
        }

        .anim-delay-2 {
            animation-delay: .2s;
        }

        .anim-delay-3 {
            animation-delay: .3s;
        }

        .anim-delay-4 {
            animation-delay: .45s;
        }

        /* ── RESPONSIVE ──────────────────────────────────────────────── */
        @media (max-width: 1024px) {
            .footer-grid {
                grid-template-columns: 1fr 1fr;
                gap: 32px;
            }
        }

        @media (max-width: 900px) {
            .hero {
                grid-template-columns: 1fr;
                min-height: auto;
            }

            .hero-right {
                height: 280px;
            }

            .hero-left {
                padding: 36px var(--pad-x);
            }

            .hero-sub {
                max-width: 100%;
            }

            .hero-float-top,
            .hero-float-bot {
                display: none;
            }

            .contact-layout {
                grid-template-columns: 1fr;
            }

            .nav-links,
            .nav-actions {
                display: none !important;
            }

            .nav-ham {
                display: flex !important;
            }

            .nav-brand {
                margin-right: 0;
            }
        }

        @media (max-width: 768px) {
            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }

            .footer-brand-col {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 600px) {
            .booking-bar {
                grid-template-columns: 1fr;
            }

            .booking-bar-seg {
                border-right: none;
                border-bottom: 1px solid var(--border);
            }

            .booking-bar-seg:last-of-type {
                border-bottom: none;
            }

            .booking-bar-cta .btn {
                width: 100%;
                justify-content: center;
            }

            .cta-band::after {
                display: none;
            }

            .hero-actions {
                flex-direction: column;
            }

            .hero-actions .btn {
                width: 100%;
                justify-content: center;
            }

            .hiw-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .footer-grid {
                grid-template-columns: 1fr;
            }

            .footer-bottom {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <!-- ════════════════════════════════════════════════════════════
     [1] HEADER — Logo + Navigation
     ════════════════════════════════════════════════════════════ -->
    <header id="site-header">
        <nav class="site-nav" id="mainNav" role="navigation" aria-label="Main navigation">

            <a href="index.php" class="nav-brand" aria-label="Zakay home">Zakay</a>

            <div class="nav-links">
                <a href="#how-it-works" class="nav-link">How It Works</a>
                <a href="#vehicles" class="nav-link">Browse</a>
                <a href="#categories" class="nav-link">Categories</a>
                <a href="#faq" class="nav-link">FAQ</a>
                <a href="#contact" class="nav-link">Contact</a>
            </div>

            <div class="nav-actions">
                <a href="sign_in.php" class="btn btn-ghost btn-sm">Sign In</a>
                <a href="sign_up.php" class="btn btn-primary btn-sm">Get Started</a>
            </div>

            <button class="nav-ham" id="hamBtn" aria-label="Open menu" aria-expanded="false" aria-controls="mobileNav">
                <i class="fas fa-bars" aria-hidden="true"></i>
            </button>
        </nav>

        <!-- Mobile overlay -->
        <div class="mnav-overlay" id="mnavOverlay" onclick="closeNav()" aria-hidden="true"></div>

        <!-- Mobile drawer -->
        <div class="mnav" id="mobileNav" role="dialog" aria-modal="true" aria-label="Mobile navigation">
            <div class="mnav-head">
                <span class="mnav-logo">Zakay</span>
                <button class="mnav-x" onclick="closeNav()" aria-label="Close menu">
                    <i class="fas fa-xmark" aria-hidden="true"></i>
                </button>
            </div>
            <nav class="mnav-links">
                <a href="#how-it-works" class="mnav-link" onclick="closeNav()">How It Works</a>
                <a href="#vehicles" class="mnav-link" onclick="closeNav()">Browse Vehicles</a>
                <a href="#categories" class="mnav-link" onclick="closeNav()">Categories</a>
                <a href="#offers" class="mnav-link" onclick="closeNav()">Special Offers</a>
                <a href="#faq" class="mnav-link" onclick="closeNav()">FAQ</a>
                <a href="#contact" class="mnav-link" onclick="closeNav()">Contact</a>
            </nav>
            <div class="mnav-foot">
                <a href="sign_in.php" class="btn btn-outline">Sign In</a>
                <a href="sign_up.php" class="btn btn-primary">Get Started</a>
            </div>
        </div>
    </header>


    <!-- ════════════════════════════════════════════════════════════
     [2] HERO SECTION — Headline + CTA + Visual Panel
     ════════════════════════════════════════════════════════════ -->
    <section id="hero" class="hero" aria-label="Hero">

        <!-- Left: text + booking form -->
        <div class="hero-left">

            <div class="hero-kicker anim-fade-up">
                <span aria-hidden="true"></span>Local rental platform
            </div>

            <h1 class="hero-title anim-fade-up anim-delay-1">
                Unlock<br><em>Endless</em><br>Driving.
            </h1>

            <p class="hero-sub anim-fade-up anim-delay-2">
                Browse locally-owned cars and motorcycles. Book in minutes. Drive on your own terms.
            </p>

            <div class="hero-actions anim-fade-up anim-delay-3">
                <a href="sign_up.php" class="btn btn-primary btn-lg btn-pill">
                    Rent a Vehicle <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </a>
                <a href="#how-it-works" class="btn btn-ghost btn-lg btn-pill">How it works</a>
            </div>

            <!-- ── [3] BOOKING FORM (embedded in hero) ───────────────── -->
            <div class="booking-bar anim-fade-up anim-delay-4" role="search" aria-label="Vehicle search">
                <div class="booking-bar-seg">
                    <div class="booking-bar-label">Location</div>
                    <input class="booking-bar-input" type="text" placeholder="City or area" aria-label="Location">
                </div>
                <div class="booking-bar-seg">
                    <div class="booking-bar-label">Pick-Up</div>
                    <input class="booking-bar-input" type="date" id="sFrom" aria-label="Pick-up date">
                </div>
                <div class="booking-bar-seg">
                    <div class="booking-bar-label">Return</div>
                    <input class="booking-bar-input" type="date" id="sTo" aria-label="Return date">
                </div>
                <div class="booking-bar-cta">
                    <a href="sign_in.php" class="btn btn-primary" aria-label="Search vehicles">
                        <i class="fas fa-search" aria-hidden="true"></i>
                    </a>
                </div>
            </div>


        </div>

        <!-- Right: black visual panel -->
        <div class="hero-right" aria-hidden="true">
            <div class="hero-right-grid"></div>

            <!-- SVG wireframe car illustration (original, preserved exactly) -->
            <svg class="hero-car" viewBox="0 0 700 440" xmlns="http://www.w3.org/2000/svg" fill="none">
                <ellipse cx="350" cy="400" rx="290" ry="26" fill="rgba(255,255,255,.03)" />
                <path d="M100 280 Q130 230 220 200 L290 170 Q340 150 420 148 L510 158 Q575 168 608 210 L625 280 Z"
                    fill="rgba(255,255,255,.12)" />
                <path d="M240 200 Q276 162 338 148 Q400 134 460 158 L475 200 Z" fill="rgba(255,255,255,.18)" />
                <path d="M258 200 Q285 168 330 154 L362 148 L368 200 Z" fill="rgba(255,255,255,.22)" />
                <path d="M380 200 L384 148 Q418 148 448 160 L468 200 Z" fill="rgba(255,255,255,.18)" />
                <path d="M100 280 Q130 230 220 200 L475 200 L625 280" stroke="rgba(255,255,255,.2)" stroke-width="1.5"
                    fill="none" />
                <rect x="94" y="278" width="538" height="26" rx="13" fill="rgba(0,0,0,.6)" />
                <circle cx="195" cy="315" r="44" fill="rgba(255,255,255,.06)" stroke="rgba(255,255,255,.15)"
                    stroke-width="1.5" />
                <circle cx="195" cy="315" r="26" fill="rgba(255,255,255,.04)" stroke="rgba(255,255,255,.1)" />
                <circle cx="195" cy="315" r="9" fill="rgba(255,255,255,.15)" />
                <circle cx="535" cy="315" r="44" fill="rgba(255,255,255,.06)" stroke="rgba(255,255,255,.15)"
                    stroke-width="1.5" />
                <circle cx="535" cy="315" r="26" fill="rgba(255,255,255,.04)" stroke="rgba(255,255,255,.1)" />
                <circle cx="535" cy="315" r="9" fill="rgba(255,255,255,.15)" />
                <ellipse cx="612" cy="244" rx="13" ry="9" fill="rgba(255,255,255,.5)" opacity=".6" />
            </svg>

            <!-- Floating rating card — top right -->
            <div class="hero-float hero-float-top">
                <div class="hf-num">4.9★</div>
                <div class="hf-lbl">Avg host rating</div>
            </div>

            <!-- Floating trust badge — bottom left -->
            <div class="hero-float hero-float-bot">
                <div class="hf-icon"><i class="fas fa-shield-halved" aria-hidden="true"></i></div>
                <div class="hf-badge-lbl">Verified Hosts</div>
                <div class="hf-badge-val">ID Checked &amp; Trusted</div>
            </div>
        </div>
    </section>


    <!-- ════════════════════════════════════════════════════════════
     MARQUEE STRIP — Scrolling keyword belt
     ════════════════════════════════════════════════════════════ -->
    <div class="marquee-strip" aria-hidden="true">
        <div class="marquee-track">
            <?php
            $items = ['Cars', 'Motorcycles', 'SUVs', 'Daily Rentals', 'Weekend Trips', 'City Rides', 'Long Drives', 'Verified Hosts', 'Instant Booking', 'Free Cancellation'];
            foreach (array_merge($items, $items, $items) as $item) {
                echo "<div class='marquee-item'>$item</div>";
            }
            ?>
  </div>
</div>


<!-- ════════════════════════════════════════════════════════════
     [4] FEATURED VEHICLES — Available vehicle cards
     ════════════════════════════════════════════════════════════ -->
<section id="vehicles" class="section" aria-labelledby="vehicles-heading">
  <div class="container">

    <div class="flex-between" style="margin-bottom:24px;flex-wrap:wrap;gap:12px">
      <div>
        <div class="section-label">Featured picks</div>
        <h2 id="vehicles-heading" class="text-h2">Available now</h2>
      </div>
      <a href="sign_in.php" class="btn btn-ghost btn-sm">
        See all <i class="fas fa-arrow-right" aria-hidden="true"></i>
      </a>
    </div>

    <div class="vehicles-grid">
      <?php
      /*
       * WIRE UP TO DB — replace $demos with a real query:
       *   require_once "includes/db.php";
       *   $con  = dbConnect();
       *   $stmt = $con->query("SELECT m.*, mi.image_path
       *     FROM motorcycle m
       *     LEFT JOIN motorcycle_images mi ON m.id = mi.motorcycle_id AND mi.is_main = 1
       *     WHERE m.status = 'Available' ORDER BY m.id DESC LIMIT 6");
       *   $demos = $stmt->fetchAll(PDO::FETCH_ASSOC);
       *   Then map: $d[0]=$v['name'], $d[1]=$v['type'], $d[2]=$v['location'],
       *             $d[3]='₱'.number_format($v['price']), $d[4]=$v['fuel'], $d[5]='fa-car'
       */
      $demos = [
          ['Honda CB500F', 'Motorcycle', 'Legazpi City', '₱600', 'Automatic', 'fa-motorcycle'],
          ['Toyota Vios G', 'Car', 'Tabaco City', '₱1,200', 'Automatic', 'fa-car'],
          ['Kawasaki Z400', 'Motorcycle', 'Daraga', '₱800', 'Manual', 'fa-motorcycle'],
          ['Mitsubishi Xpander', 'SUV', 'Legazpi City', '₱2,200', 'Automatic', 'fa-van-shuttle'],
          ['Yamaha NMAX 155', 'Motorcycle', 'Sto. Domingo', '₱450', 'Automatic', 'fa-motorcycle'],
          ['Ford Ranger Raptor', 'Truck', 'Camalig', '₱2,800', 'Manual', 'fa-truck'],
      ];
      foreach ($demos as $i => $d):
          ?>
          <div class="vehicle-card reveal" style="animation-delay:<?= $i * 0.07 ?>s">
            <div class="vehicle-card-img">
              <!-- Replace icon with <img src="..."> when image_path is available from DB -->
              <i class="fas <?= $d[5] ?>" style="font-size:2.6rem;color:var(--gray-300)" aria-hidden="true"></i>
              <div class="vehicle-card-tag"><?= $d[1] ?></div>
            </div>
            <div class="vehicle-card-body">
              <div class="vehicle-card-name"><?= $d[0] ?></div>
              <div class="vehicle-card-specs">
                <div class="vehicle-spec-item"><i class="fas fa-location-dot" aria-hidden="true"></i><?= $d[2] ?></div>
                <div class="vehicle-spec-item"><i class="fas fa-gear" aria-hidden="true"></i><?= $d[4] ?></div>
                <div class="vehicle-spec-item" aria-label="5 star rating">★★★★★</div>
              </div>
              <div class="vehicle-card-foot">
                <div>
                  <div class="vehicle-price-val"><?= $d[3] ?></div>
                  <div class="vehicle-price-unit">per 12 hrs</div>
                </div>
                <a href="sign_in.php" class="btn btn-primary btn-sm">Book</a>
              </div>
            </div>
          </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>


<!-- ════════════════════════════════════════════════════════════
     [5] VEHICLE CATEGORIES — Type filter chips
     ════════════════════════════════════════════════════════════ -->
<section id="categories" class="section" aria-labelledby="categories-heading">
  <div class="container">

    <div class="flex-between" style="margin-bottom:24px;flex-wrap:wrap;gap:12px">
      <div>
        <div class="section-label">Browse by type</div>
        <h2 id="categories-heading" class="text-h2">What are you looking for?</h2>
      </div>
      <a href="sign_in.php" class="btn btn-outline btn-sm">
        View all <i class="fas fa-arrow-right" aria-hidden="true"></i>
      </a>
    </div>

    <div class="categories-grid" role="list">
      <?php
      $categories = [
          ['icon' => 'fa-border-all', 'name' => 'All', 'count' => 'Everything', 'active' => true],
          ['icon' => 'fa-car', 'name' => 'Cars', 'count' => 'Sedans & hatchbacks', 'active' => false],
          ['icon' => 'fa-motorcycle', 'name' => 'Motorcycles', 'count' => 'Sport & commuter', 'active' => false],
          ['icon' => 'fa-truck-monster', 'name' => 'SUVs', 'count' => 'Family & adventure', 'active' => false],
          ['icon' => 'fa-van-shuttle', 'name' => 'Vans', 'count' => 'Group travel', 'active' => false],
      ];
      foreach ($categories as $cat):
          ?>
          <div class="category-card reveal <?= $cat['active'] ? 'is-active' : '' ?>"
               role="listitem"
               onclick="setCategory(this)"
               tabindex="0"
               aria-pressed="<?= $cat['active'] ? 'true' : 'false' ?>">
            <div class="category-icon-wrap">
              <i class="fas <?= $cat['icon'] ?> category-icon" aria-hidden="true"></i>
            </div>
            <div class="category-name"><?= $cat['name'] ?></div>
            <div class="category-count"><?= $cat['count'] ?></div>
          </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>


<!-- ════════════════════════════════════════════════════════════
     [6] WHY CHOOSE US — Trust & benefit cards
     ════════════════════════════════════════════════════════════ -->
<section id="why-us" class="section" aria-labelledby="why-heading">
  <div class="container">

    <div class="text-center" style="margin-bottom:44px">
      <div class="section-label" style="justify-content:center">Why Zakay</div>
      <h2 id="why-heading" class="text-h2">The smarter way to rent</h2>
      <p class="text-body text-muted" style="margin-top:10px;max-width:520px;margin-left:auto;margin-right:auto">
        We built Zakay so every renter and every host has a safe, simple, and rewarding experience — from the first search to the final drop-off.
      </p>
    </div>

    <div class="why-grid">
      <?php
      $benefits = [
          ['icon' => 'fa-shield-halved', 'title' => 'Verified Hosts', 'text' => 'Every vehicle host is ID-checked and reviewed. You always know who you\'re renting from before you confirm.'],
          ['icon' => 'fa-bolt', 'title' => 'Instant Booking', 'text' => 'No waiting for approvals. Select your vehicle, confirm your dates, and get the keys — all in under two minutes.'],
          ['icon' => 'fa-peso-sign', 'title' => 'Transparent Pricing', 'text' => 'What you see is what you pay. No hidden fees, no surprise charges at pickup. Full breakdown before you book.'],
          ['icon' => 'fa-headset', 'title' => '24/7 Support', 'text' => 'Our local support team is available around the clock via chat to help with any issue during your trip.'],
      ];
      foreach ($benefits as $i => $b):
          ?>
          <div class="why-card reveal" style="animation-delay:<?= $i * 0.1 ?>s">
            <div class="why-icon-wrap">
              <i class="fas <?= $b['icon'] ?>" aria-hidden="true"></i>
            </div>
            <div class="why-card-title"><?= $b['title'] ?></div>
            <p class="why-card-text"><?= $b['text'] ?></p>
          </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>


<!-- ════════════════════════════════════════════════════════════
     [7] HOW IT WORKS — Numbered steps (black bg)
     ════════════════════════════════════════════════════════════ -->
<section id="how-it-works" class="section" aria-labelledby="hiw-heading">
  <div class="container">

    <div class="text-center" style="margin-bottom:44px">
      <div class="section-label" style="color:rgba(255,255,255,.3);justify-content:center">Simple process</div>
      <h2 id="hiw-heading" class="text-h2" style="color:var(--white)">Rent in 3 steps</h2>
    </div>

    <div class="hiw-grid" role="list">
      <?php
      $steps = [
          ['num' => '01', 'icon' => 'fa-magnifying-glass', 'title' => 'Search & Filter', 'text' => 'Enter your city and dates. Browse hundreds of verified vehicles nearby.'],
          ['num' => '02', 'icon' => 'fa-calendar-check', 'title' => 'Book Instantly', 'text' => 'Select your vehicle, choose pickup details, confirm in under two minutes.'],
          ['num' => '03', 'icon' => 'fa-key', 'title' => 'Pick Up & Drive', 'text' => 'Meet your host, get the keys, and go. Return and leave a review.'],
          ['num' => '04', 'icon' => 'fa-peso-sign', 'title' => 'Earn as a Host', 'text' => 'List your idle vehicle and earn passive income from local renters.'],
      ];
      foreach ($steps as $step):
          ?>
          <div class="hiw-step reveal" role="listitem">
            <div class="hiw-step-num" aria-hidden="true"><?= $step['num'] ?></div>
            <div class="hiw-step-icon" aria-hidden="true">
              <i class="fas <?= $step['icon'] ?>"></i>
            </div>
            <div class="hiw-step-title"><?= $step['title'] ?></div>
            <p class="hiw-step-text"><?= $step['text'] ?></p>
          </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>


<!-- ════════════════════════════════════════════════════════════
     [8] REVIEWS — Testimonial cards
     ════════════════════════════════════════════════════════════ -->
<section id="reviews" class="section" aria-labelledby="reviews-heading">
  <div class="container">

    <div class="text-center" style="margin-bottom:36px">
      <div class="section-label" style="justify-content:center">Social proof</div>
      <h2 id="reviews-heading" class="text-h2">What our customers say</h2>
    </div>

    <div class="reviews-grid">
      <?php
      /*
       * WIRE UP TO DB:
       *   $revStmt = $con->query("SELECT r.*, u.username FROM reviews r
       *     JOIN users u ON u.id = r.user_id
       *     WHERE r.is_visible = 1 ORDER BY r.created_at DESC LIMIT 3");
       *   Replace $reviewCards with $revStmt->fetchAll(PDO::FETCH_ASSOC)
       */
      $reviewCards = [
          ['initials' => 'IR', 'name' => 'Isram R.', 'role' => 'Frequent renter', 'text' => '"Excellent service. The car was spotless, the host was on time, and the whole process took less than 5 minutes to book."'],
          ['initials' => 'JL', 'name' => 'Jhon L.', 'role' => 'Vehicle host', 'text' => '"I listed my car on Zakay and already earned back my monthly amortization. The dashboard is incredibly easy to use."'],
          ['initials' => 'AA', 'name' => 'Abdullah A.', 'role' => 'Adventure renter', 'text' => '"Rented a motorcycle for a weekend trip. Pickup was seamless and the bike was in perfect condition."'],
      ];
      foreach ($reviewCards as $i => $r):
          ?>
          <div class="review-card reveal" style="animation-delay:<?= $i * 0.1 ?>s">
            <div class="review-stars" aria-label="5 out of 5 stars">★★★★★</div>
            <p class="review-text"><?= $r['text'] ?></p>
            <div class="review-author">
              <div class="review-avatar" aria-hidden="true"><?= $r['initials'] ?></div>
              <div>
                <div class="review-name"><?= $r['name'] ?></div>
                <div class="review-role"><?= $r['role'] ?></div>
              </div>
            </div>
          </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>


<!-- ════════════════════════════════════════════════════════════
     CTA BAND — Own a vehicle? Start earning today.
     ════════════════════════════════════════════════════════════ -->
<div class="cta-band" role="complementary" aria-label="Host call to action">
  <div>
    <h2 class="cta-title">Own a vehicle?<br>Start earning today.</h2>
    <p class="cta-sub">List your car or motorcycle and earn from local renters. Join 500+ hosts in Albay.</p>
  </div>
  <a href="sign_up.php" class="btn btn-white btn-lg btn-pill" style="flex-shrink:0;position:relative;z-index:1">
    List Your Vehicle <i class="fas fa-arrow-right" aria-hidden="true"></i>
  </a>
</div>


<!-- ════════════════════════════════════════════════════════════
     [9] SPECIAL OFFERS — Deal / promo cards
     ════════════════════════════════════════════════════════════ -->
<section id="offers" class="section" aria-labelledby="offers-heading">
  <div class="container">

    <div class="flex-between" style="margin-bottom:24px;flex-wrap:wrap;gap:12px">
      <div>
        <div class="section-label">Limited deals</div>
        <h2 id="offers-heading" class="text-h2">Special offers</h2>
      </div>
    </div>

    <div class="offers-grid">
      <?php
      $offers = [
          [
              'badge' => 'Weekend Deal',
              'expiry' => 'Every Sunday',
              'title' => 'Weekend Motorcycle Promo',
              'desc' => 'Book any motorcycle for Saturday–Sunday and get 20% off the total rental. Valid for all available bikes in Legazpi City.',
              'discount' => '–20%',
          ],
          [
              'badge' => 'First Ride',
              'expiry' => 'New accounts only',
              'title' => 'First-Time Renter Discount',
              'desc' => 'New to Zakay? Get ₱200 off your first booking — no minimum spend, any vehicle, any location in Albay.',
              'discount' => '₱200 OFF',
          ],
          [
              'badge' => 'Long Trip',
              'expiry' => 'Rolling offer',
              'title' => '3-Day Car Rental Bundle',
              'desc' => 'Rent any car for 3 consecutive days and save 15% automatically at checkout. Perfect for out-of-town road trips.',
              'discount' => '–15%',
          ],
      ];
      foreach ($offers as $i => $o):
          ?>
          <div class="offer-card reveal" style="animation-delay:<?= $i * 0.1 ?>s">
            <div class="offer-card-accent">
              <span class="offer-badge"><?= $o['badge'] ?></span>
              <span class="offer-expiry"><?= $o['expiry'] ?></span>
            </div>
            <div class="offer-card-body">
              <div class="offer-title"><?= $o['title'] ?></div>
              <p class="offer-desc"><?= $o['desc'] ?></p>
              <div class="offer-card-foot">
                <div class="offer-discount"><?= $o['discount'] ?></div>
                <a href="sign_up.php" class="btn btn-primary btn-sm">Claim</a>
              </div>
            </div>
          </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>


<!-- ════════════════════════════════════════════════════════════
     [10] CONTACT SECTION — Info cards + Map embed
     ════════════════════════════════════════════════════════════ -->
<section id="contact" class="section" aria-labelledby="contact-heading">
  <div class="container">

    <div class="text-center" style="margin-bottom:44px">
      <div class="section-label" style="justify-content:center">Get in touch</div>
      <h2 id="contact-heading" class="text-h2">We're here to help</h2>
    </div>

    <div class="contact-layout">

      <!-- Left: contact info cards -->
      <div class="contact-info-stack">

        <div class="contact-info-card reveal">
          <div class="contact-info-icon" aria-hidden="true"><i class="fas fa-phone"></i></div>
          <div>
            <div class="contact-info-label">Phone</div>
            <div class="contact-info-value">
              <a href="tel:+63XXXXXXXXXX">+63 XXX XXX XXXX</a>
            </div>
          </div>
        </div>

        <div class="contact-info-card reveal">
          <div class="contact-info-icon" aria-hidden="true"><i class="fas fa-envelope"></i></div>
          <div>
            <div class="contact-info-label">Email</div>
            <div class="contact-info-value">
              <a href="/cdn-cgi/l/email-protection#6109040d0d0e211b000a00184f020e0c"><span class="__cf_email__" data-cfemail="e78f828b8b88a79d868c869ec984888a">[email&#160;protected]</span></a>
            </div>
          </div>
        </div>

        <div class="contact-info-card reveal">
          <div class="contact-info-icon" aria-hidden="true"><i class="fas fa-location-dot"></i></div>
          <div>
            <div class="contact-info-label">Service Area</div>
            <div class="contact-info-value">Legazpi City &amp; across Albay, Philippines</div>
          </div>
        </div>

        <div class="contact-info-card reveal">
          <div class="contact-info-icon" aria-hidden="true"><i class="fas fa-clock"></i></div>
          <div>
            <div class="contact-info-label">Operating Hours</div>
            <div class="contact-info-value">Mon – Sun, 8:00 AM – 8:00 PM</div>
          </div>
        </div>

      </div><!-- /contact-info-stack -->

      <!-- Right: map embed -->
      <div class="map-wrapper reveal" aria-label="Location map">
        <!--
          REPLACE THIS with your Google Maps embed:
          1. Open Google Maps → search "Legazpi City Albay Philippines"
          2. Share → Embed a map → Copy HTML → grab the src="..." value
          3. Paste it into the iframe below

          <iframe
            src="YOUR_GOOGLE_MAPS_EMBED_SRC_HERE"
            width="100%" height="100%"
            style="border:none" allowfullscreen loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            title="Zakay service area map">
          </iframe>
        -->
        <div class="map-placeholder">
          <i class="fas fa-map-pin" aria-hidden="true"></i>
          <p style="font-size:var(--small);font-weight:600">Legazpi City, Albay</p>
          <p style="font-size:var(--micro);margin-top:4px;opacity:.6">Replace with Google Maps iframe embed</p>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- ════════════════════════════════════════════════════════════
     FAQ — Accordion
     ════════════════════════════════════════════════════════════ -->
<section class="section" id="faq" style="background:var(--gray-50);border-top:1px solid var(--border)" aria-labelledby="faq-heading">
  <div class="container">

    <div class="text-center" style="margin-bottom:36px">
      <div class="section-label" style="justify-content:center">Support</div>
      <h2 id="faq-heading" class="text-h2">Frequently asked questions</h2>
    </div>

    <div class="faq-list reveal">
      <?php
      $faqs = [
          [
              'How do I find a vehicle for my trip?',
              'Use the search bar to enter your city and travel dates. Filter by vehicle type, price range, or transmission. Available vehicles appear instantly.'
          ],
          [
              'Can I extend my booking after it starts?',
              'Yes — contact your host through the booking dashboard. If the vehicle is available, they can update the return date.'
          ],
          [
              'How do I cancel a booking?',
              'Go to your bookings and click Cancel. Cancellations made 24+ hours in advance are fully refunded.'
          ],
          [
              'Am I responsible for fuel?',
              'Yes. Return the vehicle with the same fuel level it had at pickup. Most hosts include this in their listing notes.'
          ],
          [
              'How do payouts work for hosts?',
              'Hosts receive 85% of the rental amount. Payouts are processed within 24 hours of trip completion.'
          ],
          [
              'Is there a minimum age requirement?',
              "You must be at least 21 years old with a valid Philippine driver's license to rent on Zakay."
          ],
      ];
      foreach ($faqs as $f):
          ?>
          <div class="faq-item">
            <button class="faq-q" onclick="toggleFaq(this)">
              <?= $f[0] ?> <i class="fas fa-chevron-down" aria-hidden="true"></i>
            </button>
            <div class="faq-a"><?= $f[1] ?></div>
          </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>


<!-- ════════════════════════════════════════════════════════════
     [11] FOOTER — Links + Social
     ════════════════════════════════════════════════════════════ -->
<footer id="site-footer" class="site-footer" aria-label="Site footer">
  <div class="footer-inner">
    <div class="footer-grid">

      <!-- Brand column -->
      <div class="footer-brand-col">
        <div class="footer-brand">Zakay</div>
        <p class="footer-tagline">A simple ride away. Local peer-to-peer vehicle rental, built for Albay.</p>
        <div class="footer-social" aria-label="Social media links">
          <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
          <a href="#" aria-label="Instagram"><i class="fab fa-instagram" aria-hidden="true"></i></a>
          <a href="#" aria-label="Twitter"><i class="fab fa-twitter" aria-hidden="true"></i></a>
          <a href="#" aria-label="TikTok"><i class="fab fa-tiktok" aria-hidden="true"></i></a>
        </div>
      </div>

      <!-- Company -->
      <div class="footer-col">
        <h5>Company</h5>
        <ul>
          <li><a href="#">About Us</a></li>
          <li><a href="ZAKAY_DOCUMENTATION.html">Documentation</a></li>
          <li><a href="#">Careers</a></li>
          <li><a href="#">Help Center</a></li>
          <li><a href="#contact">Contact Us</a></li>
          <li><a href="#">Privacy Policy</a></li>
          <li><a href="#">Terms &amp; Conditions</a></li>
        </ul>
      </div>

      <!-- Cities -->
      <div class="footer-col">
        <h5>Cities</h5>
        <ul>
          <li><a href="#">Legazpi City</a></li>
          <li><a href="#">Tabaco City</a></li>
          <li><a href="#">Daraga</a></li>
          <li><a href="#">Ligao City</a></li>
          <li><a href="#">Sto. Domingo</a></li>
          <li><a href="#">Camalig</a></li>
        </ul>
      </div>

      <!-- Vehicles -->
      <div class="footer-col">
        <h5>Vehicles</h5>
        <ul>
          <li><a href="#">Cars</a></li>
          <li><a href="#">Motorcycles</a></li>
          <li><a href="#">SUVs</a></li>
          <li><a href="#">Vans</a></li>
        </ul>
      </div>

    </div>
  </div>

  <div class="container">
    <div class="footer-bottom">
      <span>© <?= date('Y') ?> Zakay. All rights reserved.</span>
      <span>Made for Albay, Philippines 🇵🇭</span>
    </div>
  </div>
</footer>


<!-- ════════════════════════════════════════════════════════════
     JAVASCRIPT
     ════════════════════════════════════════════════════════════ -->
<script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script>
// ── Nav scroll shadow ─────────────────────────────────────────
window.addEventListener('scroll', () => {
  document.getElementById('mainNav').classList.toggle('scrolled', window.scrollY > 10);
}, { passive: true });

// ── Mobile nav ────────────────────────────────────────────────
function openNav() {
  document.getElementById('mobileNav').classList.add('open');
  document.getElementById('mnavOverlay').classList.add('open');
  document.getElementById('hamBtn').setAttribute('aria-expanded', 'true');
  document.body.style.overflow = 'hidden';
}
function closeNav() {
  document.getElementById('mobileNav').classList.remove('open');
  document.getElementById('mnavOverlay').classList.remove('open');
  document.getElementById('hamBtn').setAttribute('aria-expanded', 'false');
  document.body.style.overflow = '';
}
document.getElementById('hamBtn').addEventListener('click', openNav);

// ── Date inputs: enforce pick-up ≤ return ─────────────────────
(function () {
  const today = new Date().toISOString().split('T')[0];
  const from  = document.getElementById('sFrom');
  const to    = document.getElementById('sTo');
  from.min = today;
  from.addEventListener('change', () => { to.min = from.value; });
})();

// ── FAQ accordion ─────────────────────────────────────────────
function toggleFaq(btn) {
  const item    = btn.closest('.faq-item');
  const wasOpen = item.classList.contains('open');
  document.querySelectorAll('.faq-item.open').forEach(i => i.classList.remove('open'));
  if (!wasOpen) item.classList.add('open');
}

// ── Category toggle ───────────────────────────────────────────
function setCategory(el) {
  document.querySelectorAll('.category-card').forEach(c => {
    c.classList.remove('is-active');
    c.setAttribute('aria-pressed', 'false');
  });
  el.classList.add('is-active');
  el.setAttribute('aria-pressed', 'true');
}
document.querySelectorAll('.category-card').forEach(card => {
  card.addEventListener('keydown', e => {
    if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); setCategory(card); }
  });
});

// ── Scroll reveal ─────────────────────────────────────────────
const revealObserver = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {