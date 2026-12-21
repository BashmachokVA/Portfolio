<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$activePage = 'equipment';

$isLogged = !empty($_SESSION['user_id']);
$isAdmin  = $isLogged && ($_SESSION['user_role'] === 'admin');

// Load featured product from DB for hero card
$featuredProduct = null;
try {
    require_once __DIR__ . '/auth/db.php';
    $db = getDB();
    $stmt = $db->query("SELECT * FROM products WHERE is_featured=1 AND is_active=1 ORDER BY created_at DESC LIMIT 1");
    $featuredProduct = $stmt->fetch();
} catch (Exception $e) { /* no DB yet */ }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Equipment — MNTN</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Raleway:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  
  <link rel="stylesheet" href="css/nav.css">
  <link rel="stylesheet" href="css/equipment.css">
</head>
<body>

<?php include __DIR__ . '/partials/nav.php'; ?>

<!-- ══ HERO ══ -->
<section class="eq-hero">
  <div class="eq-hero-bg"></div>
  <div class="eq-hero-grid"></div>
  <div class="eq-hero-number">GEAR</div>

  <div class="eq-hero-inner">
    <!-- Left -->
    <div class="eq-hero-left">
      <div class="eq-hero-eyebrow">MNTN Equipment Store</div>
      <h1 class="eq-hero-title">
        Gear that<br>
        <em>performs</em><br>
        at altitude.
      </h1>
      <p class="eq-hero-desc">
        Every item in our store has been tested on real terrain by our team of alpinists and trail runners. No guesswork. No compromises. Just equipment that earns its place in your pack.
      </p>
      <div class="eq-hero-cta">
        <button class="btn-gold" onclick="document.getElementById('shop').scrollIntoView({behavior:'smooth'})">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
          Shop All Gear
        </button>
        <button class="btn-outline" onclick="filterByCategory('footwear')">Trail Footwear →</button>
      </div>
    </div>

    <!-- Right — featured product -->
    <div class="eq-hero-card">
      <?php if ($featuredProduct): ?>
        <div class="eq-hero-card-badge">★ Staff Pick</div>
        <div class="eq-hero-card-img">
          <?php if (!empty($featuredProduct['image_url'])): ?>
            <img src="<?= htmlspecialchars($featuredProduct['image_url']) ?>" alt="<?= htmlspecialchars($featuredProduct['name']) ?>"/>
          <?php else: ?>
            <div class="eq-hero-card-img-placeholder">Product Image</div>
          <?php endif; ?>
        </div>
        <div class="eq-hero-card-cat"><?= htmlspecialchars($featuredProduct['category']) ?></div>
        <div class="eq-hero-card-name"><?= htmlspecialchars($featuredProduct['name']) ?></div>
        <div class="eq-hero-card-price">
          $<?= number_format($featuredProduct['price'], 2) ?>
          <span><?= $featuredProduct['stock'] > 0 ? 'In Stock' : 'Sold Out' ?></span>
        </div>
      <?php else: ?>
        <div class="eq-hero-card-badge">★ Staff Pick</div>
        <div class="eq-hero-card-img"><div class="eq-hero-card-img-placeholder">Featured Product</div></div>
        <div class="eq-hero-card-cat">Footwear</div>
        <div class="eq-hero-card-name">Trail Pro X — Alpine Edition</div>
        <div class="eq-hero-card-price">$189.00 <span>In Stock</span></div>
      <?php endif; ?>
    </div>
  </div>

  <div class="eq-scroll">
    <div class="eq-scroll-line"></div>
    scroll to explore
  </div>
</section>

<!-- ══ STATS ══ -->
<div class="eq-stats">
  <div class="eq-stats-inner">
    <div class="eq-stat reveal">
      <div class="eq-stat-num" id="stat-total">—</div>
      <div class="eq-stat-label">Products Available</div>
    </div>
    <div class="eq-stat reveal">
      <div class="eq-stat-num">6</div>
      <div class="eq-stat-label">Categories</div>
    </div>
    <div class="eq-stat reveal">
      <div class="eq-stat-num">100%</div>
      <div class="eq-stat-label">Field Tested</div>
    </div>
    <div class="eq-stat reveal">
      <div class="eq-stat-num">48h</div>
      <div class="eq-stat-label">Express Dispatch</div>
    </div>
  </div>
</div>

