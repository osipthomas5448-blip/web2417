<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GridGuard Pest Control — Phoenix's Advanced Pest Defense</title>
  <meta name="description" content="GridGuard Pest Control delivers precision pest elimination across Phoenix, AZ. 24/7 emergency response. Free inspections. EPA-registered, family-safe treatments.">
  <link rel="stylesheet" href="css/style.css">
  <style>
    /* ---- HERO ---- */
    .hero {
      padding: 100px 24px 80px;
      position: relative;
      z-index: 1;
    }
    .hero-inner {
      max-width: 1200px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 72px;
      align-items: center;
    }
    .hero-eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      border: 1px solid var(--border-pink);
      background: rgba(255,45,110,0.07);
      color: var(--pink);
      padding: 7px 16px;
      border-radius: var(--radius);
      font-size: 0.72rem;
      font-weight: 700;
      letter-spacing: 2px;
      text-transform: uppercase;
      font-family: var(--mono);
      margin-bottom: 20px;
    }
    .hero-eyebrow::before{content:'▶ '}
    .hero-title {
      font-size: clamp(2.4rem,5.5vw,4rem);
      font-weight: 900;
      line-height: 1.06;
      color: var(--text-1);
      margin-bottom: 24px;
      letter-spacing: -1px;
    }
    .hero-title span {
      color: var(--neon);
      text-shadow: 0 0 32px rgba(0,255,204,0.55);
      display: block;
    }
    .hero-sub {
      font-size: 1.05rem;
      color: var(--text-2);
      line-height: 1.8;
      margin-bottom: 40px;
      max-width: 460px;
    }
    .hero-btns {
      display: flex;
      gap: 14px;
      flex-wrap: wrap;
      margin-bottom: 48px;
    }
    .hero-trust {
      display: flex;
      gap: 24px;
      flex-wrap: wrap;
    }
    .trust-chip {
      display: flex;
      align-items: center;
      gap: 7px;
      font-size: 0.78rem;
      color: var(--text-2);
      font-family: var(--mono);
      letter-spacing: 0.5px;
    }
    .trust-chip-dot {
      width: 7px; height: 7px;
      background: var(--neon);
      border-radius: 50%;
      box-shadow: 0 0 8px var(--neon);
      flex-shrink: 0;
    }

    /* Hero image frame */
    .hero-visual {
      position: relative;
    }
    .hero-frame {
      position: relative;
      border: 1px solid var(--border-s);
      border-radius: var(--radius-md);
      overflow: hidden;
    }
    .hero-frame::before {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(135deg, rgba(0,255,204,0.06) 0%, transparent 60%);
      z-index: 1;
      pointer-events: none;
    }
    .hero-frame::after {
      content: 'LIVE PROTECTION';
      position: absolute;
      top: 16px; left: 16px;
      background: rgba(0,255,204,0.12);
      border: 1px solid var(--border-s);
      color: var(--neon);
      font-family: var(--mono);
      font-size: 0.65rem;
      letter-spacing: 2px;
      padding: 5px 10px;
      border-radius: var(--radius);
      z-index: 2;
    }
    .hero-frame img {
      width: 100%;
      height: 480px;
      object-fit: cover;
      display: block;
    }
    .hero-stat-float {
      position: absolute;
      bottom: -22px;
      left: -24px;
      background: var(--bg-2);
      border: 1px solid var(--border-s);
      border-radius: var(--radius-md);
      padding: 18px 22px;
      box-shadow: var(--glow);
    }
    .hero-stat-float .num {
      font-size: 1.7rem;
      font-weight: 900;
      color: var(--neon);
      font-family: var(--mono);
      display: block;
      line-height: 1;
      text-shadow: 0 0 18px rgba(0,255,204,0.5);
    }
    .hero-stat-float .lbl {
      font-size: 0.72rem;
      color: var(--text-2);
      font-family: var(--mono);
      letter-spacing: 1px;
    }
    .hero-badge-float {
      position: absolute;
      top: 52px;
      right: -20px;
      background: var(--pink);
      border-radius: var(--radius-md);
      padding: 12px 18px;
      text-align: center;
      box-shadow: var(--glow-pink);
    }
    .hero-badge-float p{font-size:0.7rem;color:rgba(255,255,255,0.8);letter-spacing:1px;text-transform:uppercase;font-family:var(--mono)}
    .hero-badge-float strong{font-size:0.95rem;color:#fff;display:block;font-weight:900}

    /* ---- STATS BAR ---- */
    .stats-bar {padding: 52px 24px;position:relative;z-index:1}
    .stats-bar-inner {
      max-width: 1200px;
      margin: 0 auto;
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: var(--radius-md);
      padding: 36px 48px;
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 32px;
      box-shadow: var(--shadow);
      position: relative;
    }
    .stats-bar-inner::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 2px;
      background: linear-gradient(90deg, var(--neon), var(--pink), var(--neon));
      border-radius: var(--radius-md) var(--radius-md) 0 0;
    }
    .stat-box {text-align:center}
    .stat-num {
      font-size: 2.3rem;
      font-weight: 900;
      color: var(--neon);
      font-family: var(--mono);
      display: block;
      line-height: 1;
      margin-bottom: 8px;
      text-shadow: 0 0 22px rgba(0,255,204,0.45);
    }
    .stat-lbl {
      font-size: 0.8rem;
      color: var(--text-2);
      font-family: var(--mono);
      letter-spacing: 0.5px;
      line-height: 1.5;
    }
    .stat-sep {
      width: 1px;
      background: var(--border);
      align-self: center;
      height: 52px;
    }

    /* ---- SERVICES ---- */
    .services {padding: 80px 24px;position:relative;z-index:1}
    .services-inner {max-width:1200px;margin:0 auto}
    .services-hd {text-align:center;margin-bottom:56px}
    .svc-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
    }
    .svc-card {
      padding: 32px 26px;
    }
    .svc-icon {
      width: 52px; height: 52px;
      background: rgba(0,255,204,0.08);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.4rem;
      margin-bottom: 18px;
    }
    .svc-card h3 {
      font-size: 1rem;
      font-weight: 800;
      color: var(--text-1);
      margin-bottom: 10px;
      letter-spacing: 0.3px;
    }
    .svc-card p {
      font-size: 0.85rem;
      color: var(--text-2);
      line-height: 1.72;
      margin-bottom: 18px;
    }
    .svc-link {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      color: var(--neon);
      font-size: 0.8rem;
      font-weight: 700;
      font-family: var(--mono);
      letter-spacing: 1px;
      text-transform: uppercase;
      cursor: pointer;
      background: none;
      border: none;
      padding: 0;
      transition: var(--tr);
    }
    .svc-link:hover{gap:12px;text-shadow:0 0 8px rgba(0,255,204,0.5)}

    /* ---- HOW IT WORKS ---- */
    .hiw {padding: 80px 24px;position:relative;z-index:1}
    .hiw-inner {max-width:1200px;margin:0 auto}
    .hiw-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 72px;
      align-items: center;
      margin-top: 20px;
    }
    .hiw-img {
      position: relative;
    }
    .hiw-img img {
      width: 100%;
      height: 480px;
      object-fit: cover;
      border-radius: var(--radius-md);
      border: 1px solid var(--border);
      display: block;
    }
    .hiw-img::after {
      content: '';
      position: absolute;
      inset: 12px -12px -12px 12px;
      border: 1px solid var(--border);
      border-radius: var(--radius-md);
      z-index: -1;
    }
    .hiw-steps {
      display: flex;
      flex-direction: column;
      gap: 28px;
    }
    .hiw-step {
      display: flex;
      gap: 20px;
      align-items: flex-start;
    }
    .step-num {
      width: 44px; height: 44px;
      background: transparent;
      border: 2px solid var(--neon);
      border-radius: var(--radius);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.85rem;
      font-weight: 900;
      color: var(--neon);
      font-family: var(--mono);
      flex-shrink: 0;
      box-shadow: 0 0 14px rgba(0,255,204,0.25);
    }
    .step-body h3 {
      font-size: 0.97rem;
      font-weight: 800;
      color: var(--text-1);
      margin-bottom: 6px;
      letter-spacing: 0.3px;
    }
    .step-body p {
      font-size: 0.85rem;
      color: var(--text-2);
      line-height: 1.72;
    }

    /* ---- PRICING ---- */
    .pricing {padding: 80px 24px;position:relative;z-index:1}
    .pricing-inner {max-width:1200px;margin:0 auto}
    .pricing-cards {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
      margin-top: 56px;
      align-items: start;
    }
    .price-card {
      padding: 36px 28px;
      text-align: center;
      position: relative;
    }
    .price-card.featured {
      border-color: var(--border-s);
      box-shadow: var(--glow), var(--shadow);
      transform: translateY(-10px);
    }
    .price-card.featured::before{opacity:1}
    .popular-badge {
      position: absolute;
      top: -14px;
      left: 50%;
      transform: translateX(-50%);
      background: var(--neon);
      color: #000;
      font-size: 0.68rem;
      font-weight: 900;
      letter-spacing: 2px;
      text-transform: uppercase;
      padding: 5px 16px;
      border-radius: var(--radius);
      font-family: var(--mono);
      white-space: nowrap;
    }
    .price-plan-name {
      font-size: 0.7rem;
      font-weight: 700;
      letter-spacing: 2.5px;
      text-transform: uppercase;
      color: var(--neon);
      font-family: var(--mono);
      margin-bottom: 14px;
    }
    .price-amount {
      font-size: 2.9rem;
      font-weight: 900;
      color: var(--text-1);
      font-family: var(--mono);
      line-height: 1;
    }
    .price-amount sup{font-size:1.1rem;vertical-align:top;margin-top:10px;display:inline-block;font-weight:700}
    .price-period{font-size:0.78rem;color:var(--text-2);margin-bottom:24px;display:block;font-family:var(--mono)}
    .price-desc{font-size:0.84rem;color:var(--text-2);line-height:1.65;margin-bottom:22px}
    .price-divider{height:1px;background:var(--border);margin-bottom:22px}
    .price-features {
      list-style: none;
      text-align: left;
      display: flex;
      flex-direction: column;
      gap: 11px;
      margin-bottom: 28px;
    }
    .price-features li {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      font-size: 0.84rem;
      color: var(--text-2);
    }
    .price-features li::before {
      content: '>';
      color: var(--neon);
      font-family: var(--mono);
      font-weight: 900;
      flex-shrink: 0;
      font-size: 0.8rem;
      margin-top: 1px;
    }
    .price-card .btn-primary,
    .price-card .btn-ghost {
      width: 100%;
      justify-content: center;
    }

    /* ---- TESTIMONIALS ---- */
    .testi {padding: 80px 24px;position:relative;z-index:1}
    .testi-inner {max-width:1200px;margin:0 auto}
    .testi-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
      margin-top: 56px;
    }
    .testi-card {padding: 30px 26px}
    .testi-stars {display:flex;gap:2px;margin-bottom:14px}
    .star {color: var(--yellow);font-size:0.9rem}
    .testi-text {
      font-size: 0.88rem;
      color: var(--text-2);
      line-height: 1.78;
      margin-bottom: 22px;
      font-style: italic;
    }
    .testi-author {display:flex;align-items:center;gap:12px}
    .testi-avatar {
      width: 42px; height: 42px;
      border-radius: var(--radius);
      background: var(--neon);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.88rem;
      font-weight: 900;
      color: #000;
      font-family: var(--mono);
      flex-shrink: 0;
    }
    .testi-name {font-size:0.87rem;font-weight:800;color:var(--text-1);font-family:var(--mono)}
    .testi-loc {font-size:0.75rem;color:var(--text-3);font-family:var(--mono)}

    /* ---- FAQ ---- */
    .faq {padding: 80px 24px;position:relative;z-index:1}
    .faq-inner {max-width:800px;margin:0 auto}
    .faq-list {margin-top:48px;display:flex;flex-direction:column;gap:10px}
    .faq-item {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      overflow: hidden;
      transition: border-color 0.25s;
    }
    .faq-item.open {border-color: var(--border-s)}
    .faq-question {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 22px 24px;
      cursor: pointer;
      gap: 16px;
    }
    .faq-question h3 {
      font-size: 0.93rem;
      font-weight: 700;
      color: var(--text-1);
      line-height: 1.4;
    }
    .faq-icon {
      width: 28px; height: 28px;
      border: 1px solid var(--border);
      border-radius: var(--radius);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1rem;
      color: var(--neon);
      font-family: var(--mono);
      flex-shrink: 0;
      transition: all 0.3s;
    }
    .faq-item.open .faq-icon {
      transform: rotate(45deg);
      border-color: var(--border-s);
      box-shadow: 0 0 10px rgba(0,255,204,0.2);
    }
    .faq-answer {max-height:0;overflow:hidden;transition:max-height 0.35s ease}
    .faq-item.open .faq-answer {max-height:300px}
    .faq-answer p {
      padding: 0 24px 22px;
      font-size: 0.87rem;
      color: var(--text-2);
      line-height: 1.75;
    }

    /* ---- RESPONSIVE ---- */
    @media (max-width: 900px) {
      .hero-inner,.hiw-grid {grid-template-columns:1fr}
      .hero-visual {display:none}
      .svc-grid,.pricing-cards,.testi-grid {grid-template-columns:1fr}
      .stats-bar-inner {grid-template-columns:1fr 1fr;gap:24px}
      .stat-sep{display:none}
      .price-card.featured{transform:none}
    }
    @media (max-width: 560px) {
      .svc-grid,.pricing-cards,.testi-grid {grid-template-columns:1fr}
      .stats-bar-inner {grid-template-columns:1fr 1fr;padding:28px 20px}
    }
  </style>
