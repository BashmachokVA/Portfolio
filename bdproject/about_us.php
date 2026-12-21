<?php
// ТОЛЬКО сессия вверху — без include нава
if (session_status() === PHP_SESSION_NONE) session_start();
$activePage = 'about_us'; // 'about', 'home' для других страниц
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>About Us — MNTN</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Raleway:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/nav.css">
  <link rel="stylesheet" href="css/about_us.css">
  
</head>
<body>
  <?php include __DIR__ . '/partials/nav.php'; ?>

  <!-- PAGE HERO -->
  <section class="page-hero">
    <div class="hero-watermark">MNTN</div>
    <div class="hero-meta">Est. 2019 — Our Story</div>
    <div class="page-hero-content">
      <div class="page-hero-label">Who We Are</div>
      <h1 class="page-hero-title">Built by<br><em>hikers,</em><br>for hikers.</h1>
      <p class="page-hero-sub">We're a team of obsessed mountaineers, trail runners, and weekend wanderers who believe every person deserves the tools and knowledge to find their peak.</p>
    </div>
  </section>

  <!-- STATS STRIP -->
  <div class="stats-strip">
    <div class="stat-item reveal">
      <div class="stat-num">140+</div>
      <div class="stat-label">Trails Documented</div>
    </div>
    <div class="stat-item reveal reveal-delay-1">
      <div class="stat-num">38k</div>
      <div class="stat-label">Community Hikers</div>
    </div>
    <div class="stat-item reveal reveal-delay-2">
      <div class="stat-num">12</div>
      <div class="stat-label">Countries Covered</div>
    </div>
    <div class="stat-item reveal reveal-delay-3">
      <div class="stat-num">5★</div>
      <div class="stat-label">Average Trail Rating</div>
    </div>
  </div>

  <!-- STORY SECTION -->
  <section class="story-section">
    <div class="story-inner">
      <div>
        <div class="story-label reveal">Our Story</div>
        <h2 class="story-title reveal reveal-delay-1">From a single summit to a movement</h2>
        <p class="story-body reveal reveal-delay-2">
          MNTN started in 2019 when three friends completed a grueling 6-day traverse across the Cascades with nothing but a torn paper map and sheer stubbornness. We survived — but we knew others might not be so lucky without proper guidance.
        </p>
        <div class="pull-quote reveal reveal-delay-2">
          <p>"The mountain doesn't care how prepared you are. But your family does."</p>
          <cite>— Jake Morrison, Co-founder</cite>
        </div>
        <p class="story-body reveal reveal-delay-3">
          What began as a shared Google Doc of trail notes grew into the most trusted hiking resource in North America. We believe knowledge is the best gear you can carry. Every guide, gear review, and route map we publish is tested personally by our crew — no exceptions.
        </p>
      </div>

      <div class="story-images reveal reveal-delay-1">
        <div class="img-primary">
          <div class="img-placeholder">Photo — Summit Ridge</div>
          <!--  <img src="images/story-main.jpg" alt="Summit Ridge"> -->
        </div>
        <div class="img-secondary">
          <div class="img-placeholder">Photo — Team</div>
          <!--  <img src="images/story-team.jpg" alt="Team"> -->
        </div>
      </div>
    </div>
  </section>

  <!-- VALUES -->
  <section class="values-section">
    <div class="values-header reveal">
      <div class="values-header-left">
        <div class="section-label">What We Stand For</div>
        <h2 class="values-main-title">Principles that<br>guide every step</h2>
      </div>
      <p class="values-header-desc">We don't just write about hiking — we live it. These are the three values that shape everything we create at MNTN.</p>
    </div>

    <div class="values-grid">
      <div class="value-card reveal">
        <svg class="value-icon" viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="1.5">
          <path d="M22 4 L40 34 L4 34 Z"/>
          <line x1="22" y1="12" x2="22" y2="24"/><circle cx="22" cy="28" r="1.5" fill="currentColor"/>
        </svg>
        <div class="value-name">Safety First</div>
        <p class="value-desc">Every piece of advice we give has been stress-tested in the field. We never publish a route we haven't walked ourselves — because the stakes are too high.</p>
      </div>
      <div class="value-card reveal reveal-delay-1">
        <svg class="value-icon" viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="1.5">
          <circle cx="22" cy="22" r="16"/>
          <path d="M22 6 v4 M22 34 v4 M6 22 h4 M34 22 h4"/>
          <path d="M22 22 L30 14"/>
          <circle cx="22" cy="22" r="2.5" fill="currentColor"/>
        </svg>
        <div class="value-name">Honest Navigation</div>
        <p class="value-desc">No sponsored fluff. No inflated difficulty ratings. We tell you exactly what to expect — the brutal ascents, the sketchy river crossings, the hidden rewards.</p>
      </div>
      <div class="value-card reveal reveal-delay-2">
        <svg class="value-icon" viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="1.5">
          <path d="M8 36 C8 20 20 8 22 8 C24 8 36 20 36 36"/>
          <path d="M14 36 C14 24 18 16 22 16 C26 16 30 24 30 36"/>
          <line x1="22" y1="8" x2="22" y2="16"/>
        </svg>
        <div class="value-name">Leave No Trace</div>
        <p class="value-desc">We're stewards of the trails we celebrate. Every guide includes responsible travel principles — because the wilderness has to last for the next generation, too.</p>
      </div>
    </div>
  </section>

  <!-- TEAM -->
  <section class="team-section">
    <div class="team-header reveal">
      <div class="section-label">The People</div>
      <h2 class="team-title">Meet the crew behind the guides</h2>
    </div>

    <div class="team-grid">
      <div class="team-card reveal">
        <div class="team-avatar"><div class="team-avatar-placeholder">Photo</div></div>
        <div class="team-name">Jake Morrison</div>
        <div class="team-role">Co-founder & Trail Director</div>
      </div>
      <div class="team-card reveal reveal-delay-1">
        <div class="team-avatar"><div class="team-avatar-placeholder">Photo</div></div>
        <div class="team-name">Sara Okonkwo</div>
        <div class="team-role">Head of Gear Reviews</div>
      </div>
      <div class="team-card reveal reveal-delay-2">
        <div class="team-avatar"><div class="team-avatar-placeholder">Photo</div></div>
        <div class="team-name">Leo Tanaka</div>
        <div class="team-role">Route Cartographer</div>
      </div>
      <div class="team-card reveal reveal-delay-3">
        <div class="team-avatar"><div class="team-avatar-placeholder">Photo</div></div>
        <div class="team-name">Mia Volkov</div>
        <div class="team-role">Safety & Wilderness Medicine</div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer>
    <div class="footer-grid">
      <div>
        <div class="footer-brand-name">MNTN</div>
        <p class="footer-brand-desc">Get out there & discover your next slope, mountain & destination!</p>
      </div>
      <div>
        <div class="footer-col-title">More on The Blog</div>
        <ul class="footer-links">
          <li><a href="#">About MNTN</a></li>
          <li><a href="#">Contributors & Writers</a></li>
          <li><a href="#">Write For Us</a></li>
          <li><a href="#">Contact Us</a></li>
          <li><a href="#">Privacy Policy</a></li>
        </ul>
      </div>
      <div>
        <div class="footer-col-title">More on MNTN</div>
        <ul class="footer-links">
          <li><a href="#">The Team</a></li>
          <li><a href="#">Jobs</a></li>
          <li><a href="#">Press</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <p class="footer-copy">Copyright 2023 MNTN, Inc. <a href="#">Terms & Privacy</a></p>
    </div>
  </footer>

  <script>
    // Nav scroll
    const nav = document.getElementById('main-nav');
    window.addEventListener('scroll', () => nav.classList.toggle('scrolled', window.scrollY > 60));

    // Reveal on scroll
    const reveals = document.querySelectorAll('.reveal');
    const observer = new IntersectionObserver(entries => {
      entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); observer.unobserve(e.target); } });
    }, { threshold: 0.12, rootMargin: '0px 0px -60px 0px' });
    reveals.forEach(el => observer.observe(el));

    // Card tilt
    document.querySelectorAll('.value-card, .team-card').forEach(card => {
      card.addEventListener('mousemove', e => {
        const r = card.getBoundingClientRect();
        const rx = ((e.clientY - r.top) / r.height - 0.5) * -8;
        const ry = ((e.clientX - r.left) / r.width - 0.5) * 8;
        card.style.transform = `perspective(800px) rotateX(${rx}deg) rotateY(${ry}deg) translateY(-4px)`;
      });
      card.addEventListener('mouseleave', () => card.style.transform = '');
    });
  </script>
</body>
</html>
