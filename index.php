<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Zakay — Unlock Endless Driving</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="Css/zakay-core.css">
  <style>
    /* ── NAV OVERRIDES (belt-and-suspenders) ── */
    /* Ensure nav never overlaps on any screen */
    .nav { position: sticky; top: 0; z-index: 200; height: var(--nav-h);
           background: #fff; border-bottom: 1px solid var(--gray-200);
           display: flex; align-items: center; padding: 0 var(--pad-x); gap: 0; }
    .nav-brand { flex-shrink: 0; margin-right: 20px; }
    .nav-links  { flex: 1; min-width: 0; display: flex; align-items: center; gap: 2px; }
    .nav-actions{ flex-shrink: 0; margin-left: auto; display: flex; align-items: center; gap: 8px; }
    .nav-ham    { display: none; flex-shrink: 0; margin-left: auto; }
    @media(max-width:768px){
      .nav-links,.nav-actions { display: none !important; }
      .nav-ham { display: flex !important; }
      .nav-brand { margin-right: 0; }
    }

    /* MOBILE NAV PANEL */
    .mnav-overlay{position:fixed;inset:0;z-index:300;background:rgba(0,0,0,.4);backdrop-filter:blur(4px);opacity:0;pointer-events:none;transition:opacity var(--t-base)}
    .mnav-overlay.open{opacity:1;pointer-events:all}
    .mnav{position:fixed;top:0;right:0;bottom:0;width:min(300px,85vw);z-index:301;background:var(--white);display:flex;flex-direction:column;transform:translateX(100%);transition:transform var(--t-slow) var(--ease);box-shadow:var(--shadow-xl)}
    .mnav.open{transform:translateX(0)}
    .mnav-head{display:flex;align-items:center;justify-content:space-between;padding:16px 18px;border-bottom:1px solid var(--border)}
    .mnav-logo{font-size:1.2rem;font-weight:800;letter-spacing:-.04em}
    .mnav-x{width:34px;height:34px;border-radius:var(--r-sm);background:var(--gray-100);display:grid;place-items:center;color:var(--text);font-size:.85rem;cursor:pointer;border:none;transition:background var(--t-fast)}
    .mnav-x:hover{background:var(--gray-200)}
    .mnav-links{flex:1;padding:10px;overflow-y:auto;display:flex;flex-direction:column;gap:2px}
    .mnav-link{padding:12px 14px;border-radius:var(--r-sm);font-size:.95rem;font-weight:600;color:var(--text);display:block;transition:background var(--t-fast)}
    .mnav-link:hover{background:var(--gray-100)}
    .mnav-foot{padding:14px 18px;border-top:1px solid var(--border);display:flex;flex-direction:column;gap:8px}
    .mnav-foot .btn{justify-content:center}

    /* HERO */
    .hero{display:grid;grid-template-columns:1fr 1fr;min-height:calc(100vh - var(--nav-h))}
    .hero-l{display:flex;flex-direction:column;justify-content:center;padding:clamp(36px,6vw,80px) clamp(20px,4vw,52px) clamp(36px,6vw,80px) var(--pad-x)}
    .hero-kicker{display:inline-flex;align-items:center;gap:10px;font-size:var(--micro);font-weight:700;text-transform:uppercase;letter-spacing:.12em;color:var(--text-muted);margin-bottom:16px}
    .hero-kicker span{width:26px;height:1px;background:currentColor;display:block}
    .hero-title{font-size:var(--h1);font-weight:800;line-height:1.02;letter-spacing:-.04em;margin-bottom:18px}
    .hero-title em{font-style:italic;font-weight:300}
    .hero-sub{font-size:var(--body-lg);color:var(--text-muted);line-height:1.7;max-width:400px;margin-bottom:28px}
    .hero-actions{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:32px}

    /* Search strip */
    .hero-search{background:var(--white);border:1.5px solid var(--border);border-radius:var(--r-md);overflow:hidden;display:grid;grid-template-columns:1fr 1fr 1fr auto;box-shadow:var(--shadow-md);max-width:560px}
    .ss{padding:11px 14px;border-right:1px solid var(--border);display:flex;flex-direction:column;min-width:0}
    .ss:last-of-type{border-right:none}
    .ss-lbl{font-size:var(--micro);font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--text-subtle);margin-bottom:3px}
    .ss-inp{border:none;outline:none;background:transparent;font-family:var(--font);font-size:var(--small);color:var(--text);font-weight:500;width:100%;min-width:0}
    .ss-inp::placeholder{color:var(--gray-400);font-weight:400}
    .ss-btn{padding:6px;display:flex;align-items:center;flex-shrink:0}
    .ss-btn .btn{padding:10px 16px;border-radius:var(--r-sm)}

    /* Stats */
    .hero-stats{display:flex;gap:24px;flex-wrap:wrap;margin-top:32px;padding-top:32px;border-top:1px solid var(--border)}
    .sv-val{font-size:1.45rem;font-weight:800;letter-spacing:-.04em;line-height:1}
    .sv-key{font-size:var(--micro);font-weight:500;text-transform:uppercase;letter-spacing:.08em;color:var(--text-muted);margin-top:4px}

    /* Hero right */
    .hero-r{background:var(--black);position:relative;overflow:hidden;display:flex;align-items:flex-end}
    .hero-r-grid{position:absolute;inset:0;opacity:.035;background-image:linear-gradient(rgba(255,255,255,.8) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.8) 1px,transparent 1px);background-size:44px 44px}
    .hero-car{width:100%;position:relative;z-index:1}
    .hf1{position:absolute;top:40px;right:32px;z-index:2;background:rgba(255,255,255,.07);backdrop-filter:blur(14px);border:1px solid rgba(255,255,255,.1);border-radius:var(--r-md);padding:13px 17px;color:var(--white);min-width:140px;animation:fadeUp .6s .4s both}
    .hf1-num{font-size:1.55rem;font-weight:800;letter-spacing:-.04em}
    .hf1-lbl{font-size:var(--micro);text-transform:uppercase;letter-spacing:.1em;opacity:.5;margin-top:2px}
    .hf2{position:absolute;bottom:68px;left:28px;z-index:2;background:var(--white);border-radius:var(--r-md);padding:13px 15px;min-width:180px;box-shadow:var(--shadow-xl);animation:fadeUp .6s .55s both}
    .hf2-icon{width:32px;height:32px;background:var(--black);border-radius:var(--r-sm);display:grid;place-items:center;color:var(--white);font-size:.75rem;margin-bottom:8px}
    .hf2-lbl{font-size:var(--micro);text-transform:uppercase;letter-spacing:.08em;color:var(--text-muted)}
    .hf2-val{font-size:var(--small);font-weight:700;color:var(--text);margin-top:2px}

    /* MARQUEE */
    .mq-strip{background:var(--black);overflow:hidden;padding:12px 0;border-top:1px solid #111;border-bottom:1px solid #111}
    .mq-track{display:flex;animation:marquee 28s linear infinite;white-space:nowrap}
    .mq-item{padding:0 32px;font-size:var(--micro);font-weight:600;text-transform:uppercase;letter-spacing:.1em;color:rgba(255,255,255,.3);display:flex;align-items:center;gap:14px;flex-shrink:0}
    .mq-item::after{content:'✦';color:rgba(255,255,255,.13)}
    @keyframes marquee{from{transform:translateX(0)}to{transform:translateX(-50%)}}

    /* CATEGORIES */
    .cat-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:12px}
    .cat-card{border:1.5px solid var(--border);border-radius:var(--r-lg);padding:18px 14px;display:flex;flex-direction:column;align-items:flex-start;gap:9px;background:var(--white);cursor:pointer;user-select:none;transition:all var(--t-base)}
    .cat-card:hover{border-color:var(--black);box-shadow:var(--shadow-sm)}
    .cat-card.active{background:var(--black);border-color:var(--black)}
    .cat-icon-wrap{width:40px;height:40px;background:var(--gray-100);border-radius:var(--r-sm);display:grid;place-items:center;transition:background var(--t-fast)}
    .cat-card.active .cat-icon-wrap{background:rgba(255,255,255,.1)}
    .cat-icon{font-size:1rem;color:var(--text);transition:color var(--t-fast)}
    .cat-card.active .cat-icon{color:var(--white)}
    .cat-name{font-size:var(--small);font-weight:700;color:var(--text)}
    .cat-card.active .cat-name,.cat-card.active .cat-count{color:var(--white)}
    .cat-count{font-size:var(--micro);color:var(--text-muted)}

    /* VEHICLE CARDS */
    .v-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:16px}
    .v-card{background:var(--white);border:1.5px solid var(--border);border-radius:var(--r-lg);overflow:hidden;transition:all var(--t-base) var(--ease)}
    .v-card:hover{border-color:var(--gray-300);box-shadow:var(--shadow-md);transform:translateY(-3px)}
    .v-img{aspect-ratio:16/10;overflow:hidden;background:var(--gray-100);position:relative;display:flex;align-items:center;justify-content:center}
    .v-img img{width:100%;height:100%;object-fit:cover;transition:transform .5s}
    .v-card:hover .v-img img{transform:scale(1.05)}
    .v-tag{position:absolute;top:10px;left:10px;background:var(--black);color:var(--white);font-size:var(--micro);font-weight:700;text-transform:uppercase;letter-spacing:.07em;padding:3px 8px;border-radius:var(--r-xs)}
    .v-body{padding:16px}
    .v-name{font-size:var(--body-lg);font-weight:700;letter-spacing:-.02em;margin-bottom:7px}
    .v-specs{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:12px}
    .v-spec{display:flex;align-items:center;gap:4px;font-size:var(--micro);font-weight:500;color:var(--text-muted)}
    .v-spec i{font-size:.65rem}
    .v-foot{display:flex;align-items:center;justify-content:space-between;padding-top:12px;border-top:1px solid var(--border)}
    .v-pval{font-size:var(--h4);font-weight:800;letter-spacing:-.03em}
    .v-punit{font-size:var(--micro);color:var(--text-muted)}

    /* HOW IT WORKS */
    .hiw-bg{background:var(--black)}
    .hiw-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:1px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.07);border-radius:var(--r-lg);overflow:hidden}
    .hiw-item{background:var(--black);padding:32px 26px;transition:background var(--t-base)}
    .hiw-item:hover{background:var(--gray-900)}
    .hiw-num{font-size:4rem;font-weight:900;letter-spacing:-.06em;color:rgba(255,255,255,.04);line-height:1;margin-bottom:12px;user-select:none}
    .hiw-icon{width:42px;height:42px;background:rgba(255,255,255,.08);border-radius:var(--r-sm);display:grid;place-items:center;color:var(--white);font-size:.95rem;margin-bottom:16px}
    .hiw-title{font-size:var(--body-lg);font-weight:700;color:var(--white);margin-bottom:7px}
    .hiw-text{font-size:var(--small);color:rgba(255,255,255,.38);line-height:1.75}

    /* TESTIMONIALS */
    .testi-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:16px}
    .testi-card{background:var(--white);border:1.5px solid var(--border);border-radius:var(--r-lg);padding:26px;transition:box-shadow var(--t-base),border-color var(--t-base)}
    .testi-card:hover{box-shadow:var(--shadow-md);border-color:var(--gray-300)}
    .testi-stars{display:flex;gap:2px;color:var(--black);font-size:.72rem;margin-bottom:12px}
    .testi-text{font-size:var(--body);line-height:1.8;color:var(--text-muted);margin-bottom:20px}
    .testi-author{display:flex;align-items:center;gap:10px}
    .testi-av{width:36px;height:36px;border-radius:50%;background:var(--gray-200);display:grid;place-items:center;font-weight:700;color:var(--text);font-size:var(--small);flex-shrink:0}
    .testi-name{font-weight:700;font-size:var(--small)}
    .testi-role{font-size:var(--micro);color:var(--text-muted)}

    /* CTA BAND */
    .cta-band{background:var(--black);color:var(--white);padding:clamp(48px,8vw,96px) var(--pad-x);display:flex;align-items:center;justify-content:space-between;gap:28px;flex-wrap:wrap;position:relative;overflow:hidden}
    .cta-band::after{content:'ZAKAY';position:absolute;right:4%;top:50%;transform:translateY(-50%);font-size:13vw;font-weight:900;letter-spacing:-.06em;color:rgba(255,255,255,.025);line-height:1;user-select:none;pointer-events:none}
    .cta-title{font-size:var(--h2);font-weight:800;letter-spacing:-.04em;line-height:1.1}
    .cta-sub{font-size:var(--body);color:rgba(255,255,255,.45);margin-top:7px;max-width:460px}

    /* FAQ */
    .faq-list{max-width:700px;margin:0 auto}
    .faq-item{border-bottom:1px solid var(--border)}
    .faq-q{width:100%;padding:17px 0;display:flex;align-items:center;justify-content:space-between;gap:14px;font-size:var(--body);font-weight:600;color:var(--text);text-align:left;cursor:pointer;background:none;border:none;font-family:var(--font)}
    .faq-q i{font-size:.72rem;color:var(--text-muted);transition:transform var(--t-base);flex-shrink:0}
    .faq-item.open .faq-q i{transform:rotate(180deg)}
    .faq-a{font-size:var(--body);color:var(--text-muted);line-height:1.8;padding-bottom:17px;display:none}
    .faq-item.open .faq-a{display:block}

    /* RESPONSIVE */
    @media(max-width:900px){
      .hero{grid-template-columns:1fr;min-height:auto}
      .hero-r{height:280px}
      .hero-l{padding:36px var(--pad-x)}
      .hero-sub{max-width:100%}
      .hf1,.hf2{display:none}
    }
    @media(max-width:600px){
      .hero-search{grid-template-columns:1fr}
      .ss{border-right:none;border-bottom:1px solid var(--border)}
      .ss:last-of-type{border-bottom:none}
      .ss-btn{padding:8px}
      .ss-btn .btn{width:100%;justify-content:center}
      .cta-band::after{display:none}
      .hero-actions{flex-direction:column}
      .hero-actions .btn{width:100%;justify-content:center}
      .hiw-grid{grid-template-columns:1fr}
    }
  </style>