<!-- ══ SHOP ══ -->
<section class="eq-shop" id="shop">
  <div class="eq-shop-header">
    <div class="eq-shop-title-group">
      <div class="eq-shop-eyebrow">The Collection</div>
      <h2 class="eq-shop-title">All Equipment</h2>
    </div>
    <div class="eq-result-count">Showing <strong id="count-display">0</strong> products</div>
  </div>

  <!-- Category filters -->
  <div class="eq-filters">
    <button class="eq-filter-btn active" data-cat="all" onclick="filterByCategory('all')">All</button>
    <button class="eq-filter-btn" data-cat="footwear"   onclick="filterByCategory('footwear')">Footwear</button>
    <button class="eq-filter-btn" data-cat="apparel"    onclick="filterByCategory('apparel')">Apparel</button>
    <button class="eq-filter-btn" data-cat="navigation" onclick="filterByCategory('navigation')">Navigation</button>
    <button class="eq-filter-btn" data-cat="safety"     onclick="filterByCategory('safety')">Safety</button>
    <button class="eq-filter-btn" data-cat="camping"    onclick="filterByCategory('camping')">Camping</button>
    <button class="eq-filter-btn" data-cat="climbing"   onclick="filterByCategory('climbing')">Climbing</button>
    <button class="eq-filter-btn" data-cat="other"      onclick="filterByCategory('other')">Other</button>
  </div>

  <!-- Sort -->
  <div class="eq-sort-row">
    <span class="eq-sort-label">Sort by</span>
    <select class="eq-sort-select" id="sort-select" onchange="applySortAndFilter()">
      <option value="newest">Newest First</option>
      <option value="price_asc">Price: Low → High</option>
      <option value="price_desc">Price: High → Low</option>
      <option value="name">Name A–Z</option>
      <option value="stock">In Stock First</option>
    </select>
  </div>

  <!-- Product grid -->
  <div class="eq-grid" id="eq-grid">
    <!-- Skeleton loaders -->
    <?php for($i=0;$i<6;$i++): ?>
    <div class="eq-card visible">
      <div class="eq-card-image skel" style="aspect-ratio:4/3"></div>
      <div class="eq-card-body">
        <div class="skel" style="height:10px;width:60px;margin-bottom:12px"></div>
        <div class="skel" style="height:18px;width:80%;margin-bottom:10px"></div>
        <div class="skel" style="height:12px;width:100%;margin-bottom:6px"></div>
        <div class="skel" style="height:12px;width:70%;margin-bottom:20px"></div>
        <div class="skel" style="height:1px;width:100%;margin-bottom:16px"></div>
        <div style="display:flex;justify-content:space-between">
          <div class="skel" style="height:22px;width:70px"></div>
          <div class="skel" style="height:12px;width:60px"></div>
        </div>
      </div>
    </div>
    <?php endfor; ?>
  </div>
</section>

<!-- ══ FEATURE BANNER ══ -->
<section class="eq-banner">
  <div class="eq-banner-inner">
    <div class="reveal">
      <div class="eq-banner-eyebrow">Why MNTN Gear</div>
      <h2 class="eq-banner-title">Every product<br>earns its place.</h2>
      <p class="eq-banner-desc">
        We don't stock anything we haven't tested personally across at least three seasons and multiple terrain types. If it failed in the field, it doesn't make it to the store.
      </p>
      <ul class="eq-banner-features">
        <li>Tested by our team across 140+ documented trails</li>
        <li>Full refund within 30 days — no questions asked</li>
        <li>Free express shipping on orders over $120</li>
        <li>Lifetime repair support on selected items</li>
        <li>Carbon-neutral packaging on every order</li>
      </ul>
      <button class="btn-gold" onclick="document.getElementById('shop').scrollIntoView({behavior:'smooth'})">
        Start Shopping
      </button>
    </div>
    <div class="eq-banner-visual reveal">
      <div class="eq-banner-visual-placeholder">Photo — Field Testing</div>
    </div>
  </div>
</section>

<!-- ══ NEWSLETTER ══ -->
<section class="eq-nl">
  <div class="eq-nl-inner">
    <div class="reveal">
      <div class="eq-nl-eyebrow">Stay Updated</div>
      <h2 class="eq-nl-title">New gear drops,<br>first to your inbox.</h2>
      <p class="eq-nl-sub">Get early access to new products, exclusive member discounts, and field reports from our team before anyone else.</p>
    </div>
    <div class="reveal">
      <div class="eq-nl-form">
        <input class="eq-nl-input" type="email" id="nl-email" placeholder="your@email.com"/>
        <button class="eq-nl-btn" onclick="subscribeNewsletter()">Get Early Access</button>
        <p class="eq-nl-note">No spam. Unsubscribe anytime. We respect your inbox as much as we respect the mountain.</p>
      </div>
    </div>
  </div>
</section>