</head>
<body>

<!-- Emergency Strip -->
<div class="emergency-strip">
  24/7 Pest Emergency? Call Now: <a href="tel:7062010750">(706) 201-0750</a>
</div>

<!-- Navigation -->
<nav class="navbar">
  <div class="navbar-inner">
    <a href="index.html" class="nav-logo">
      <div class="nav-logo-icon">GG</div>
      <div>
        <span class="nav-logo-text">GridGuard</span>
        <span class="nav-logo-sub">Pest Control</span>
      </div>
    </a>
    <ul class="nav-links">
      <li><a href="index.html">Home</a></li>
      <li><a href="about.html">About</a></li>
      <li><a href="blog.html">Blog</a></li>
      <li><a href="contact.html">Contact</a></li>
    </ul>
    <div class="nav-right">
      
      <button class="btn-primary" data-popup>Free Inspection</button>
    </div>
    <button class="hamburger" id="hamburger"><span></span><span></span><span></span></button>
  </div>
</nav>

<!-- Mobile Menu -->
<div class="mobile-menu" id="mobileMenu">
  <button class="mobile-menu-close" id="mobileClose">&times;</button>
  <a href="index.html">Home</a>
  <a href="about.html">About</a>
  <a href="blog.html">Blog</a>
  <a href="contact.html">Contact</a>
  <a href="tel:7062010750">(706) 201-0750</a>
  <button class="btn-primary" data-popup>Free Inspection</button>
