<?php
session_start();
if (!empty($_SESSION['user_id'])) {
    // Уже залогинен — сразу в дашборд
    if ($_SESSION['user_role'] === 'admin') {
        header('Location: admin/dashboard.php');
    } else {
        header('Location: dashboard.php');
    }
    exit;

if (session_status() === PHP_SESSION_NONE) session_start();
$activePage = 'account'; // 'about', 'home' для других страниц 
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Account — MNTN</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Raleway:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/nav.css">
  <link rel="stylesheet" href="css/account.css">
</head>
<body>
  <?php include __DIR__ . '/partials/nav.php'; ?>
  <!-- NAV -->


  <div class="page-wrapper">

    <!-- LEFT — editorial visual -->
    <div class="auth-visual">
      <div class="visual-grid"></div>
      <div class="visual-rule"></div>

      <!-- Mountain SVG silhouette -->
      <svg class="visual-mountain" viewBox="0 0 800 400" preserveAspectRatio="xMidYMax meet" xmlns="http://www.w3.org/2000/svg">
        <polygon points="0,400 200,100 320,220 440,60 560,180 680,80 800,200 800,400" fill="rgba(201,168,76,0.6)"/>
        <polygon points="0,400 150,180 280,280 400,120 530,240 650,140 800,260 800,400" fill="rgba(13,27,34,0.7)"/>
        <polygon points="0,400 100,250 240,320 360,190 480,290 620,200 800,310 800,400" fill="#08151c"/>
      </svg>

      <div class="visual-issue">
        <div class="issue-vol">MNTN / Account</div>
        <div class="issue-line"></div>
      </div>

      <div class="visual-content">
        <div class="visual-eyebrow">Your Journey Awaits</div>
        <div class="visual-headline">Every<br>summit<br>starts here.</div>
        <div class="visual-quote">
          Join a community of hikers, alpinists, and wilderness wanderers who live for the vertical world.
        </div>
        <div class="visual-stats">
          <div>
            <div class="stat-num">12K+</div>
            <div class="stat-label">Members</div>
          </div>
          <div>
            <div class="stat-num">340</div>
            <div class="stat-label">Routes</div>
          </div>
          <div>
            <div class="stat-num">48</div>
            <div class="stat-label">Countries</div>
          </div>
        </div>
      </div>
    </div>

    <!-- RIGHT — forms -->
    <div class="auth-form-panel">

      <!-- Tabs -->
      <div class="auth-tabs">
        <button class="auth-tab active" data-tab="register">Create Account</button>
        <button class="auth-tab" data-tab="login">Sign In</button>
      </div>

      <!-- ══ REGISTER PANEL ══ -->
      <div id="panel-register" class="form-panel active">

        <div class="form-title-group">
          <div class="form-eyebrow">New Member</div>
          <h1 class="form-title">Join the<br>mountain community.</h1>
        </div>

        <div class="flash-msg" id="reg-flash">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
          <span id="reg-flash-text"></span>
        </div>

        <!--
          PHP INTEGRATION NOTE:
          action="auth/register.php" method="POST"
          Fields: first_name, last_name, email, password, confirm_password, accept_terms
        -->
        <form id="form-register" novalidate
              data-action="auth/register.php"
              data-method="POST">

          <div class="field-row">
            <div class="field-group">
              <label class="field-label" for="reg-first">First Name</label>
              <input class="field-input" type="text" id="reg-first" name="first_name"
                     placeholder="Emma" autocomplete="given-name" required />
              <div class="field-hint error-msg" id="err-first">Please enter your first name.</div>
            </div>
            <div class="field-group">
              <label class="field-label" for="reg-last">Last Name</label>
              <input class="field-input" type="text" id="reg-last" name="last_name"
                     placeholder="Harlow" autocomplete="family-name" required />
              <div class="field-hint error-msg" id="err-last">Please enter your last name.</div>
            </div>
          </div>

          <div class="field-group">
            <label class="field-label" for="reg-email">Email Address</label>
            <input class="field-input" type="email" id="reg-email" name="email"
                   placeholder="emma@example.com" autocomplete="email" required />
            <div class="field-hint error-msg" id="err-email">Please enter a valid email.</div>
          </div>

          <div class="field-group">
            <label class="field-label" for="reg-pass">Password</label>
            <div class="field-input-wrap">
              <input class="field-input" type="password" id="reg-pass" name="password"
                     placeholder="Minimum 8 characters" autocomplete="new-password" required />
              <button type="button" class="toggle-pass" data-target="reg-pass" aria-label="Show password">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
              </button>
            </div>
            <div class="strength-bar">
              <div class="strength-seg" id="s1"></div>
              <div class="strength-seg" id="s2"></div>
              <div class="strength-seg" id="s3"></div>
              <div class="strength-seg" id="s4"></div>
            </div>
            <div class="field-hint error-msg" id="err-pass">Password must be at least 8 characters.</div>
          </div>

          <div class="field-group">
            <label class="field-label" for="reg-pass2">Confirm Password</label>
            <div class="field-input-wrap">
              <input class="field-input" type="password" id="reg-pass2" name="confirm_password"
                     placeholder="Repeat password" autocomplete="new-password" required />
              <button type="button" class="toggle-pass" data-target="reg-pass2" aria-label="Show password">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
              </button>
            </div>
            <div class="field-hint error-msg" id="err-pass2">Passwords do not match.</div>
          </div>

          <div class="check-group">
            <input class="check-box" type="checkbox" id="reg-terms" name="accept_terms" required />
            <label class="check-label" for="reg-terms">
              I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>. I understand that MNTN may send me trail updates and gear news.
            </label>
          </div>

          <button type="submit" class="submit-btn" id="reg-submit">
            Create My Account
          </button>

        </form>

        <div class="admin-hint">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/>
            <line x1="12" y1="16" x2="12.01" y2="16"/>
          </svg>
          <div class="admin-hint-text">
            <strong>Admin access?</strong> Admin accounts are assigned by the team. Switch to Sign In and use your admin credentials — the system detects your role automatically.
          </div>
        </div>

      </div>
      <!-- /register -->

      <!-- ══ LOGIN PANEL ══ -->
      <div id="panel-login" class="form-panel">

        <div class="form-title-group">
          <div class="form-eyebrow">Welcome Back</div>
          <h1 class="form-title">Back on<br>the trail.</h1>
        </div>

        <div class="flash-msg" id="login-flash">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
          <span id="login-flash-text"></span>
        </div>

        <!--
          PHP INTEGRATION NOTE:
          action="auth/login.php" method="POST"
          Fields: email, password, remember_me
          On success: redirect to dashboard.php or admin/dashboard.php based on role
        -->
        <form id="form-login" novalidate
              data-action="auth/login.php"
              data-method="POST">

          <div class="field-group">
            <label class="field-label" for="login-email">Email Address</label>
            <input class="field-input" type="email" id="login-email" name="email"
                   placeholder="your@email.com" autocomplete="email" required />
            <div class="field-hint error-msg" id="err-login-email">Please enter your email.</div>
          </div>

          <div class="field-group">
            <label class="field-label" for="login-pass">Password</label>
            <div class="field-input-wrap">
              <input class="field-input" type="password" id="login-pass" name="password"
                     placeholder="Your password" autocomplete="current-password" required />
              <button type="button" class="toggle-pass" data-target="login-pass" aria-label="Show password">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
              </button>
            </div>
            <div class="field-hint error-msg" id="err-login-pass">Please enter your password.</div>
          </div>

          <div class="forgot-link">
            <a href="forgot_password.html">Forgot your password?</a>
          </div>

          <div class="check-group">
            <input class="check-box" type="checkbox" id="login-remember" name="remember_me" />
            <label class="check-label" for="login-remember">Keep me signed in for 30 days</label>
          </div>

          <button type="submit" class="submit-btn" id="login-submit">
            Sign In
          </button>

        </form>

        <div class="admin-hint">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
          </svg>
          <div class="admin-hint-text">
            <strong>Admin users</strong> sign in here with their admin email and password. The system will redirect to the admin dashboard automatically based on role.
          </div>
        </div>

      </div>
      <!-- /login -->

    </div>
  </div>

  <script>
    // ── TAB SWITCHING ──
    const tabs = document.querySelectorAll('.auth-tab');
    const panels = document.querySelectorAll('.form-panel');

    tabs.forEach(tab => {
      tab.addEventListener('click', () => {
        tabs.forEach(t => t.classList.remove('active'));
        panels.forEach(p => p.classList.remove('active'));
        tab.classList.add('active');
        document.getElementById('panel-' + tab.dataset.tab).classList.add('active');

        // Re-animate fields on switch
        document.querySelectorAll('#panel-' + tab.dataset.tab + ' .field-group, #panel-' + tab.dataset.tab + ' .check-group, #panel-' + tab.dataset.tab + ' .submit-btn, #panel-' + tab.dataset.tab + ' .form-title-group').forEach((el, i) => {
          el.style.opacity = '0';
          el.style.transform = 'translateY(16px)';
          el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
          el.style.transitionDelay = (i * 0.07) + 's';
          setTimeout(() => {
            el.style.opacity = '1';
            el.style.transform = 'translateY(0)';
          }, 30);
        });
      });
    });

    // ── PASSWORD VISIBILITY TOGGLE ──
    document.querySelectorAll('.toggle-pass').forEach(btn => {
      btn.addEventListener('click', () => {
        const input = document.getElementById(btn.dataset.target);
        input.type = input.type === 'password' ? 'text' : 'password';
      });
    });

    // ── PASSWORD STRENGTH ──
    document.getElementById('reg-pass').addEventListener('input', function() {
      const v = this.value;
      const segs = [document.getElementById('s1'), document.getElementById('s2'), document.getElementById('s3'), document.getElementById('s4')];
      segs.forEach(s => { s.className = 'strength-seg'; });
      if (!v) return;
      let score = 0;
      if (v.length >= 8)  score++;
      if (v.length >= 12) score++;
      if (/[A-Z]/.test(v) && /[0-9]/.test(v)) score++;
      if (/[^a-zA-Z0-9]/.test(v)) score++;
      const labels = ['weak','fair','good','strong'];
      for (let i = 0; i < score; i++) segs[i].classList.add(labels[Math.min(score-1, 3)]);
    });

    // ── FORM VALIDATION (client-side) ──
    function showErr(id, show) {
      const el = document.getElementById(id);
      if (el) el.classList.toggle('show', show);
    }
    function markField(inputId, ok) {
      const el = document.getElementById(inputId);
      if (!el) return;
      el.classList.toggle('error', !ok);
      el.classList.toggle('success', ok);
    }

    // Register
    document.getElementById('form-register').addEventListener('submit', function(e) {
      e.preventDefault();
      let valid = true;

      const first = document.getElementById('reg-first').value.trim();
      const last  = document.getElementById('reg-last').value.trim();
      const email = document.getElementById('reg-email').value.trim();
      const pass  = document.getElementById('reg-pass').value;
      const pass2 = document.getElementById('reg-pass2').value;
      const terms = document.getElementById('reg-terms').checked;

      const okFirst = first.length > 0;
      const okLast  = last.length > 0;
      const okEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
      const okPass  = pass.length >= 8;
      const okPass2 = pass === pass2 && pass.length > 0;

      showErr('err-first',  !okFirst);  markField('reg-first',  okFirst);
      showErr('err-last',   !okLast);   markField('reg-last',   okLast);
      showErr('err-email',  !okEmail);  markField('reg-email',  okEmail);
      showErr('err-pass',   !okPass);   markField('reg-pass',   okPass);
      showErr('err-pass2',  !okPass2);  markField('reg-pass2',  okPass2);

      if (!okFirst || !okLast || !okEmail || !okPass || !okPass2 || !terms) return;

      // ── PHP HOOK ──
      // To connect to PHP, replace the block below with:
      //
      const btn = document.getElementById('reg-submit');
      btn.classList.add('loading');
      btn.textContent = 'Creating account…';
      const fd = new FormData(this);
      fetch(this.dataset.action, { method: 'POST', body: fd })
        .then(r => r.json())
        .then(data => {
          if (data.success) {
            window.location.href = data.redirect || 'dashboard.php';
          } else {
            showFlash('reg-flash', 'reg-flash-text', data.message, 'error');
            btn.classList.remove('loading');
            btn.textContent = 'Create My Account';
          }
        });

      // Demo feedback (remove when using PHP)
      // showFlash('reg-flash', 'reg-flash-text', 'Account created! Welcome to MNTN.', 'success');
      // document.getElementById('reg-submit').textContent = 'Account Created ✓';
    });

    // Login
    document.getElementById('form-login').addEventListener('submit', function(e) {
      e.preventDefault();
      const email = document.getElementById('login-email').value.trim();
      const pass  = document.getElementById('login-pass').value;

      const okEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
      const okPass  = pass.length >= 1;

      showErr('err-login-email', !okEmail); markField('login-email', okEmail);
      showErr('err-login-pass',  !okPass);  markField('login-pass',  okPass);
      if (!okEmail || !okPass) return;

      // ── PHP HOOK ──
      // To connect to PHP, replace the block below with:
      //
      const btn = document.getElementById('login-submit');
      btn.classList.add('loading');
      btn.textContent = 'Signing in…';
      const fd = new FormData(this);
      fetch(this.dataset.action, { method: 'POST', body: fd })
        .then(r => r.json())
        .then(data => {
          if (data.success) {
            window.location.href = data.redirect; // 'dashboard.php' or 'admin/dashboard.php'
          } else {
            showFlash('login-flash', 'login-flash-text', data.message, 'error');
            btn.classList.remove('loading');
            btn.textContent = 'Sign In';
          }
        });

      // Demo feedback (remove when using PHP)
      // showFlash('login-flash', 'login-flash-text', 'Signed in! Redirecting…', 'success');
    });

    function showFlash(flashId, textId, msg, type) {
      const el = document.getElementById(flashId);
      const txt = document.getElementById(textId);
      el.className = 'flash-msg show ' + type;
      txt.textContent = msg;
    }
  </script>
</body>
</html>