</head>
<body>

<!-- NAV -->
<nav class="nav" id="mainNav">
  <a href="index.php" class="nav-brand">Zakay</a>
  <div class="nav-links">
    <a href="#how-it-works" class="nav-link">How It Works</a>
    <a href="#vehicles"     class="nav-link">Browse</a>
    <a href="#faq"          class="nav-link">FAQ</a>
  </div>
  <div class="nav-actions">
    <a href="sign_in.php" class="btn btn-ghost btn-sm">Sign In</a>
    <a href="sign_up.php" class="btn btn-primary btn-sm">Get Started</a>
  </div>
  <button class="nav-ham" id="hamBtn" aria-label="Open menu"><i class="fas fa-bars"></i></button>
</nav>

<!-- Mobile overlay + panel -->
<div class="mnav-overlay" id="mnavOverlay" onclick="closeNav()"></div>
<div class="mnav" id="mobileNav">
  <div class="mnav-head">
    <span class="mnav-logo">Zakay</span>
    <button class="mnav-x" onclick="closeNav()" aria-label="Close"><i class="fas fa-xmark"></i></button>
  </div>
  <div class="mnav-links">
    <a href="#how-it-works" class="mnav-link" onclick="closeNav()">How It Works</a>
    <a href="#vehicles"     class="mnav-link" onclick="closeNav()">Browse Vehicles</a>
    <a href="#faq"          class="mnav-link" onclick="closeNav()">FAQ</a>
  </div>
  <div class="mnav-foot">
    <a href="sign_in.php" class="btn btn-outline">Sign In</a>
    <a href="sign_up.php" class="btn btn-primary">Get Started</a>
  </div>