<!-- ══ FOOTER ══ -->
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
    <p class="footer-copy" style="color:rgba(138,155,171,0.5)">All products field-tested by the MNTN team.</p>
  </div>
</footer>

<!-- ══ PRODUCT DETAIL MODAL ══ -->
<div class="eq-modal-overlay" id="product-modal" onclick="closeProductModal(event)">
  <div class="eq-modal">
    <div class="eq-modal-header">
      <div class="eq-modal-title" id="modal-name">Product Name</div>
      <button class="eq-modal-close" onclick="document.getElementById('product-modal').classList.remove('open')">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <div class="eq-modal-body">
      <div class="eq-modal-img" id="modal-img">
        <div class="eq-modal-img-placeholder">Product Image</div>
      </div>
      <div class="eq-modal-cat" id="modal-cat">Category</div>
      <div class="eq-modal-desc" id="modal-desc">Description goes here.</div>
      <div class="eq-modal-meta">
        <div class="eq-modal-meta-item">
          <div class="eq-modal-meta-label">Price</div>
          <div class="eq-modal-meta-val gold" id="modal-price">$0.00</div>
        </div>
        <div class="eq-modal-meta-item">
          <div class="eq-modal-meta-label">In Stock</div>
          <div class="eq-modal-meta-val" id="modal-stock">—</div>
        </div>
      </div>
    </div>
    <div class="eq-modal-footer">
      <button class="btn-gold" style="flex:1" id="modal-buy-btn">
        <?= $isLogged ? 'Add to Cart' : 'Sign In to Purchase' ?>
      </button>
      <button class="btn-outline" onclick="document.getElementById('product-modal').classList.remove('open')">Close</button>
    </div>
  </div>
</div>

<div class="toast-wrap" id="toast-wrap"></div>

<script>
// ── STATE ──
let allProducts  = [];
let activeFilter = 'all';

// ── LOAD PRODUCTS ──
async function loadProducts() {
  try {
    const res  = await fetch('equipment_api.php?action=get_products');
    const data = await res.json();
    allProducts = data.products || [];
    document.getElementById('stat-total').textContent = allProducts.length;
    renderGrid(allProducts);
  } catch(e) {
    document.getElementById('eq-grid').innerHTML =
      '<div class="eq-empty"><div class="eq-empty-icon">⛰</div><div class="eq-empty-text">Could not load products. Please try again.</div></div>';
  }
}

// ── RENDER GRID ──
function renderGrid(products) {
  const grid = document.getElementById('eq-grid');
  document.getElementById('count-display').textContent = products.length;

  if (!products.length) {
    grid.innerHTML = '<div class="eq-empty"><div class="eq-empty-icon">⛰</div><div class="eq-empty-text">No products found in this category.</div></div>';
    return;
  }

  grid.innerHTML = products.map((p, i) => {
    const isNew   = isNewProduct(p.created_at);
    const isLow   = p.stock > 0 && p.stock <= 5;
    const isSale  = p.original_price && parseFloat(p.original_price) > parseFloat(p.price);
    const inStock = p.stock > 0;

    return `
    <div class="eq-card" style="transition-delay:${(i % 3) * 0.08}s" onclick="openProduct(${p.id})">
      <div class="eq-card-image">
        ${p.image_url
          ? `<img src="${esc(p.image_url)}" alt="${esc(p.name)}" loading="lazy"/>`
          : `<div class="eq-card-image-placeholder">${esc(p.category)}</div>`
        }
        ${isNew  ? '<div class="eq-card-tag new">New</div>'  : ''}
        ${isSale ? '<div class="eq-card-tag sale">Sale</div>' : (!isNew ? `<div class="eq-card-tag">${esc(p.category)}</div>` : '')}
        ${isLow  ? `<div class="eq-card-stock-low">Only ${p.stock} left</div>` : ''}
        <div class="eq-card-overlay">
          <button class="eq-card-overlay-btn" onclick="event.stopPropagation();openProduct(${p.id})">View Details →</button>
        </div>
      </div>
      <div class="eq-card-body">
        <div class="eq-card-category">${esc(p.category)}</div>
        <div class="eq-card-name">${esc(p.name)}</div>
        <div class="eq-card-desc">${esc(p.description || 'Premium mountain equipment, field tested by our team.')}</div>
        <div class="eq-card-footer">
          <div class="eq-card-price">
            $${parseFloat(p.price).toFixed(2)}
            ${isSale ? `<span class="orig">$${parseFloat(p.original_price).toFixed(2)}</span>` : ''}
          </div>
          <div class="eq-card-stock ${isLow ? 'low' : ''}">
            ${inStock ? (isLow ? `Only ${p.stock} left` : `${p.stock} in stock`) : 'Sold out'}
          </div>
        </div>
      </div>
    </div>`;
  }).join('');

  // Trigger reveal
  requestAnimationFrame(() => {
    document.querySelectorAll('.eq-card').forEach(c => c.classList.add('visible'));
  });
}