</div>

<!-- HERO -->
<section class="hero">
  <div class="hero-inner">
    <div class="hero-content">
      <div class="hero-eyebrow">Phoenix's Advanced Pest Defense</div>
      <h1 class="hero-title">
        Precision Pest Control.
        <span>Zero Compromise.</span>
      </h1>
      <p class="hero-sub">GridGuard deploys science-backed, EPA-registered treatments to eliminate termites, rodents, cockroaches, and more — with a 100% satisfaction guarantee on every job.</p>
      <div class="hero-btns">
        <button class="btn-primary" data-popup>Get Free Inspection</button>
        <a href="tel:7062010750" class="btn-ghost">Call (706) 201-0750</a>
      </div>
      <div class="hero-trust">
        <div class="trust-chip"><div class="trust-chip-dot"></div>EPA Certified</div>
        <div class="trust-chip"><div class="trust-chip-dot"></div>Pet-Safe</div>
        <div class="trust-chip"><div class="trust-chip-dot"></div>100% Guaranteed</div>
      </div>
    </div>
    <div class="hero-visual">
      <div class="hero-frame">
        <img src="https://images.unsplash.com/photo-1581578949510-fa7315c4c350?q=80&w=987&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="GridGuard certified pest control technician at work">
      </div>
      <div class="hero-stat-float">
        <span class="num">9,800+</span>
        <span class="lbl">Homes Protected</span>
      </div>
      <div class="hero-badge-float">
        <p>Response Time</p>
        <strong>Same Day</strong>
      </div>
    </div>
  </div>