</div>

<!-- HERO -->
<section class="hero">
  <div class="hero-l">
    <div class="hero-kicker anim-fade-up"><span></span>Local rental platform</div>
    <h1 class="hero-title anim-fade-up anim-delay-1">Unlock<br><em>Endless</em><br>Driving.</h1>
    <p class="hero-sub anim-fade-up anim-delay-2">Browse locally-owned cars and motorcycles. Book in minutes. Drive on your own terms.</p>
    <div class="hero-actions anim-fade-up anim-delay-3">
      <a href="sign_up.php" class="btn btn-primary btn-lg btn-pill">Rent a Vehicle <i class="fas fa-arrow-right"></i></a>
      <a href="#how-it-works" class="btn btn-ghost btn-lg btn-pill">How it works</a>
    </div>
    <div class="hero-search anim-fade-up anim-delay-4">
      <div class="ss"><div class="ss-lbl">Location</div><input class="ss-inp" type="text" placeholder="City or area"></div>
      <div class="ss"><div class="ss-lbl">Pick-Up</div><input class="ss-inp" type="date" id="sFrom"></div>
      <div class="ss"><div class="ss-lbl">Return</div><input class="ss-inp" type="date" id="sTo"></div>
      <div class="ss-btn"><a href="sign_in.php" class="btn btn-primary"><i class="fas fa-search"></i></a></div>
    </div>
    <div class="hero-stats">
      <div><div class="sv-val">2.4k</div><div class="sv-key">Vehicles</div></div>
      <div><div class="sv-val">14k+</div><div class="sv-key">Renters</div></div>
      <div><div class="sv-val">98%</div><div class="sv-key">Satisfaction</div></div>
    </div>
  </div>
  <div class="hero-r">
    <div class="hero-r-grid"></div>
    <svg class="hero-car" viewBox="0 0 700 440" xmlns="http://www.w3.org/2000/svg" fill="none" aria-hidden="true">
      <ellipse cx="350" cy="400" rx="290" ry="26" fill="rgba(255,255,255,.03)"/>
      <path d="M100 280 Q130 230 220 200 L290 170 Q340 150 420 148 L510 158 Q575 168 608 210 L625 280 Z" fill="rgba(255,255,255,.12)"/>
      <path d="M240 200 Q276 162 338 148 Q400 134 460 158 L475 200 Z" fill="rgba(255,255,255,.18)"/>
      <path d="M258 200 Q285 168 330 154 L362 148 L368 200 Z" fill="rgba(255,255,255,.22)"/>
      <path d="M380 200 L384 148 Q418 148 448 160 L468 200 Z" fill="rgba(255,255,255,.18)"/>
      <path d="M100 280 Q130 230 220 200 L475 200 L625 280" stroke="rgba(255,255,255,.2)" stroke-width="1.5" fill="none"/>
      <rect x="94" y="278" width="538" height="26" rx="13" fill="rgba(0,0,0,.6)"/>
      <circle cx="195" cy="315" r="44" fill="rgba(255,255,255,.06)" stroke="rgba(255,255,255,.15)" stroke-width="1.5"/>
      <circle cx="195" cy="315" r="26" fill="rgba(255,255,255,.04)" stroke="rgba(255,255,255,.1)"/>
      <circle cx="195" cy="315" r="9"  fill="rgba(255,255,255,.15)"/>
      <circle cx="535" cy="315" r="44" fill="rgba(255,255,255,.06)" stroke="rgba(255,255,255,.15)" stroke-width="1.5"/>
      <circle cx="535" cy="315" r="26" fill="rgba(255,255,255,.04)" stroke="rgba(255,255,255,.1)"/>
      <circle cx="535" cy="315" r="9"  fill="rgba(255,255,255,.15)"/>
      <ellipse cx="612" cy="244" rx="13" ry="9" fill="rgba(255,255,255,.5)" opacity=".6"/>
    </svg>
    <div class="hf1"><div class="hf1-num">4.9★</div><div class="hf1-lbl">Avg host rating</div></div>
    <div class="hf2"><div class="hf2-icon"><i class="fas fa-shield-halved"></i></div><div class="hf2-lbl">Verified Hosts</div><div class="hf2-val">ID Checked & Trusted</div></div>
  </div>
