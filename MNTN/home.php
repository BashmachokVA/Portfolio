<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$activePage = 'home';

// Fetch featured product from DB
$featuredProduct = null;
try {
    require_once __DIR__ . '/auth/db.php';
    $db = getDB();
    $stmt = $db->query("SELECT * FROM products WHERE is_featured = 1 AND is_active = 1 LIMIT 1");
    $featuredProduct = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    // silently fail — page works without it
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MNTN — Hiking Guide</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Raleway:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/nav.css">
  <link rel="stylesheet" href="css/home.css">
</head>
<body>
  <?php include __DIR__ . '/partials/nav.php'; ?>

  <!-- ══ HERO ══ -->
  <section class="section section_top hero" id="s0">
    <div class="hero-sidebar">
      <span class="sidebar-label">Follow us</span>
      <div class="sidebar-icons">
        <a href="#" aria-label="Instagram">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
            <circle cx="12" cy="12" r="4.5"/>
            <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>
          </svg>
        </a>
        <a href="#" aria-label="Twitter / X">
          <svg viewBox="0 0 24 24" fill="currentColor">
            <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.402 6.231H2.744l7.73-8.835L1.254 2.25H8.08l4.253 5.622L18.244 2.25zm-1.161 17.52h1.833L7.084 4.126H5.117l12 15.644z"/>
          </svg>
        </a>
      </div>
    </div>

    <div class="hero-counter">
      <div class="counter-items">
        <span class="counter-item active" data-section="0">Start</span>
        <span class="counter-item" data-section="1">01</span>
        <span class="counter-item" data-section="2">02</span>
        <span class="counter-item" data-section="3">03</span>
      </div>
      <div class="counter-track">
        <div class="counter-progress"></div>
      </div>
    </div>

    <div class="hero-content">
      <div class="hero-label">A Hiking Guide</div>
      <h1 class="hero-title">Be Prepared For The Mountains And Beyond!</h1>
      <div class="hero-scroll" onclick="document.getElementById('s1').scrollIntoView({behavior:'smooth'})">
        scroll down
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M12 5v14M5 12l7 7 7-7"/>
        </svg>
      </div>
    </div>
  </section>

  <!-- ══ SECTION 01 — Hiker Level ══ -->
  <section class="section first_section" id="s1">
    <div class="content-row">
      <div>
        <div class="step-num reveal">01</div>
        <div class="section-label reveal reveal-delay-1">Get Started</div>
        <h2 class="section-title reveal reveal-delay-1">What level of hiker are you?</h2>
        <p class="section-body reveal reveal-delay-2">
          Determining what level of hiker you are can be an important tool when planning future hikes. This hiking level guide will help you plan hikes according to different hike ratings set by various websites like All Trails and Modern Hiker. What type of hiker are you — novice, moderate, advanced moderate, expert, or expert backpacker?
        </p>
        <a href="#" class="read-more reveal reveal-delay-3">
          read more
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
      </div>
      <div class="img-box img-box-tall reveal reveal-delay-2" data-label="Image 01"></div>
    </div>
  </section>

  <!-- ══ SECTION 02 — Gear ══ -->
  <section class="section" id="s2">
    <div class="content-row reverse">
      <div class="img-box img-box-tall reveal" data-label="Image 02"></div>
      <div>
        <div class="step-num reveal">02</div>
        <div class="section-label reveal reveal-delay-1">Hiking Essentials</div>
        <h2 class="section-title reveal reveal-delay-1">Picking the right Hiking Gear!</h2>
        <p class="section-body reveal reveal-delay-2">
          The nice thing about beginning hiking is that you don't really need any special gear, you can probably get away with things you already have. Let's start with clothing. A typical mistake hiking beginners make is wearing jeans and regular clothes, which will get heavy and chafe when they get sweaty or wet.
        </p>
        <a href="#" class="read-more reveal reveal-delay-3">
          read more
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
      </div>
    </div>
  </section>

  <!-- ══ SECTION 03 — Map & Timing ══ -->
  <section class="section" id="s3">
    <div class="content-row">
      <div>
        <div class="step-num reveal">03</div>
        <div class="section-label reveal reveal-delay-1">Where You Go Is The Key</div>
        <h2 class="section-title reveal reveal-delay-1">Understand Your Map &amp; Timing</h2>
        <p class="section-body reveal reveal-delay-2">
          To start, print out the hiking guide and map. If it's raining, throw them in a Zip-Lock bag. Read over the guide, study the map, and have a good idea of what to expect. I like to know what my next landmark is as I hike.
        </p>
        <a href="#" class="read-more reveal reveal-delay-3">
          read more
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
      </div>
      <div class="img-box img-box-tall reveal reveal-delay-2" data-label="Image 03"></div>
    </div>
  </section>

  <!-- ══ STATS BANNER ══ -->
  <section class="section stats-section">
    <div class="stats-inner">
      <div class="stat-item reveal">
        <div class="stat-number" data-target="1240">0</div>
        <div class="stat-label-text">Trails Covered</div>
      </div>
      <div class="stat-divider"></div>
      <div class="stat-item reveal reveal-delay-1">
        <div class="stat-number" data-target="86">0</div>
        <div class="stat-label-text">Mountain Peaks</div>
      </div>
      <div class="stat-divider"></div>
      <div class="stat-item reveal reveal-delay-2">
        <div class="stat-number" data-target="32000">0</div>
        <div class="stat-label-text">Community Members</div>
      </div>
      <div class="stat-divider"></div>
      <div class="stat-item reveal reveal-delay-3">
        <div class="stat-number" data-target="98">0</div>
        <div class="stat-label-text">% Satisfaction Rate</div>
      </div>
    </div>
  </section>

  <!-- ══ FEATURED PRODUCT ══ -->
  <?php if ($featuredProduct): ?>
  <section class="section featured-section">
    <div class="featured-eyebrow reveal">
      <span class="section-label" style="display:inline-flex">Featured Gear</span>
    </div>
    <div class="featured-inner">
      <div class="featured-img reveal">
        <?php if (!empty($featuredProduct['image_url'])): ?>
          <img src="<?= htmlspecialchars($featuredProduct['image_url']) ?>"
               alt="<?= htmlspecialchars($featuredProduct['name']) ?>"/>
        <?php else: ?>
          <div class="featured-img-placeholder">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
              <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
              <line x1="3" y1="6" x2="21" y2="6"/>
              <path d="M16 10a4 4 0 0 1-8 0"/>
            </svg>
          </div>
        <?php endif; ?>
        <div class="featured-badge">★ Featured</div>
      </div>
      <div class="featured-info reveal reveal-delay-1">
        <div class="featured-cat"><?= htmlspecialchars(ucfirst($featuredProduct['category'])) ?></div>
        <h2 class="featured-title"><?= htmlspecialchars($featuredProduct['name']) ?></h2>
        <p class="featured-desc"><?= htmlspecialchars($featuredProduct['description'] ?? '') ?></p>
        <div class="featured-meta">
          <span class="featured-price">$<?= number_format((float)$featuredProduct['price'], 2) ?></span>
          <span class="featured-stock"><?= (int)$featuredProduct['stock'] ?> in stock</span>
        </div>
        <a href="shop.php" class="btn-gold">
          Shop Now
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- ══ PERKS / WHY US ══ -->
  <section class="section perks-section">
    <div class="perks-header reveal">
      <div class="section-label" style="justify-content:center">Why Choose MNTN</div>
      <h2 class="section-title" style="text-align:center;max-width:520px;margin:0 auto 56px">Everything you need for your next adventure</h2>
    </div>
    <div class="perks-grid">
      <div class="perk-card reveal">
        <div class="perk-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
          </svg>
        </div>
        <h3 class="perk-title">Expert-Curated Routes</h3>
        <p class="perk-body">Every trail is handpicked and rated by our team of seasoned mountaineers with decades of combined experience.</p>
      </div>
      <div class="perk-card reveal reveal-delay-1">
        <div class="perk-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
          </svg>
        </div>
        <h3 class="perk-title">Detailed Trail Maps</h3>
        <p class="perk-body">Offline-ready topographic maps with elevation profiles, waypoints, and real-time weather overlays for every route.</p>
      </div>
      <div class="perk-card reveal reveal-delay-2">
        <div class="perk-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
          </svg>
        </div>
        <h3 class="perk-title">Thriving Community</h3>
        <p class="perk-body">Connect with 32,000+ hikers worldwide. Share routes, gear reviews, and trail conditions in real-time.</p>
      </div>
      <div class="perk-card reveal reveal-delay-3">
        <div class="perk-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
          </svg>
        </div>
        <h3 class="perk-title">Safety First</h3>
        <p class="perk-body">Emergency beacon integration, SOS alerts, and automatic check-in notifications keep your loved ones informed.</p>
      </div>
    </div>
  </section>

  <!-- ══ QUOTE BANNER ══ -->
  <section class="section quote-section">
    <div class="quote-inner reveal">
      <div class="quote-mark">"</div>
      <blockquote class="quote-text">
        The mountains are calling and I must go. Every trail has a story — let us help you write yours.
      </blockquote>
      <cite class="quote-author">— John Muir, adapted</cite>
    </div>
  </section>

  <!-- ══ NEWSLETTER ══ -->
  <section class="section newsletter-section">
    <div class="newsletter-inner">
      <div class="newsletter-text reveal">
        <div class="section-label">Stay in the Loop</div>
        <h2 class="section-title">Get trail updates<br>straight to your inbox</h2>
        <p class="section-body">New routes, gear reviews, and seasonal guides — delivered monthly. No spam, unsubscribe any time.</p>
      </div>
      <div class="newsletter-form-wrap reveal reveal-delay-1">
        <form class="newsletter-form" id="newsletter-form" onsubmit="handleNewsletter(event)">
          <input
            class="newsletter-input"
            type="email"
            id="nl-email"
            placeholder="your@email.com"
            required
          />
          <button class="btn-gold" type="submit">
            Subscribe
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </button>
        </form>
        <p class="newsletter-note" id="nl-msg"></p>
      </div>
    </div>
  </section>

  <!-- ══ FOOTER ══ -->
  <footer>
    <div class="footer-grid">
      <div>
        <div class="footer-brand-name">MNTN</div>
        <p class="footer-brand-desc">Get out there &amp; discover your next slope, mountain &amp; destination!</p>
        <div class="footer-socials">
          <a href="#" aria-label="Instagram">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
              <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
              <circle cx="12" cy="12" r="4.5"/>
              <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>
            </svg>
          </a>
          <a href="#" aria-label="Twitter">
            <svg viewBox="0 0 24 24" fill="currentColor">
              <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.402 6.231H2.744l7.73-8.835L1.254 2.25H8.08l4.253 5.622L18.244 2.25zm-1.161 17.52h1.833L7.084 4.126H5.117l12 15.644z"/>
            </svg>
          </a>
        </div>
      </div>
      <div>
        <div class="footer-col-title">More on The Blog</div>
        <ul class="footer-links">
          <li><a href="#">About MNTN</a></li>
          <li><a href="#">Contributors &amp; Writers</a></li>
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
      <p class="footer-copy">
        Copyright 2025 MNTN, Inc. <a href="#">Terms &amp; Privacy</a>
      </p>
    </div>
  </footer>

  <script src="js/script.js"></script>
  <script>
  // ── Counter animation ──
  function animateCounters() {
    document.querySelectorAll('.stat-number').forEach(el => {
      const target = parseInt(el.dataset.target, 10);
      const duration = 1800;
      const step = target / (duration / 16);
      let current = 0;
      const timer = setInterval(() => {
        current = Math.min(current + step, target);
        el.textContent = Math.floor(current).toLocaleString();
        if (current >= target) clearInterval(timer);
      }, 16);
    });
  }

  const statsObserver = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        animateCounters();
        statsObserver.disconnect();
      }
    });
  }, { threshold: 0.3 });
  const statsEl = document.querySelector('.stats-section');
  if (statsEl) statsObserver.observe(statsEl);

  // ── Newsletter submit ──
  function handleNewsletter(e) {
    e.preventDefault();
    const email = document.getElementById('nl-email').value.trim();
    const msg   = document.getElementById('nl-msg');
    fetch('api/newsletter.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ email })
    })
    .then(r => r.json())
    .then(d => {
      msg.textContent = d.message || (d.success ? 'You\'re subscribed!' : 'Something went wrong.');
      msg.style.color = d.success ? 'var(--gold)' : '#e25c5c';
      if (d.success) document.getElementById('nl-email').value = '';
    })
    .catch(() => {
      msg.textContent = 'Network error — please try again.';
      msg.style.color = '#e25c5c';
    });
  }

  // ── Scroll reveal ──
  const ro = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); ro.unobserve(e.target); } });
  }, { threshold: 0.08 });
  document.querySelectorAll('.reveal').forEach(el => ro.observe(el));

  // ── Side counter: reacts to sections s0–s3, hides after last ──
  (function() {
    const sectionIds = ['s0','s1','s2','s3'];
    const items      = document.querySelectorAll('.counter-item');
    const progress   = document.querySelector('.counter-progress');
    const counter    = document.querySelector('.hero-counter');
    const total      = sectionIds.length;
    // last tracked section element
    const lastSection = document.getElementById(sectionIds[sectionIds.length - 1]);

    function setActive(index) {
      items.forEach((el, i) => el.classList.toggle('active', i === index));
      if (progress) {
        progress.style.height = (100 / total) + '%';
        progress.style.transform = 'translateY(' + (index * 100) + '%)';
      }
    }

    // observer for active index
    const sectionObserver = new IntersectionObserver(entries => {
      entries.forEach(e => {
        if (e.isIntersecting) {
          const idx = sectionIds.indexOf(e.target.id);
          if (idx !== -1) setActive(idx);
        }
      });
    }, { threshold: 0.35 });

    sectionIds.forEach(id => {
      const el = document.getElementById(id);
      if (el) sectionObserver.observe(el);
    });

    // observer to hide counter when past all sections
    if (lastSection && counter) {
      const hideObserver = new IntersectionObserver(entries => {
        entries.forEach(e => {
          // hide when last section scrolled fully out upward (below viewport = not intersecting after passing)
          if (!e.isIntersecting && e.boundingClientRect.top < 0) {
            counter.classList.add('counter-hidden');
          } else {
            counter.classList.remove('counter-hidden');
          }
        });
      }, { threshold: 0.05 });
      hideObserver.observe(lastSection);
    }

    setActive(0);
  })();
  </script>
</body>
</html>