</section>

<!-- STATS BAR -->
<section class="stats-bar">
  <div class="stats-bar-inner">
    <div class="stat-box">
      <span class="stat-num">9,800+</span>
      <span class="stat-lbl">Properties<br>Treated</span>
    </div>
    <div class="stat-sep"></div>
    <div class="stat-box">
      <span class="stat-num">24/7</span>
      <span class="stat-lbl">Emergency<br>Response</span>
    </div>
    <div class="stat-sep"></div>
    <div class="stat-box">
      <span class="stat-num">99.1%</span>
      <span class="stat-lbl">Customer<br>Satisfaction</span>
    </div>
    <div class="stat-sep"></div>
    <div class="stat-box">
      <span class="stat-num">100%</span>
      <span class="stat-lbl">Money-Back<br>Guarantee</span>
    </div>
  </div>
</section>

<!-- SERVICES -->
<section class="services">
  <div class="services-inner">
    <div class="services-hd">
      <div class="label">Services</div>
      <h2 class="section-title">Full-Spectrum <span>Pest Defense</span></h2>
      <p class="section-sub">From termite colony elimination to seasonal mosquito programs — GridGuard covers every threat to your property.</p>
    </div>
    <div class="svc-grid">
      <div class="svc-card card">
        <div class="svc-icon">&#x1F41C;</div>
        <h3>Termite Control</h3>
        <p>Liquid soil barriers and advanced baiting systems that eliminate entire termite colonies — including desert subterranean and Formosan species.</p>
        <button class="svc-link" data-popup>Request Quote &rarr;</button>
      </div>
      <div class="svc-card card">
        <div class="svc-icon">&#x1F400;</div>
        <h3>Rodent Exclusion</h3>
        <p>Complete exclusion, trapping, and sanitation program targeting roof rats and house mice — the two most common rodent species in Phoenix homes.</p>
        <button class="svc-link" data-popup>Request Quote &rarr;</button>
      </div>
      <div class="svc-card card">
        <div class="svc-icon">&#x1F41E;</div>
        <h3>Cockroach Elimination</h3>
        <p>Targeted gel baiting and perimeter treatment to break the breeding cycle of German, American, and Turkestan cockroaches in Phoenix properties.</p>
        <button class="svc-link" data-popup>Request Quote &rarr;</button>
      </div>
      <div class="svc-card card">
        <div class="svc-icon">&#x1F99F;</div>
        <h3>Mosquito Control</h3>
        <p>Yard misting systems and targeted larvicide treatments that reduce mosquito populations by up to 90% — reclaim your outdoor space.</p>
        <button class="svc-link" data-popup>Request Quote &rarr;</button>
      </div>
      <div class="svc-card card">
        <div class="svc-icon">&#x1F982;</div>
        <h3>Scorpion Treatment</h3>
        <p>Specialized scorpion control including black-light inspections, crack-and-crevice treatment, and perimeter barriers — critical for Arizona desert homes.</p>
        <button class="svc-link" data-popup>Request Quote &rarr;</button>
      </div>
      <div class="svc-card card">
        <div class="svc-icon">&#x1F6CF;</div>
        <h3>Bed Bug Treatment</h3>
        <p>Heat treatment and chemical protocols that eliminate all life stages of bed bugs — eggs, nymphs, and adults — from every room in a single treatment visit.</p>
        <button class="svc-link" data-popup>Request Quote &rarr;</button>
      </div>
    </div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section class="hiw">
  <div class="hiw-inner">
    <div class="hiw-grid">
      <div class="hiw-img">
        <img src="https://images.unsplash.com/photo-1687840936382-7333b7d26fca?q=80&w=987&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Professional pest inspection process">
      </div>
      <div>
        <div class="label">Our Process</div>
        <h2 class="section-title">How GridGuard <span>Works</span></h2>
        <p class="section-sub" style="margin-bottom:36px">A clear, proven 4-step system designed to eliminate pests completely — not just temporarily suppress them.</p>
        <div class="hiw-steps">
          <div class="hiw-step">
            <div class="step-num">01</div>
            <div class="step-body">
              <h3>Free Property Inspection</h3>
              <p>A licensed GridGuard technician inspects your entire property — interior and exterior — identifying all pest activity, entry points, and risk factors at no cost.</p>
            </div>
          </div>
          <div class="hiw-step">
            <div class="step-num">02</div>
            <div class="step-body">
              <h3>Precision Treatment Plan</h3>
              <p>We design a targeted treatment plan specific to your property, pest type, and household. No cookie-cutter programs — every plan is custom-built.</p>
            </div>
          </div>
          <div class="hiw-step">
            <div class="step-num">03</div>
            <div class="step-body">
              <h3>Professional Treatment</h3>
              <p>Licensed technicians apply EPA-registered treatments using precision methods — eliminating pests at the source while keeping your family and pets safe.</p>
            </div>
          </div>
          <div class="hiw-step">
            <div class="step-num">04</div>
            <div class="step-body">
              <h3>Prevention &amp; Monitoring</h3>
              <p>We schedule follow-up visits, monitor trap and bait stations, and apply preventive barriers — keeping your property protected year-round.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PRICING -->