</section>

<!-- MARQUEE -->
<div class="mq-strip" aria-hidden="true">
  <div class="mq-track">
    <?php $items=['Cars','Motorcycles','SUVs','Daily Rentals','Weekend Trips','City Rides','Long Drives','Verified Hosts','Instant Booking','Free Cancellation']; foreach(array_merge($items,$items,$items) as $i) echo "<div class='mq-item'>$i</div>"; ?>
  </div>
</div>

<!-- CATEGORIES -->
<section class="section" id="categories">
  <div class="container">
    <div class="flex-between" style="margin-bottom:24px;flex-wrap:wrap;gap:12px">
      <div>
        <div class="section-label">Browse by type</div>
        <h2 class="text-h2">What are you looking for?</h2>
      </div>
      <a href="sign_in.php" class="btn btn-outline btn-sm">View all <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="cat-grid">
      <div class="cat-card active reveal" onclick="setCat(this)"><div class="cat-icon-wrap"><i class="fas fa-border-all cat-icon"></i></div><div class="cat-name">All</div><div class="cat-count">Everything</div></div>
      <div class="cat-card reveal" onclick="setCat(this)"><div class="cat-icon-wrap"><i class="fas fa-car cat-icon"></i></div><div class="cat-name">Cars</div><div class="cat-count">Sedans & hatchbacks</div></div>
      <div class="cat-card reveal" onclick="setCat(this)"><div class="cat-icon-wrap"><i class="fas fa-motorcycle cat-icon"></i></div><div class="cat-name">Motorcycles</div><div class="cat-count">Sport & commuter</div></div>
      <div class="cat-card reveal" onclick="setCat(this)"><div class="cat-icon-wrap"><i class="fas fa-truck-monster cat-icon"></i></div><div class="cat-name">SUVs</div><div class="cat-count">Family & adventure</div></div>
      <div class="cat-card reveal" onclick="setCat(this)"><div class="cat-icon-wrap"><i class="fas fa-van-shuttle cat-icon"></i></div><div class="cat-name">Vans</div><div class="cat-count">Group travel</div></div>
    </div>
  </div>
