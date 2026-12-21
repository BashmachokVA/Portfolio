<?php
// ТОЛЬКО сессия вверху — без include нава
if (session_status() === PHP_SESSION_NONE) session_start();
$activePage = 'blog'; // 'about', 'home' для других страниц
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Blog — MNTN</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Raleway:wght@300;400;500;600&display=swap" rel="stylesheet" />
  
  <link rel="stylesheet" href="css/nav.css">
  <link rel="stylesheet" href="css/blog.css">
</head>
<body>
  <?php include __DIR__ . '/partials/nav.php'; ?>

  <!-- BLOG HERO — editorial masthead -->
  <section class="blog-hero">
    <div class="blog-masthead">
      <div class="blog-title-group">
        <div class="blog-eyebrow">The MNTN Journal</div>
        <div class="blog-main-title">Field<br>Notes</div>
      </div>
      <div class="blog-meta-right">
        <div class="blog-issue">Vol. 04 / Issue 11</div>
        <div class="blog-date">May 2026</div>
      </div>
    </div>
    <div class="filter-bar">
      <span class="filter-label">Filter</span>
      <button class="filter-btn active">All</button>
      <button class="filter-btn">Gear</button>
      <button class="filter-btn">Routes</button>
      <button class="filter-btn">Skills</button>
      <button class="filter-btn">Stories</button>
      <button class="filter-btn">Safety</button>
    </div>
  </section>

  <!-- FEATURED POST -->
  <section class="featured-section">
    <div class="featured-inner">
      <div class="featured-post reveal">
        <div class="featured-image">
          <div class="featured-image-placeholder">Photo — Main Feature</div>
          <!-- <img src="images/blog-featured.jpg" alt="The 10 Commandments of Alpine Camping"> -->
          <div class="featured-badge">Editor's Pick</div>
        </div>
        <div class="featured-content">
          <div class="post-category">Routes & Technique</div>
          <h2 class="featured-title">The 10 Commandments of Alpine Camping in the Cascades</h2>
          <p class="featured-excerpt">High-altitude overnight trips demand a different kind of respect. From leave-no-trace protocols above treeline to reading the evening cloud formations — here's what 15 years of alpine camping taught our team.</p>
          <div class="post-footer">
            <div class="post-author">
              <div class="author-avatar">JM</div>
              <div>
                <div class="author-name">Jake Morrison</div>
                <div class="author-date">May 18, 2026</div>
              </div>
            </div>
            <div class="read-time">12 min read</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- POST GRID -->
  <section class="grid-section">
    <div class="grid-header reveal">
      <div class="grid-header-title">Recent Posts</div>
      <div class="grid-header-line"></div>
      <div class="grid-count">24 articles</div>
    </div>

    <div class="posts-grid">

      <article class="post-card reveal">
        <div class="post-card-image">
          <div class="post-card-placeholder">Photo</div>
          <!-- <img src="images/blog-01.jpg" alt="..."> -->
          <div class="post-card-tag">Gear</div>
        </div>
        <div class="post-card-meta">Gear Review</div>
        <h3 class="post-card-title">The Best Trail Shoes of 2026 — Tested on 400 Miles of Real Terrain</h3>
        <p class="post-card-excerpt">We put seven leading models through coastal mud, granite scree, and long-distance thru-hikes to find the one that earns a permanent spot in your pack.</p>
        <div class="post-card-footer">
          <span>Sara Okonkwo</span>
          <span>8 min read</span>
        </div>
      </article>

      <article class="post-card reveal reveal-delay-1">
        <div class="post-card-image">
          <div class="post-card-placeholder">Photo</div>
          <!-- <img src="images/blog-02.jpg" alt="..."> -->
          <div class="post-card-tag">Safety</div>
        </div>
        <div class="post-card-meta">Safety</div>
        <h3 class="post-card-title">How to Read Weather on a Ridge — Signs Every Hiker Must Know</h3>
        <p class="post-card-excerpt">Cloud shapes, wind shifts, and pressure drops can telegraph a storm hours before it hits. Wilderness medic Mia Volkov breaks down the signals that save lives.</p>
        <div class="post-card-footer">
          <span>Mia Volkov</span>
          <span>6 min read</span>
        </div>
      </article>

      <article class="post-card reveal reveal-delay-2">
        <div class="post-card-image">
          <div class="post-card-placeholder">Photo</div>
          <!-- <img src="images/blog-03.jpg" alt="..."> -->
          <div class="post-card-tag">Stories</div>
        </div>
        <div class="post-card-meta">Stories</div>
        <h3 class="post-card-title">Solo at 4,000m: What Three Days Alone on the North Face Taught Me</h3>
        <p class="post-card-excerpt">A personal account of silence, bad decisions, perfect light, and the strange clarity that only altitude can bring.</p>
        <div class="post-card-footer">
          <span>Leo Tanaka</span>
          <span>10 min read</span>
        </div>
      </article>

      <article class="post-card reveal reveal-delay-1">
        <div class="post-card-image">
          <div class="post-card-placeholder">Photo</div>
          <!-- <img src="images/blog-04.jpg" alt="..."> -->
          <div class="post-card-tag">Skills</div>
        </div>
        <div class="post-card-meta">Skills</div>
        <h3 class="post-card-title">Navigation Without a Phone: A Practical Guide to Topo Maps</h3>
        <p class="post-card-excerpt">Batteries die. Signals disappear. The contour lines on a paper map never will. Here's how to actually read them before you need to.</p>
        <div class="post-card-footer">
          <span>Leo Tanaka</span>
          <span>9 min read</span>
        </div>
      </article>

      <article class="post-card reveal reveal-delay-2">
        <div class="post-card-image">
          <div class="post-card-placeholder">Photo</div>
          <!-- <img src="images/blog-05.jpg" alt="..."> -->
          <div class="post-card-tag">Routes</div>
        </div>
        <div class="post-card-meta">Routes</div>
        <h3 class="post-card-title">5 Overlooked Trails in the Pacific Northwest That Deserve a Cult Following</h3>
        <p class="post-card-excerpt">Past the Instagram crowds and beyond the AllTrails top 10 — these routes reward the hikers willing to do a little homework.</p>
        <div class="post-card-footer">
          <span>Jake Morrison</span>
          <span>7 min read</span>
        </div>
      </article>

      <article class="post-card reveal reveal-delay-3">
        <div class="post-card-image">
          <div class="post-card-placeholder">Photo</div>
          <!-- <img src="images/blog-06.jpg" alt="..."> -->
          <div class="post-card-tag">Gear</div>
        </div>
        <div class="post-card-meta">Gear</div>
        <h3 class="post-card-title">Ultralight Layering: The Exact System Our Team Uses from 0°C to 25°C</h3>
        <p class="post-card-excerpt">Four layers, two conditions, one bag. After testing seventeen combinations, we landed on the most versatile system for shoulder-season mountain hiking.</p>
        <div class="post-card-footer">
          <span>Sara Okonkwo</span>
          <span>11 min read</span>
        </div>
      </article>

    </div>
  </section>

  <!-- NEWSLETTER -->
  <section class="newsletter-section">
    <div class="newsletter-inner reveal">
      <div>
        <div class="newsletter-label">Stay in the Loop</div>
        <h2 class="newsletter-title">Weekly trail notes,<br>straight to your inbox.</h2>
        <p class="newsletter-sub">No ads. No filler. Just the best routes, gear picks, and field reports — every Friday.</p>
      </div>
      <div class="newsletter-form">
        <input class="newsletter-input" type="email" placeholder="your@email.com" />
        <button class="newsletter-btn">Subscribe</button>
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
    }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
    reveals.forEach(el => observer.observe(el));

    // Filter buttons
    document.querySelectorAll('.filter-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
      });
    });

    // Newsletter
    document.querySelector('.newsletter-btn').addEventListener('click', () => {
      const input = document.querySelector('.newsletter-input');
      if (input.value) {
        input.value = '';
        input.placeholder = 'You\'re in! ✓';
        setTimeout(() => input.placeholder = 'your@email.com', 3000);
      }
    });
  </script>
</body>
</html>