<section class="pricing">
  <div class="pricing-inner">
    <div class="text-center">
      <div class="label">Pricing</div>
      <h2 class="section-title">Transparent <span>Protection Plans</span></h2>
      <p class="section-sub">No hidden fees. No surprise charges. All plans include free return visits if pests come back.</p>
    </div>
    <div class="pricing-cards">

      <div class="price-card card">
        <p class="price-plan-name">Patrol</p>
        <div class="price-amount"><sup>$</sup>49</div>
        <span class="price-period">/ month &mdash; billed quarterly</span>
        <p class="price-desc">Essential coverage for apartments and smaller homes with common household pest issues.</p>
        <div class="price-divider"></div>
        <ul class="price-features">
          <li>Quarterly interior treatment</li>
          <li>Cockroach &amp; ant control</li>
          <li>Spider removal</li>
          <li>Digital inspection report</li>
          <li>Email support</li>
        </ul>
        <button class="btn-ghost" data-popup>Get Started</button>
      </div>

      <div class="price-card card featured">
        <div class="popular-badge">Most Popular</div>
        <p class="price-plan-name">Shield</p>
        <div class="price-amount"><sup>$</sup>89</div>
        <span class="price-period">/ month &mdash; billed quarterly</span>
        <p class="price-desc">Comprehensive protection for families — covers all common and seasonal Arizona pests with priority same-day service.</p>
        <div class="price-divider"></div>
        <ul class="price-features">
          <li>Monthly interior &amp; exterior treatment</li>
          <li>Termite monitoring &amp; baiting</li>
          <li>Rodent exclusion program</li>
          <li>Scorpion perimeter treatment</li>
          <li>24/7 phone support</li>
        </ul>
        <button class="btn-primary" data-popup>Get Started</button>
      </div>

      <div class="price-card card">
        <p class="price-plan-name">GridGuard Pro</p>
        <div class="price-amount"><sup>$</sup>149</div>
        <span class="price-period">/ month &mdash; billed quarterly</span>
        <p class="price-desc">All-inclusive protection for larger properties — unlimited service calls and complete pest coverage guaranteed.</p>
        <div class="price-divider"></div>
        <ul class="price-features">
          <li>Bi-monthly full-property treatment</li>
          <li>Full termite &amp; bed bug coverage</li>
          <li>Mosquito yard program</li>
          <li>Wasp &amp; hornet removal</li>
          <li>Dedicated account manager</li>
        </ul>
        <button class="btn-ghost" data-popup>Get Started</button>
      </div>

    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="testi">
  <div class="testi-inner">
    <div class="text-center">
      <div class="label">Reviews</div>
      <h2 class="section-title">Trusted by Phoenix <span>Homeowners</span></h2>
      <p class="section-sub">Real reviews from real customers. Results may vary.</p>
    </div>
    <div class="testi-grid">
      <div class="testi-card card">
        <div class="testi-stars">
          <span class="star">&#9733;</span><span class="star">&#9733;</span><span class="star">&#9733;</span><span class="star">&#9733;</span><span class="star">&#9733;</span>
        </div>
        <p class="testi-text">"We had a serious roof rat problem — we could hear them in the attic every night. GridGuard sealed everything up, set bait stations, and the problem was completely gone within 2 weeks. Exceptional service."</p>
        <div class="testi-author">
          <div class="testi-avatar">R</div>
          <div>
            <div class="testi-name">RACHEL M.</div>
            <div class="testi-loc">Scottsdale, AZ</div>
          </div>
        </div>
      </div>
      <div class="testi-card card">
        <div class="testi-stars">
          <span class="star">&#9733;</span><span class="star">&#9733;</span><span class="star">&#9733;</span><span class="star">&#9733;</span><span class="star">&#9733;</span>
        </div>
        <p class="testi-text">"Scorpions are a real problem out in Gilbert. GridGuard does our quarterly treatment and I haven't seen a single scorpion inside the house in over a year. Worth every penny."</p>
        <div class="testi-author">
          <div class="testi-avatar">D</div>
          <div>
            <div class="testi-name">DEREK K.</div>
            <div class="testi-loc">Gilbert, AZ</div>
          </div>
        </div>
      </div>
      <div class="testi-card card">
        <div class="testi-stars">
          <span class="star">&#9733;</span><span class="star">&#9733;</span><span class="star">&#9733;</span><span class="star">&#9733;</span><span class="star">&#9733;</span>
        </div>
        <p class="testi-text">"The termite inspection was incredibly thorough — they used a thermal camera and found activity we never would have caught on our own. Treatment was done the next day. Highly recommend."</p>
        <div class="testi-author">
          <div class="testi-avatar">T</div>
          <div>
            <div class="testi-name">THERESA W.</div>
            <div class="testi-loc">Chandler, AZ</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="faq">
  <div class="faq-inner">
    <div class="text-center">
      <div class="label">FAQ</div>
      <h2 class="section-title">Common <span>Questions</span></h2>
    </div>
    <div class="faq-list">
      <div class="faq-item">
        <div class="faq-question"><h3>Are your treatments safe for children and pets?</h3><div class="faq-icon">+</div></div>
        <div class="faq-answer"><p>Yes. All products we use are EPA-registered and approved for use in homes with children and pets. We apply treatments with precision to target pest zones while minimizing exposure to living areas. Your technician will advise on any short preparation steps needed — typically just keeping pets out of treated areas for 1–2 hours.</p></div>
      </div>
      <div class="faq-item">
        <div class="faq-question"><h3>How quickly can you respond?</h3><div class="faq-icon">+</div></div>
        <div class="faq-answer"><p>We offer same-day appointments for most service requests throughout the Phoenix metro area. For true emergencies — such as a scorpion encounter, a wasp nest near an entry point, or an active rodent problem — we have technicians available 24 hours a day, 7 days a week.</p></div>
      </div>
      <div class="faq-item">
        <div class="faq-question"><h3>What if pests come back after treatment?</h3><div class="faq-icon">+</div></div>
        <div class="faq-answer"><p>All GridGuard treatments come with a 100% satisfaction guarantee. If targeted pests return between your scheduled visits, we return and re-treat at no additional charge. Our goal is complete elimination — not just a temporary reduction.</p></div>
      </div>
      <div class="faq-item">
        <div class="faq-question"><h3>Do I need to leave my home during treatment?</h3><div class="faq-icon">+</div></div>
        <div class="faq-answer"><p>For most standard treatments, evacuation is not required. You may be asked to stay out of a specific room for 1–2 hours while a treatment dries. For specialized treatments like heat treatment for bed bugs, we will advise you to be away from the home for a specific period. We always communicate clearly in advance.</p></div>
      </div>
      <div class="faq-item">
        <div class="faq-question"><h3>What areas do you serve?</h3><div class="faq-icon">+</div></div>
        <div class="faq-answer"><p>We serve the greater Phoenix metro area including Scottsdale, Tempe, Mesa, Gilbert, Chandler, Glendale, Peoria, Surprise, Goodyear, Avondale, and Maricopa. Call us at (706) 201-0750 to confirm service availability in your exact zip code.</p></div>
      </div>
      <div class="faq-item">
        <div class="faq-question"><h3>Do you offer contracts or one-time treatments?</h3><div class="faq-icon">+</div></div>
        <div class="faq-answer"><p>Both options are available. Our quarterly and annual protection plans provide the best long-term value and include free return visits. For one-time issues like a specific infestation or a pre-sale inspection, we offer individual service visits without a contract commitment.</p></div>
      </div>
    </div>
  </div>