</section>

<!-- VEHICLES -->
<section class="section" id="vehicles" style="background:var(--gray-50);border-top:1px solid var(--border)">
  <div class="container">
    <div class="flex-between" style="margin-bottom:24px;flex-wrap:wrap;gap:12px">
      <div><div class="section-label">Featured picks</div><h2 class="text-h2">Available now</h2></div>
      <a href="sign_in.php" class="btn btn-ghost btn-sm">See all <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="v-grid">
      <?php $demos=[['Honda CB500F','Motorcycle','Legazpi City','₱600','Automatic','fa-motorcycle'],['Toyota Vios G','Car','Tabaco City','₱1,200','Automatic','fa-car'],['Kawasaki Z400','Motorcycle','Daraga','₱800','Manual','fa-motorcycle'],['Mitsubishi Xpander','SUV','Legazpi City','₱2,200','Automatic','fa-van-shuttle'],['Yamaha NMAX 155','Motorcycle','Sto. Domingo','₱450','Automatic','fa-motorcycle'],['Ford Ranger Raptor','Truck','Camalig','₱2,800','Manual','fa-truck']];
      foreach($demos as $i=>$d): ?>
      <div class="v-card reveal" style="animation-delay:<?=$i*.07?>s">
        <div class="v-img"><i class="fas <?=$d[5]?>" style="font-size:2.6rem;color:var(--gray-300)"></i><div class="v-tag"><?=$d[1]?></div></div>
        <div class="v-body">
          <div class="v-name"><?=$d[0]?></div>
          <div class="v-specs">
            <div class="v-spec"><i class="fas fa-location-dot"></i><?=$d[2]?></div>
            <div class="v-spec"><i class="fas fa-gear"></i><?=$d[4]?></div>
            <div class="v-spec">★★★★★</div>
          </div>
          <div class="v-foot"><div><div class="v-pval"><?=$d[3]?></div><div class="v-punit">per 12 hrs</div></div><a href="sign_in.php" class="btn btn-primary btn-sm">Book</a></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section class="section hiw-bg" id="how-it-works">
  <div class="container">
    <div class="text-center" style="margin-bottom:44px">
      <div class="section-label" style="color:rgba(255,255,255,.3);justify-content:center">Simple process</div>
      <h2 class="text-h2" style="color:var(--white)">Rent in 3 steps</h2>
    </div>
    <div class="hiw-grid">
      <div class="hiw-item reveal"><div class="hiw-num">01</div><div class="hiw-icon"><i class="fas fa-magnifying-glass"></i></div><div class="hiw-title">Search & Filter</div><div class="hiw-text">Enter your city and dates. Browse hundreds of verified vehicles nearby.</div></div>
      <div class="hiw-item reveal"><div class="hiw-num">02</div><div class="hiw-icon"><i class="fas fa-calendar-check"></i></div><div class="hiw-title">Book Instantly</div><div class="hiw-text">Select your vehicle, choose pickup details, confirm in under two minutes.</div></div>
      <div class="hiw-item reveal"><div class="hiw-num">03</div><div class="hiw-icon"><i class="fas fa-key"></i></div><div class="hiw-title">Pick Up & Drive</div><div class="hiw-text">Meet your host, get the keys, and go. Return and leave a review.</div></div>
      <div class="hiw-item reveal"><div class="hiw-num">04</div><div class="hiw-icon"><i class="fas fa-peso-sign"></i></div><div class="hiw-title">Earn as a Host</div><div class="hiw-text">List your idle vehicle and earn passive income from local renters.</div></div>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="section">
  <div class="container">
    <div class="text-center" style="margin-bottom:36px">
      <div class="section-label" style="justify-content:center">Social proof</div>
      <h2 class="text-h2">What our customers say</h2>
    </div>
    <div class="testi-grid">
      <div class="testi-card reveal"><div class="testi-stars">★★★★★</div><p class="testi-text">"Excellent service. The car was spotless, the host was on time, and the whole process took less than 5 minutes to book."</p><div class="testi-author"><div class="testi-av">IR</div><div><div class="testi-name">Isram R.</div><div class="testi-role">Frequent renter</div></div></div></div>
      <div class="testi-card reveal"><div class="testi-stars">★★★★★</div><p class="testi-text">"I listed my car on Zakay and already earned back my monthly amortization. The dashboard is incredibly easy to use."</p><div class="testi-author"><div class="testi-av">JL</div><div><div class="testi-name">Jhon L.</div><div class="testi-role">Vehicle host</div></div></div></div>
      <div class="testi-card reveal"><div class="testi-stars">★★★★★</div><p class="testi-text">"Rented a motorcycle for a weekend trip. Pickup was seamless and the bike was in perfect condition."</p><div class="testi-author"><div class="testi-av">AA</div><div><div class="testi-name">Abdullah A.</div><div class="testi-role">Adventure renter</div></div></div></div>
    </div>
  </div>
