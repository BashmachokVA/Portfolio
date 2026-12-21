<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: account.html');
    exit;
}
// If admin — redirect to admin panel
if ($_SESSION['user_role'] === 'admin') {
    header('Location: admin/dashboard.php');
    exit;
}

require __DIR__ . '/auth/db.php';
$db   = getDB();
$stmt = $db->prepare('SELECT * FROM users WHERE id=? LIMIT 1');
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header('Location: account.html');
    exit;
}

$fullName   = htmlspecialchars($user['first_name'] . ' ' . $user['last_name']);
$firstName  = htmlspecialchars($user['first_name']);
$email      = htmlspecialchars($user['email']);
$since      = date('F j, Y', strtotime($user['created_at']));
$lastLogin  = $user['last_login'] ? date('M j, Y — H:i', strtotime($user['last_login'])) : 'First visit';
$initials   = strtoupper(substr($user['first_name'],0,1) . substr($user['last_name'],0,1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>My Account — MNTN</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Raleway:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="css/user_dashboard.css">
</head>
<body>

<!-- NAV -->
<nav>
  <div class="nav-logo"><a href="home.php">MNTN</a></div>
  <ul class="nav-links">
    <li><a href="equipment.php">Equipment</a></li>
    <li><a href="about_us.php">About us</a></li>
    <li><a href="blog.php">Blog</a></li>
  </ul>
  <div class="nav-right">
    <div class="nav-user-chip">
      <div class="nav-avatar"><?= $initials ?></div>
      <?= $firstName ?>
    </div>
    <button class="nav-logout" onclick="confirmLogout()">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
      Sign Out
    </button>
  </div>
</nav>

<!-- HERO STRIP -->
<div class="hero-strip">
  <div class="hero-inner">
    <div class="profile-avatar"><?= $initials ?></div>
    <div class="hero-text">
      <div class="hero-eyebrow">My Account</div>
      <div class="hero-name"><?= $fullName ?></div>
      <div class="hero-email"><?= $email ?></div>
    </div>
    <div class="hero-meta-right">
      <div class="hero-since">Member since</div>
      <div class="hero-since-val"><?= $since ?></div>
      <div class="hero-login">Last login: <?= $lastLogin ?></div>
    </div>
  </div>
</div>

<!-- CONTENT -->
<div class="content">

  <!-- LEFT COLUMN -->
  <div>

    <!-- Flash -->
    <div id="flash" style="display:none;padding:14px 18px;margin-bottom:20px;font-size:12px;display:none;align-items:center;gap:10px;"></div>

    <!-- Edit Profile -->
    <div class="panel reveal">
      <div class="panel-head">
        <div class="panel-head-title">Profile Information</div>
        <button class="panel-action" onclick="toggleEdit()">Edit</button>
      </div>

      <!-- View mode -->
      <div id="view-mode">
        <div class="info-row"><span class="info-label">First Name</span><span class="info-val"><?= htmlspecialchars($user['first_name']) ?></span></div>
        <div class="info-row"><span class="info-label">Last Name</span><span class="info-val"><?= htmlspecialchars($user['last_name']) ?></span></div>
        <div class="info-row"><span class="info-label">Email</span><span class="info-val"><?= $email ?></span></div>
        <div class="info-row"><span class="info-label">Account Type</span><span class="info-val"><span class="tag tag-member">Member</span></span></div>
        <div class="info-row"><span class="info-label">Bio</span><span class="info-val" style="color:var(--muted)"><?= htmlspecialchars($user['bio'] ?? 'Not set') ?></span></div>
      </div>

      <!-- Edit mode -->
      <form id="edit-mode" style="display:none" onsubmit="saveProfile(event)">
        <div class="field-row">
          <div class="field-group"><label class="field-label">First Name</label><input class="field-input" name="first_name" value="<?= htmlspecialchars($user['first_name']) ?>" required/></div>
          <div class="field-group"><label class="field-label">Last Name</label><input class="field-input" name="last_name" value="<?= htmlspecialchars($user['last_name']) ?>" required/></div>
        </div>
        <div class="field-group"><label class="field-label">Email</label><input class="field-input" type="email" name="email" value="<?= $email ?>" required/></div>
        <div class="field-group"><label class="field-label">Bio</label><input class="field-input" name="bio" value="<?= htmlspecialchars($user['bio'] ?? '') ?>" placeholder="Short description about yourself…"/></div>
        <div style="display:flex;gap:10px;margin-top:4px">
          <button type="submit" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>Save Changes
          </button>
          <button type="button" class="btn btn-ghost" onclick="toggleEdit()">Cancel</button>
        </div>
      </form>
    </div>

    <!-- Change Password -->
    <div class="panel reveal r1">
      <div class="panel-head">
        <div class="panel-head-title">Change Password</div>
      </div>
      <form onsubmit="changePassword(event)">
        <div class="field-group"><label class="field-label">Current Password</label><input class="field-input" type="password" id="cp-current" placeholder="••••••••" required/></div>
        <div class="field-row">
          <div class="field-group"><label class="field-label">New Password</label><input class="field-input" type="password" id="cp-new" placeholder="Min 8 chars" required/></div>
          <div class="field-group"><label class="field-label">Confirm New</label><input class="field-input" type="password" id="cp-confirm" placeholder="Repeat" required/></div>
        </div>
        <button type="submit" class="btn btn-primary">Update Password</button>
      </form>
    </div>

  </div>

  <!-- RIGHT COLUMN -->
  <div>

    <!-- Mini stats -->
    <div class="mini-stats">
      <div class="mini-stat reveal">
        <div class="mini-stat-num" id="stat-orders">—</div>
        <div class="mini-stat-label">My Orders</div>
      </div>
      <div class="mini-stat reveal r1">
        <div class="mini-stat-num">1</div>
        <div class="mini-stat-label">Member Since</div>
      </div>
    </div>

    <!-- Activity -->
    <div class="panel reveal r2">
      <div class="panel-head">
        <div class="panel-head-title">Recent Activity</div>
      </div>
      <div class="activity-item">
        <div class="act-dot ok"></div>
        <div><div class="act-text">Account created successfully</div><div class="act-time"><?= $since ?></div></div>
      </div>
      <div class="activity-item">
        <div class="act-dot"></div>
        <div><div class="act-text">Last sign-in to your account</div><div class="act-time"><?= $lastLogin ?></div></div>
      </div>
      <div class="activity-item">
        <div class="act-dot ok"></div>
        <div><div class="act-text">Profile information saved</div><div class="act-time">Today</div></div>
      </div>
    </div>

    <!-- Sign Out card -->
    <div class="logout-card reveal r3">
      <div class="logout-card-title">Ready to leave?</div>
      <div class="logout-card-sub">You'll need to sign in again the next time you visit. Any unsaved changes will be lost.</div>
      <button class="logout-big-btn" onclick="confirmLogout()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        Sign Out of MNTN
      </button>
    </div>

  </div>
</div>

<div class="toast-wrap" id="toast-wrap"></div>

<script>
// ── EDIT TOGGLE ──
function toggleEdit() {
  const vm = document.getElementById('view-mode');
  const em = document.getElementById('edit-mode');
  const hidden = em.style.display === 'none';
  vm.style.display = hidden ? 'none' : '';
  em.style.display = hidden ? '' : 'none';
}

// ── SAVE PROFILE ──
function saveProfile(e) {
  e.preventDefault();
  const fd = new FormData(e.target);
  fd.append('action', 'update_profile');
  fetch('user_api.php', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(d => {
      toast(d.message || 'Saved!', d.success ? 'success' : 'danger');
      if (d.success) toggleEdit();
    });
}

// ── CHANGE PASSWORD ──
function changePassword(e) {
  e.preventDefault();
  const cur  = document.getElementById('cp-current').value;
  const np   = document.getElementById('cp-new').value;
  const conf = document.getElementById('cp-confirm').value;
  if (np !== conf) { toast('Passwords do not match.', 'danger'); return; }
  if (np.length < 8) { toast('Password must be at least 8 characters.', 'danger'); return; }
  const fd = new FormData();
  fd.append('action',   'change_password');
  fd.append('current',  cur);
  fd.append('new_pass', np);
  fetch('user_api.php', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(d => {
      toast(d.message || (d.success ? 'Password updated!' : 'Error'), d.success ? 'success' : 'danger');
      if (d.success) { document.getElementById('cp-current').value = ''; document.getElementById('cp-new').value = ''; document.getElementById('cp-confirm').value = ''; }
    });
}

// ── LOAD STATS ──
fetch('user_api.php', { method: 'POST', body: (() => { const f = new FormData(); f.append('action','get_my_stats'); return f; })() })
  .then(r => r.json()).then(d => {
    if (d.orders !== undefined) document.getElementById('stat-orders').textContent = d.orders;
  });

// ── LOGOUT ──
function confirmLogout() {
  if (confirm('Sign out of your MNTN account?')) {
    window.location.href = 'auth/logout.php';
  }
}

// ── TOAST ──
function toast(msg, type = '') {
  const t = document.createElement('div');
  t.className = 'toast ' + type;
  t.textContent = msg;
  document.getElementById('toast-wrap').appendChild(t);
  setTimeout(() => t.remove(), 3500);
}

// ── SCROLL REVEAL ──
new IntersectionObserver(entries => {
  entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); } });
}, { threshold: 0.08 }).observe || (() => {})();

const ro = new IntersectionObserver(entries => {
  entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
}, { threshold: 0.08 });
document.querySelectorAll('.reveal').forEach(el => ro.observe(el));
</script>
</body>
</html>