</section>

<!-- CTA BANNER -->
<div class="cta-banner">
  <div class="cta-banner-inner">
    <div class="label" style="margin-bottom:14px">Take Action</div>
    <h2>Ready to <span>Eliminate</span> Your Pest Problem?</h2>
    <p>Book your free inspection today and get a custom treatment plan — no obligation, no pressure.</p>
    <div class="cta-banner-btns">
      <button class="btn-primary" data-popup>Schedule Free Inspection</button>
      <a href="tel:7062010750" class="btn-ghost">Call (706) 201-0750</a>
    </div>
  </div>
</div>

<!-- FOOTER -->
<footer class="footer">
  <div class="footer-grid">
    <div class="footer-brand">
      <a href="index.html" class="footer-brand-logo nav-logo">
        <div class="nav-logo-icon">GG</div>
        <div>
          <span class="nav-logo-text">GridGuard</span>
          <span class="nav-logo-sub">Pest Control</span>
        </div>
      </a>
      <p>Phoenix's precision pest control specialists. Protecting homes and businesses across the greater Arizona metro with science-backed, family-safe treatments since 2013.</p>
      <div class="footer-social">
        <a href="#" class="social-btn" aria-label="Facebook">f</a>
        <a href="#" class="social-btn" aria-label="Instagram">in</a>
        <a href="#" class="social-btn" aria-label="Twitter">X</a>
        <a href="#" class="social-btn" aria-label="Yelp">Y</a>
      </div>
    </div>
    <div class="footer-col">
      <h4>Navigation</h4>
      <ul>
        <li><a href="index.html">Home</a></li>
        <li><a href="about.html">About Us</a></li>
        <li><a href="blog.html">Blog</a></li>
        <li><a href="contact.html">Contact</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Legal</h4>
      <ul>
        <li><a href="privacy-policy.html">Privacy Policy</a></li>
        <li><a href="terms-conditions.html">Terms &amp; Conditions</a></li>
        <li><a href="disclaimer.html">Disclaimer</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Contact</h4>
      <div class="contact-item">
        <div class="contact-icon">&#x1F4CD;</div>
        <div class="contact-info">Watkinsville, GA 30677</div>
      </div>
      <div class="contact-item">
        <div class="contact-icon">&#x1F4DE;</div>
        <div class="contact-info"><a href="tel:7062010750">(706) 201-0750</a></div>
      </div>
      <div class="contact-item">
        <div class="contact-icon">&#x2709;</div>
        <div class="contact-info"><a href="mailto:info@gridguard.site">info@gridguardpestcontrol.site</a></div>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    <p>&copy; 2026 GridGuard Pest Control. All rights reserved.</p>
    <div class="footer-bottom-links">
      <a href="privacy-policy.html">Privacy Policy</a>
      <a href="terms-conditions.html">Terms</a>
      <a href="disclaimer.html">Disclaimer</a>
    </div>
  </div>