</section>

<!-- CTA BAND -->
<div class="cta-band">
  <div><h2 class="cta-title">Own a vehicle?<br>Start earning today.</h2><p class="cta-sub">List your car or motorcycle and earn from local renters. Join 500+ hosts in Albay.</p></div>
  <a href="sign_up.php" class="btn btn-white btn-lg btn-pill" style="flex-shrink:0;position:relative;z-index:1">List Your Vehicle <i class="fas fa-arrow-right"></i></a>
</div>

<!-- FAQ -->
<section class="section" id="faq" style="background:var(--gray-50);border-top:1px solid var(--border)">
  <div class="container">
    <div class="text-center" style="margin-bottom:36px">
      <div class="section-label" style="justify-content:center">Support</div>
      <h2 class="text-h2">Frequently asked questions</h2>
    </div>
    <div class="faq-list reveal">
      <?php $faqs=[['How do I find a vehicle for my trip?','Use the search bar to enter your city and travel dates. Filter by vehicle type, price range, or transmission. Available vehicles appear instantly.'],['Can I extend my booking after it starts?','Yes — contact your host through the booking dashboard. If the vehicle is available, they can update the return date.'],['How do I cancel a booking?','Go to your bookings and click Cancel. Cancellations made 24+ hours in advance are fully refunded.'],['Am I responsible for fuel?','Yes. Return the vehicle with the same fuel level it had at pickup. Most hosts include this in their listing notes.'],['How do payouts work for hosts?','Hosts receive 85% of the rental amount. Payouts are processed within 24 hours of trip completion.'],['Is there a minimum age requirement?','You must be at least 21 years old with a valid Philippine driver\'s license to rent on Zakay.']];
      foreach($faqs as $f): ?>
      <div class="faq-item">
        <button class="faq-q" onclick="toggleFaq(this)"><?=$f[0]?> <i class="fas fa-chevron-down"></i></button>
        <div class="faq-a"><?=$f[1]?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <div class="footer-brand-name">Zakay</div>
        <p class="footer-desc">A simple ride away. Local peer-to-peer vehicle rental, built for Albay.</p>
        <div class="footer-social" style="margin-top:16px">
          <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
          <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
          <a href="#" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
        </div>
      </div>
      <div class="footer-col"><h5>Company</h5><ul><li><a href="#">About Us</a></li><li><a href="ZAKAY_DOCUMENTATION.html">Documentation</a></li><li><a href="#">Careers</a></li><li><a href="#">Help Center</a></li><li><a href="#">Contact Us</a></li><li><a href="#">Privacy Policy</a></li><li><a href="#">Terms &amp; Conditions</a></li></ul></div>
      <div class="footer-col"><h5>Cities</h5><ul><li><a href="#">Legazpi City</a></li><li><a href="#">Tabaco City</a></li><li><a href="#">Daraga</a></li><li><a href="#">Ligao City</a></li><li><a href="#">Sto. Domingo</a></li><li><a href="#">Camalig</a></li></ul></div>
      <div class="footer-col"><h5>Vehicles</h5><ul><li><a href="#">Cars</a></li><li><a href="#">Motorcycles</a></li><li><a href="#">SUVs</a></li><li><a href="#">Vans</a></li></ul></div>
    </div>
    <div class="footer-bottom">
      <span>© <?=date('Y')?> Zakay. All rights reserved.</span>
      <span>Made for Albay, Philippines 🇵🇭</span>
    </div>
  </div>