// ── FILTER ──
function filterByCategory(cat) {
  activeFilter = cat;
  document.querySelectorAll('.eq-filter-btn').forEach(b => {
    b.classList.toggle('active', b.dataset.cat === cat);
  });
  applySortAndFilter();
}

function applySortAndFilter() {
  let products = activeFilter === 'all'
    ? [...allProducts]
    : allProducts.filter(p => p.category === activeFilter);

  const sort = document.getElementById('sort-select').value;
  if (sort === 'price_asc')  products.sort((a,b) => a.price - b.price);
  if (sort === 'price_desc') products.sort((a,b) => b.price - a.price);
  if (sort === 'name')       products.sort((a,b) => a.name.localeCompare(b.name));
  if (sort === 'newest')     products.sort((a,b) => new Date(b.created_at) - new Date(a.created_at));
  if (sort === 'stock')      products.sort((a,b) => b.stock - a.stock);

  renderGrid(products);
}

// ── PRODUCT MODAL ──
function openProduct(id) {
  const p = allProducts.find(x => x.id == id);
  if (!p) return;

  document.getElementById('modal-name').textContent  = p.name;
  document.getElementById('modal-cat').textContent   = p.category.toUpperCase();
  document.getElementById('modal-desc').textContent  = p.description || 'Premium mountain equipment, field tested by our team.';
  document.getElementById('modal-price').textContent = '$' + parseFloat(p.price).toFixed(2);
  document.getElementById('modal-stock').textContent = p.stock > 0 ? p.stock + ' units' : 'Sold Out';

  const imgEl = document.getElementById('modal-img');
  imgEl.innerHTML = p.image_url
    ? `<img src="${esc(p.image_url)}" alt="${esc(p.name)}" style="width:100%;height:100%;object-fit:cover"/>`
    : '<div class="eq-modal-img-placeholder">Product Image</div>';

  const buyBtn = document.getElementById('modal-buy-btn');
  <?php if ($isLogged): ?>
    buyBtn.textContent = p.stock > 0 ? 'Add to Cart' : 'Out of Stock';
    buyBtn.disabled    = p.stock <= 0;
    buyBtn.onclick     = () => { toast('Added to cart — coming soon!', 'success'); };
  <?php else: ?>
    buyBtn.textContent = 'Sign In to Purchase';
    buyBtn.onclick     = () => { window.location.href = 'account.php'; };
  <?php endif; ?>

  document.getElementById('product-modal').classList.add('open');
}

function closeProductModal(e) {
  if (e.target === document.getElementById('product-modal')) {
    document.getElementById('product-modal').classList.remove('open');
  }
}

// ── NEWSLETTER ──
async function subscribeNewsletter() {
  const email = document.getElementById('nl-email').value.trim();
  if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    toast('Please enter a valid email.', 'danger');
    return;
  }
  const fd = new FormData();
  fd.append('email', email);
  const res  = await fetch('equipment_api.php?action=subscribe', { method:'POST', body: fd });
  const data = await res.json();
  toast(data.message || 'Subscribed!', data.success ? 'success' : 'danger');
  if (data.success) document.getElementById('nl-email').value = '';
}

// ── HELPERS ──
function esc(str) {
  const d = document.createElement('div');
  d.textContent = str || '';
  return d.innerHTML;
}
function isNewProduct(dateStr) {
  if (!dateStr) return false;
  return (Date.now() - new Date(dateStr)) < 7 * 24 * 60 * 60 * 1000;
}
function toast(msg, type = '') {
  const t = document.createElement('div');
  t.className = 'toast ' + type;
  t.textContent = msg;
  document.getElementById('toast-wrap').appendChild(t);
  setTimeout(() => t.remove(), 3500);
}

// ── SCROLL REVEAL ──
const ro = new IntersectionObserver(entries => {
  entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); ro.unobserve(e.target); } });
}, { threshold: 0.08 });
document.querySelectorAll('.reveal, .eq-stat').forEach(el => ro.observe(el));

// ── NAV SCROLL ──
const nav = document.getElementById('main-nav');
if (nav) window.addEventListener('scroll', () => nav.classList.toggle('scrolled', window.scrollY > 60));

// ── INIT ──
loadProducts();
</script>
</body>
</html>
