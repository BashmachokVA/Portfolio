<?php // partials/nav.php
$isLogged  = !empty($_SESSION['user_id']);
$isAdmin   = $isLogged && $_SESSION['user_role'] === 'admin';
$firstName = $isLogged ? htmlspecialchars($_SESSION['user_first_name'] ?? '') : '';
$initials  = $isLogged ? htmlspecialchars($_SESSION['user_initials']   ?? '?') : '';
$activePage = $activePage ?? '';
?>
<nav id="main-nav">
  <div class="nav-logo"><a href="home.php">MNTN</a></div>
  <ul class="nav-links">
    <li><a href="equipment.php">Equipment</a></li>
    <li><a href="about_us.php" <?= $activePage==='about'   ? 'class="active"':'' ?>>About us</a></li>
    <li><a href="blog.php"     <?= $activePage==='blog'    ? 'class="active"':'' ?>>Blog</a></li>
  </ul>

  <?php if ($isLogged): ?>
    <!-- Залогинен — показываем чип с именем и кнопку выхода -->
    <div class="nav-right">
      <a href="<?= $isAdmin ? 'admin/dashboard.php' : 'dashboard.php' ?>" style="text-decoration:none">
        <div class="nav-user-chip">
          <div class="nav-avatar"><?= $initials ?></div>
          <?= $firstName ?>
        </div>
      </a>
      <a href="auth/logout.php" class="nav-logout">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
          <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
          <polyline points="16 17 21 12 16 7"/>
          <line x1="21" y1="12" x2="9" y2="12"/>
        </svg>
        Sign Out
      </a>
    </div>
  <?php else: ?>
    <!-- Не залогинен — обычная кнопка Account -->
    <a href="account.php">
      <div class="nav-account">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
          <circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
        </svg>
        Account
      </div>
    </a>
  <?php endif; ?>
</nav>