</footer>

<script>
// Scroll shadow
window.addEventListener('scroll',()=>{document.getElementById('mainNav').classList.toggle('scrolled',window.scrollY>10)},{passive:true});

// Mobile nav
function openNav(){document.getElementById('mobileNav').classList.add('open');document.getElementById('mnavOverlay').classList.add('open');document.body.style.overflow='hidden'}
function closeNav(){document.getElementById('mobileNav').classList.remove('open');document.getElementById('mnavOverlay').classList.remove('open');document.body.style.overflow=''}
document.getElementById('hamBtn').addEventListener('click',openNav);

// Date inputs
const today=new Date().toISOString().split('T')[0];
document.getElementById('sFrom').min=today;
document.getElementById('sFrom').addEventListener('change',e=>{document.getElementById('sTo').min=e.target.value});

// FAQ
function toggleFaq(btn){const item=btn.closest('.faq-item');const was=item.classList.contains('open');document.querySelectorAll('.faq-item.open').forEach(i=>i.classList.remove('open'));if(!was)item.classList.add('open')}

// Categories
function setCat(el){document.querySelectorAll('.cat-card').forEach(c=>c.classList.remove('active'));el.classList.add('active')}

// Scroll reveal
const obs=new IntersectionObserver(entries=>{entries.forEach(e=>{if(e.isIntersecting){e.target.classList.add('visible');obs.unobserve(e.target)}})},{threshold:.08});
document.querySelectorAll('.reveal').forEach(el=>obs.observe(el));
</script>
</body>
</html>