</footer>

<!-- LEAD POPUP -->
<div class="popup-overlay" id="leadPopup">
  <div class="popup-box">
    <button class="popup-close" onclick="closePopup()">&times;</button>
    <div id="formContent">
      <div class="popup-badge">&#x26A1; FREE &mdash; NO OBLIGATION</div>
      <h2 class="popup-title">Schedule Your <span>Free Inspection</span></h2>
      <p class="popup-sub">Fill in your details and a certified GridGuard technician will contact you within 2 hours to confirm your appointment.</p>
      <form class="popup-form" id="leadForm">
        <div class="form-row">
          <div class="form-group">
            <label>Full Name *</label>
            <input type="text" name="fullname" placeholder="John Smith" required>
          </div>
          <div class="form-group">
            <label>Phone Number *</label>
            <input type="tel" name="phone" placeholder="(480) 000-0000" required>
          </div>
        </div>
        <div class="form-group">
          <label>Email Address *</label>
          <input type="email" name="email" placeholder="you@email.com" required>
        </div>
        <div class="form-group">
          <label>Service Needed</label>
          <select name="service">
            <option value="">Select a service...</option>
            <option>Termite Inspection</option>
            <option>Rodent Control</option>
            <option>Cockroach Treatment</option>
            <option>Scorpion Control</option>
            <option>Mosquito Program</option>
            <option>Bed Bug Treatment</option>
            <option>General Inspection</option>
          </select>
        </div>
        <div class="form-group">
          <label>Message (Optional)</label>
          <textarea name="message" placeholder="Describe what you are seeing..."></textarea>
        </div>
        <div class="consent-row">
          <input type="checkbox" id="fconsent" name="consent" required>
          <label for="fconsent">I agree to the <a href="privacy-policy.html" target="_blank">Privacy Policy</a> and <a href="terms-conditions.html" target="_blank">Terms &amp; Conditions</a>, and consent to being contacted by GridGuard Pest Control. *</label>
        </div>
        <button type="submit" class="btn-primary">Schedule My Free Inspection &rarr;</button>
      </form>
    </div>
    <div class="form-success" id="formSuccess">
      <span class="success-icon">&#x2705;</span>
      <h3>Inspection Requested!</h3>
      <p>A certified GridGuard technician will call you within 2 hours to confirm your free inspection appointment.</p>
    </div>
  </div>
</div>

<!-- COOKIE BANNER -->
<div class="cookie-banner" id="cookieBanner">
  <div class="cookie-inner">
    <p class="cookie-text">We use cookies to enhance your browsing experience and analyze site traffic. By clicking "Accept," you agree to our use of cookies. See our <a href="privacy-policy.html">Privacy Policy</a> for details.</p>
    <div class="cookie-actions">
      <button class="btn-ca" id="cookieAccept">Accept</button>
      <button class="btn-cd" id="cookieDecline">Decline</button>
    </div>
  </div>
</div>

<script src="js/main.js"></script>
</body>
</html>
