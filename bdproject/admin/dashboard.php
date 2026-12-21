<?php
session_start();
if (empty($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../account.html');
    exit;
}
$adminName = htmlspecialchars($_SESSION['user_name'] ?? 'Admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Panel — MNTN</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Raleway:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="../css/admin_dashboard.css">
</head>
<body>

<!-- ══ SIDEBAR ══ -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-logo">
    <div class="sidebar-logo-name">MNTN</div>
    <div class="sidebar-logo-tag">Admin Panel</div>
  </div>

  <div class="sidebar-admin-badge">
    <div class="admin-badge-avatar"><?= strtoupper(substr($adminName, 0, 2)) ?></div>
    <div>
      <div class="admin-badge-name"><?= $adminName ?></div>
      <div class="admin-badge-role">Administrator</div>
    </div>
  </div>

  <nav class="sidebar-nav">
    <div class="sidebar-section-label">Overview</div>
    <a class="sidebar-link active" data-sec="dashboard" onclick="showSection('dashboard',this)">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
      Dashboard
    </a>
    <a class="sidebar-link" data-sec="database" onclick="showSection('database',this)">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14c0 1.66 4.03 3 9 3s9-1.34 9-3V5"/><path d="M3 12c0 1.66 4.03 3 9 3s9-1.34 9-3"/></svg>
      Database Viewer
      <span class="badge">5</span>
    </a>

    <div class="sidebar-section-label">Management</div>
    <a class="sidebar-link" data-sec="users" onclick="showSection('users',this)">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      Users
    </a>
    <a class="sidebar-link" data-sec="products" onclick="showSection('products',this)">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
      Products
    </a>
    <a class="sidebar-link" data-sec="orders" onclick="showSection('orders',this)">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
      Orders
      <span class="badge danger">3</span>
    </a>
    <a class="sidebar-link" data-sec="newsletter" onclick="showSection('newsletter',this)">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
      Newsletter
    </a>

    <div class="sidebar-section-label">Tools</div>
    <a class="sidebar-link" data-sec="promote" onclick="showSection('promote',this)">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
      Promote Users
    </a>
    <a class="sidebar-link" data-sec="logs" onclick="showSection('logs',this)">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
      Activity Log
    </a>
  </nav>

  <div class="sidebar-footer">
    <button class="logout-btn" onclick="location.href='../auth/logout.php'">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
      Sign Out
    </button>
  </div>
</aside>

<!-- ══ MAIN ══ -->
<div class="main">

  <!-- TOP BAR -->
  <div class="topbar">
    <div class="topbar-title">
      <span id="topbar-label">Dashboard</span>
    </div>
    <div class="topbar-right">
      <div class="topbar-time" id="clock"></div>
      <div class="topbar-dot" title="System Online"></div>
    </div>
  </div>

  <!-- ══ SECTION: DASHBOARD ══ -->
  <div class="page-section active" id="sec-dashboard">
    <div class="sec-header reveal">
      <div>
        <div class="sec-eyebrow">Overview</div>
        <div class="sec-title">Good to have you back,<br><em style="font-style:italic;color:var(--gold-l)"><?= $adminName ?></em></div>
      </div>
    </div>

    <div class="stats-grid">
      <div class="stat-card reveal">
        <div class="stat-label">Total Users</div>
        <div class="stat-num" id="stat-users">—</div>
        <div class="stat-sub">registered members</div>
        <div class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></div>
      </div>
      <div class="stat-card info reveal reveal-1">
        <div class="stat-label">Products</div>
        <div class="stat-num" id="stat-products">—</div>
        <div class="stat-sub">in catalogue</div>
        <div class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/></svg></div>
      </div>
      <div class="stat-card danger reveal reveal-2">
        <div class="stat-label">Pending Orders</div>
        <div class="stat-num" id="stat-orders">—</div>
        <div class="stat-sub">awaiting processing</div>
        <div class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M9 11l3 3L22 4"/></svg></div>
      </div>
      <div class="stat-card success reveal reveal-3">
        <div class="stat-label">Subscribers</div>
        <div class="stat-num" id="stat-subs">—</div>
        <div class="stat-sub">newsletter list</div>
        <div class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/></svg></div>
      </div>
    </div>

    <div class="grid-3">
      <div class="panel reveal">
        <div class="panel-title">
          Recent Users
          <span class="panel-title-action" onclick="showSection('users', document.querySelector('[data-sec=users]'))">View All →</span>
        </div>
        <table class="data-table" id="dash-users-table">
          <thead><tr><th>Name</th><th>Role</th><th>Status</th></tr></thead>
          <tbody id="dash-users-body">
            <tr><td colspan="3" style="color:var(--muted);font-size:11px">Loading…</td></tr>
          </tbody>
        </table>
      </div>
      <div>
        <div class="panel reveal reveal-1" style="margin-bottom:16px">
          <div class="panel-title">Quick Actions</div>
          <div class="quick-grid">
            <button class="quick-btn" onclick="openModal('modal-add-user')">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
              <div><div class="quick-btn-title">Add User</div><div class="quick-btn-sub">Create new account</div></div>
            </button>
            <button class="quick-btn" onclick="openModal('modal-add-product')">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
              <div><div class="quick-btn-title">Add Product</div><div class="quick-btn-sub">New catalogue item</div></div>
            </button>
            <button class="quick-btn" onclick="showSection('promote', document.querySelector('[data-sec=promote]'))">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
              <div><div class="quick-btn-title">Promote</div><div class="quick-btn-sub">Assign admin role</div></div>
            </button>
            <button class="quick-btn" onclick="showSection('database', document.querySelector('[data-sec=database]'))">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14c0 1.66 4.03 3 9 3s9-1.34 9-3V5"/><path d="M3 12c0 1.66 4.03 3 9 3s9-1.34 9-3"/></svg>
              <div><div class="quick-btn-title">Database</div><div class="quick-btn-sub">View all tables</div></div>
            </button>
          </div>
        </div>
        <div class="panel reveal reveal-2">
          <div class="panel-title">Activity Log</div>
          <div id="activity-log">
            <div class="log-item"><div class="log-dot gold"></div><div><div class="log-text">Admin panel accessed</div><div class="log-time">Just now</div></div></div>
            <div class="log-item"><div class="log-dot success"></div><div><div class="log-text">New user registered: emma@example.com</div><div class="log-time">2 min ago</div></div></div>
            <div class="log-item"><div class="log-dot info"></div><div><div class="log-text">Product "Trail Shoes Pro" updated</div><div class="log-time">1 hr ago</div></div></div>
            <div class="log-item"><div class="log-dot danger"></div><div><div class="log-text">Order #007 cancelled by user</div><div class="log-time">3 hr ago</div></div></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ══ SECTION: DATABASE ══ -->
  <div class="page-section" id="sec-database">
    <div class="sec-header reveal">
      <div>
        <div class="sec-eyebrow">Database</div>
        <div class="sec-title">Live Database<br>Viewer</div>
      </div>
    </div>

    <div class="panel reveal">
      <div class="db-tabs">
        <button class="db-tab active" onclick="switchDbTab('users',this)">Users</button>
        <button class="db-tab" onclick="switchDbTab('admins',this)">Admins</button>
        <button class="db-tab" onclick="switchDbTab('products',this)">Products</button>
        <button class="db-tab" onclick="switchDbTab('orders',this)">Orders</button>
        <button class="db-tab" onclick="switchDbTab('newsletter',this)">Newsletter</button>
      </div>

      <!-- users -->
      <div class="db-panel active" id="db-users">
        <div class="db-toolbar">
          <input class="db-search" placeholder="Search users…" oninput="filterTable(this,'db-users-tbody')"/>
          <button class="btn btn-primary" onclick="openModal('modal-add-user')">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg> Add User
          </button>
        </div>
        <div class="table-wrap">
          <table class="data-table">
            <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Last Login</th><th>Registered</th><th>Actions</th></tr></thead>
            <tbody id="db-users-tbody">
              <tr><td colspan="8" style="color:var(--muted)">Loading from database…</td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- admins -->
      <div class="db-panel" id="db-admins">
        <div class="table-wrap">
          <table class="data-table">
            <thead><tr><th>ID</th><th>User</th><th>Email</th><th>Permissions</th><th>Added</th><th>Actions</th></tr></thead>
            <tbody id="db-admins-tbody">
              <tr><td colspan="6" style="color:var(--muted)">Loading…</td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- products -->
      <div class="db-panel" id="db-products">
        <div class="db-toolbar">
          <input class="db-search" placeholder="Search products…" oninput="filterTable(this,'db-products-tbody')"/>
          <button class="btn btn-primary" onclick="openModal('modal-add-product')">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg> Add Product
          </button>
        </div>
        <div class="table-wrap">
          <table class="data-table">
            <thead><tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Featured</th><th>Active</th><th>Actions</th></tr></thead>
            <tbody id="db-products-tbody">
              <tr><td colspan="8" style="color:var(--muted)">Loading…</td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- orders -->
      <div class="db-panel" id="db-orders">
        <div class="table-wrap">
          <table class="data-table">
            <thead><tr><th>ID</th><th>User</th><th>Status</th><th>Total</th><th>Created</th><th>Actions</th></tr></thead>
            <tbody id="db-orders-tbody">
              <tr><td colspan="6" style="color:var(--muted)">Loading…</td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- newsletter -->
      <div class="db-panel" id="db-newsletter">
        <div class="table-wrap">
          <table class="data-table">
            <thead><tr><th>ID</th><th>Email</th><th>Confirmed</th><th>Unsubscribed</th><th>Subscribed At</th><th>Actions</th></tr></thead>
            <tbody id="db-newsletter-tbody">
              <tr><td colspan="6" style="color:var(--muted)">Loading…</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- ══ SECTION: USERS ══ -->
  <div class="page-section" id="sec-users">
    <div class="sec-header reveal">
      <div><div class="sec-eyebrow">Management</div><div class="sec-title">User Management</div></div>
      <button class="btn btn-primary" onclick="openModal('modal-add-user')">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg> Add User
      </button>
    </div>
    <div class="panel reveal">
      <div class="db-toolbar">
        <input class="db-search" placeholder="Search by name or email…" oninput="filterTable(this,'users-tbody')"/>
      </div>
      <div class="table-wrap">
        <table class="data-table">
          <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Last Login</th><th>Actions</th></tr></thead>
          <tbody id="users-tbody">
            <tr><td colspan="7" style="color:var(--muted)">Loading…</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ══ SECTION: PRODUCTS ══ -->
  <div class="page-section" id="sec-products">
    <div class="sec-header reveal">
      <div><div class="sec-eyebrow">Management</div><div class="sec-title">Products</div></div>
      <button class="btn btn-primary" onclick="openModal('modal-add-product')">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg> Add Product
      </button>
    </div>
    <div class="panel reveal">
      <div class="table-wrap">
        <table class="data-table">
          <thead><tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Featured</th><th>Active</th><th>Actions</th></tr></thead>
          <tbody id="products-tbody">
            <tr><td colspan="8" style="color:var(--muted)">Loading…</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ══ SECTION: ORDERS ══ -->
  <div class="page-section" id="sec-orders">
    <div class="sec-header reveal">
      <div><div class="sec-eyebrow">Management</div><div class="sec-title">Orders</div></div>
    </div>
    <div class="panel reveal">
      <div class="table-wrap">
        <table class="data-table">
          <thead><tr><th>ID</th><th>User</th><th>Status</th><th>Total</th><th>Date</th><th>Actions</th></tr></thead>
          <tbody id="orders-tbody">
            <tr><td colspan="6" style="color:var(--muted)">Loading…</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ══ SECTION: NEWSLETTER ══ -->
  <div class="page-section" id="sec-newsletter">
    <div class="sec-header reveal">
      <div><div class="sec-eyebrow">Communication</div><div class="sec-title">Newsletter<br>Subscribers</div></div>
    </div>
    <div class="panel reveal">
      <div class="table-wrap">
        <table class="data-table">
          <thead><tr><th>ID</th><th>Email</th><th>Confirmed</th><th>Status</th><th>Since</th><th>Actions</th></tr></thead>
          <tbody id="newsletter-tbody">
            <tr><td colspan="6" style="color:var(--muted)">Loading…</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ══ SECTION: PROMOTE ══ -->
  <div class="page-section" id="sec-promote">
    <div class="sec-header reveal">
      <div><div class="sec-eyebrow">Tools</div><div class="sec-title">Promote Users<br>& Set Permissions</div></div>
    </div>
    <div class="grid-2">
      <div class="panel reveal">
        <div class="panel-title">Promote a User to Admin</div>
        <div class="field-group">
          <label class="field-label">Select User</label>
          <select class="field-select" id="promote-user-select">
            <option value="">Loading users…</option>
          </select>
        </div>
        <div class="field-group" style="margin-bottom:20px">
          <label class="field-label">Assign Permissions</label>
          <div class="perm-grid" id="perm-grid">
            <label class="perm-item"><input type="checkbox" class="perm-check" value="manage_products" checked/><span class="perm-label">Manage Products</span></label>
            <label class="perm-item"><input type="checkbox" class="perm-check" value="manage_users" checked/><span class="perm-label">Manage Users</span></label>
            <label class="perm-item"><input type="checkbox" class="perm-check" value="manage_orders"/><span class="perm-label">Manage Orders</span></label>
            <label class="perm-item"><input type="checkbox" class="perm-check" value="manage_newsletter"/><span class="perm-label">Newsletter</span></label>
            <label class="perm-item"><input type="checkbox" class="perm-check" value="view_database"/><span class="perm-label">View Database</span></label>
            <label class="perm-item"><input type="checkbox" class="perm-check" value="full_access"/><span class="perm-label">Full Access</span></label>
          </div>
        </div>
        <button class="btn btn-primary" onclick="promoteUser()" style="width:100%">Promote to Admin</button>
      </div>
      <div class="panel reveal reveal-1">
        <div class="panel-title">Current Admins</div>
        <table class="data-table">
          <thead><tr><th>Name</th><th>Permissions</th><th>Actions</th></tr></thead>
          <tbody id="admins-list-tbody">
            <tr><td colspan="3" style="color:var(--muted)">Loading…</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ══ SECTION: LOGS ══ -->
  <div class="page-section" id="sec-logs">
    <div class="sec-header reveal">
      <div><div class="sec-eyebrow">Tools</div><div class="sec-title">Activity Log</div></div>
    </div>
    <div class="panel reveal">
      <div id="full-log">
        <div class="log-item"><div class="log-dot gold"></div><div><div class="log-text">Admin <strong><?= $adminName ?></strong> signed in</div><div class="log-time">Just now</div></div></div>
        <div class="log-item"><div class="log-dot success"></div><div><div class="log-text">User emma@example.com registered</div><div class="log-time">2 min ago</div></div></div>
        <div class="log-item"><div class="log-dot info"></div><div><div class="log-text">Product "Trail Shoes Pro 2026" stock updated → 50</div><div class="log-time">1 hr ago</div></div></div>
        <div class="log-item"><div class="log-dot danger"></div><div><div class="log-text">Order #007 cancelled</div><div class="log-time">3 hr ago</div></div></div>
        <div class="log-item"><div class="log-dot gold"></div><div><div class="log-text">Database schema imported</div><div class="log-time">Yesterday</div></div></div>
      </div>
    </div>
  </div>

</div><!-- /main -->

<!-- ══ MODALS ══ -->

<!-- Add User -->
<div class="modal-overlay" id="modal-add-user">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">Add New User</div>
      <button class="modal-close" onclick="closeModal('modal-add-user')"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
    </div>
    <div class="modal-body">
      <div class="field-row">
        <div class="field-group"><label class="field-label">First Name</label><input class="field-input" id="nu-first" placeholder="Emma"/></div>
        <div class="field-group"><label class="field-label">Last Name</label><input class="field-input" id="nu-last" placeholder="Harlow"/></div>
      </div>
      <div class="field-group"><label class="field-label">Email</label><input class="field-input" id="nu-email" type="email" placeholder="emma@example.com"/></div>
      <div class="field-group"><label class="field-label">Password</label><input class="field-input" id="nu-pass" type="password" placeholder="Min 8 characters"/></div>
      <div class="field-group">
        <label class="field-label">Role</label>
        <select class="field-select" id="nu-role"><option value="user">User</option><option value="admin">Admin</option></select>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="closeModal('modal-add-user')">Cancel</button>
      <button class="btn btn-primary" onclick="apiAction('add_user')">Create User</button>
    </div>
  </div>
</div>

<!-- Add Product -->
<!-- Add Product — UPDATED MODAL -->
<div class="modal-overlay" id="modal-add-product">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">Add Product</div>
      <button class="modal-close" onclick="closeModal('modal-add-product')">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
        </svg>
      </button>
    </div>
    <div class="modal-body">
      <div class="field-group">
        <label class="field-label">Product Name</label>
        <input class="field-input" id="np-name" placeholder="Trail Shoes Pro 2026"/>
      </div>
      <div class="field-group">
        <label class="field-label">Description</label>
        <textarea class="field-input" id="np-desc" rows="3"
          style="resize:vertical;font-family:inherit"
          placeholder="Detailed product description…"></textarea>
      </div>
      <div class="field-row">
        <div class="field-group">
          <label class="field-label">Price ($)</label>
          <input class="field-input" id="np-price" type="number" step="0.01" placeholder="149.99"/>
        </div>
        <div class="field-group">
          <label class="field-label">Stock</label>
          <input class="field-input" id="np-stock" type="number" placeholder="50"/>
        </div>
      </div>
      <div class="field-group">
        <label class="field-label">Category</label>
        <select class="field-select" id="np-cat">
          <option value="footwear">Footwear</option>
          <option value="apparel">Apparel</option>
          <option value="navigation">Navigation</option>
          <option value="safety">Safety</option>
          <option value="camping">Camping</option>
          <option value="climbing">Climbing</option>
          <option value="other">Other</option>
        </select>
      </div>
      <div class="field-group">
        <label class="field-label">Image URL <span style="color:var(--muted);font-weight:400">(optional)</span></label>
        <input class="field-input" id="np-image" type="url" placeholder="https://example.com/image.jpg"/>
      </div>
      <div class="field-group" style="display:flex;align-items:center;gap:12px;margin-top:4px">
        <input type="checkbox" id="np-featured" style="width:16px;height:16px;accent-color:var(--gold)"/>
        <label for="np-featured" class="field-label" style="margin:0;cursor:pointer">Mark as Featured (shown in hero)</label>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="closeModal('modal-add-product')">Cancel</button>
      <button class="btn btn-primary" onclick="apiAction('add_product')">Add Product</button>
    </div>
  </div>
</div>
 
<!-- Edit Product — NEW MODAL (add this after modal-add-product) -->
<div class="modal-overlay" id="modal-edit-product">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">Edit Product</div>
      <button class="modal-close" onclick="closeModal('modal-edit-product')">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
        </svg>
      </button>
    </div>
    <div class="modal-body">
      <input type="hidden" id="ep-id"/>
      <div class="field-group">
        <label class="field-label">Product Name</label>
        <input class="field-input" id="ep-name"/>
      </div>
      <div class="field-group">
        <label class="field-label">Description</label>
        <textarea class="field-input" id="ep-desc" rows="3" style="resize:vertical;font-family:inherit"></textarea>
      </div>
      <div class="field-row">
        <div class="field-group">
          <label class="field-label">Price ($)</label>
          <input class="field-input" id="ep-price" type="number" step="0.01"/>
        </div>
        <div class="field-group">
          <label class="field-label">Stock</label>
          <input class="field-input" id="ep-stock" type="number"/>
        </div>
      </div>
      <div class="field-group">
        <label class="field-label">Category</label>
        <select class="field-select" id="ep-cat">
          <option value="footwear">Footwear</option>
          <option value="apparel">Apparel</option>
          <option value="navigation">Navigation</option>
          <option value="safety">Safety</option>
          <option value="camping">Camping</option>
          <option value="climbing">Climbing</option>
          <option value="other">Other</option>
        </select>
      </div>
      <div class="field-group">
        <label class="field-label">Image URL</label>
        <input class="field-input" id="ep-image" type="url" placeholder="https://…"/>
      </div>
      <div class="field-row">
        <div class="field-group">
          <label class="field-label">Status</label>
          <select class="field-select" id="ep-active">
            <option value="1">Active</option>
            <option value="0">Hidden</option>
          </select>
        </div>
        <div class="field-group" style="display:flex;align-items:flex-end;padding-bottom:2px">
          <label style="display:flex;align-items:center;gap:10px;cursor:pointer">
            <input type="checkbox" id="ep-featured" style="width:16px;height:16px;accent-color:var(--gold)"/>
            <span class="field-label" style="margin:0">Featured</span>
          </label>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="closeModal('modal-edit-product')">Cancel</button>
      <button class="btn btn-primary" onclick="apiAction('edit_product')">Save Changes</button>
    </div>
  </div>
</div>

<!-- Edit User -->
<div class="modal-overlay" id="modal-edit-user">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">Edit User</div>
      <button class="modal-close" onclick="closeModal('modal-edit-user')"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
    </div>
    <div class="modal-body">
      <input type="hidden" id="eu-id"/>
      <div class="field-row">
        <div class="field-group"><label class="field-label">First Name</label><input class="field-input" id="eu-first"/></div>
        <div class="field-group"><label class="field-label">Last Name</label><input class="field-input" id="eu-last"/></div>
      </div>
      <div class="field-group"><label class="field-label">Email</label><input class="field-input" id="eu-email" type="email"/></div>
      <div class="field-group">
        <label class="field-label">Role</label>
        <select class="field-select" id="eu-role"><option value="user">User</option><option value="admin">Admin</option></select>
      </div>
      <div class="field-group">
        <label class="field-label">Status</label>
        <select class="field-select" id="eu-active"><option value="1">Active</option><option value="0">Blocked</option></select>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="closeModal('modal-edit-user')">Cancel</button>
      <button class="btn btn-primary" onclick="apiAction('edit_user')">Save Changes</button>
    </div>
  </div>
</div>

<!-- Confirm Delete -->
<div class="modal-overlay" id="modal-confirm">
  <div class="modal" style="max-width:380px">
    <div class="modal-header">
      <div class="modal-title">Confirm Delete</div>
      <button class="modal-close" onclick="closeModal('modal-confirm')"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
    </div>
    <div class="modal-body">
      <p style="font-size:13px;color:var(--body);line-height:1.7" id="confirm-msg">Are you sure? This action cannot be undone.</p>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="closeModal('modal-confirm')">Cancel</button>
      <button class="btn btn-danger" id="confirm-action-btn">Delete</button>
    </div>
  </div>
</div>

<!-- Toast container -->
<div class="toast-wrap" id="toast-wrap"></div>

<script>
// ══ NAVIGATION ══
function showSection(id, el) {
  document.querySelectorAll('.page-section').forEach(s => s.classList.remove('active'));
  document.querySelectorAll('.sidebar-link').forEach(l => l.classList.remove('active'));
  document.getElementById('sec-' + id).classList.add('active');
  if (el) el.classList.add('active');
  document.getElementById('topbar-label').textContent = el ? el.textContent.trim() : id;
  // Re-trigger reveals
  document.querySelectorAll('#sec-' + id + ' .reveal').forEach(r => {
    r.classList.remove('visible');
    setTimeout(() => r.classList.add('visible'), 50);
  });
  // Load data for section
  loadSection(id);
}

// ══ CLOCK ══
function updateClock() {
  const now = new Date();
  document.getElementById('clock').textContent =
    now.toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
}
setInterval(updateClock, 1000); updateClock();

// ══ MODALS ══
function openModal(id) { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }
document.querySelectorAll('.modal-overlay').forEach(o => {
  o.addEventListener('click', e => { if (e.target === o) o.classList.remove('open'); });
});

// ══ TOAST ══
function toast(msg, type = 'gold') {
  const t = document.createElement('div');
  t.className = 'toast ' + (type === 'success' ? 'success' : type === 'danger' ? 'danger' : '');
  t.textContent = msg;
  document.getElementById('toast-wrap').appendChild(t);
  setTimeout(() => t.remove(), 3500);
}

// ══ TABLE FILTER ══
function filterTable(input, tbodyId) {
  const q = input.value.toLowerCase();
  document.querySelectorAll('#' + tbodyId + ' tr').forEach(row => {
    row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
  });
}

// ══ DB TAB SWITCH ══
function switchDbTab(name, el) {
  document.querySelectorAll('.db-tab').forEach(t => t.classList.remove('active'));
  document.querySelectorAll('.db-panel').forEach(p => p.classList.remove('active'));
  el.classList.add('active');
  document.getElementById('db-' + name).classList.add('active');
  loadDbTable(name);
}

// ══ TAG HELPERS ══
const roleTag    = r => r === 'admin' ? '<span class="tag tag-admin">Admin</span>' : '<span class="tag tag-user">User</span>';
const statusTag  = s => s == 1 ? '<span class="tag tag-active">Active</span>' : '<span class="tag tag-blocked">Blocked</span>';
const orderTag   = s => {
  const map = { pending:'tag-pending', paid:'tag-active', shipped:'tag-info', cancelled:'tag-blocked', delivered:'tag-active' };
  return `<span class="tag ${map[s]||'tag-user'}">${s}</span>`;
};
const confirmedTag = c => c == 1 ? '<span class="tag tag-active">Yes</span>' : '<span class="tag tag-pending">No</span>';

// ══ API CALL ══
function api(action, data = {}) {
  return fetch('api.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ action, ...data })
  }).then(r => r.json());
}

// ══ LOAD SECTIONS ══
let loaded = {};
function loadSection(sec) {
  if (sec === 'dashboard') loadDashboard();
  if (sec === 'database') {
    // грузим активный таб, а не всегда 'users'
    const activeTab = document.querySelector('.db-tab.active');
    const tabName = activeTab ? activeTab.getAttribute('onclick').match(/'(\w+)'/)?.[1] : 'users';
    loadDbTable(tabName || 'users');
  }
  if (sec === 'users')      loadUsersSection();
  if (sec === 'products')   loadProductsSection();
  if (sec === 'orders')     loadOrdersSection();
  if (sec === 'newsletter') loadNewsletterSection();
  if (sec === 'promote')    loadPromoteSection();
}

function loadDashboard() {
  api('get_stats').then(d => {
    if (!d.success) return;
    document.getElementById('stat-users').textContent    = d.users    ?? '—';
    document.getElementById('stat-products').textContent = d.products ?? '—';
    document.getElementById('stat-orders').textContent   = d.orders   ?? '—';
    document.getElementById('stat-subs').textContent     = d.subs     ?? '—';
  });
  api('get_users', { limit: 5 }).then(d => {
    if (!d.success) return;
    document.getElementById('dash-users-body').innerHTML = d.users.map(u =>
      `<tr><td class="td-name">${u.first_name} ${u.last_name}</td><td>${roleTag(u.role)}</td><td>${statusTag(u.is_active)}</td></tr>`
    ).join('') || '<tr><td colspan="3" style="color:var(--muted)">No users yet.</td></tr>';
  });
}

function loadDbTable(name) {
  const map = {
    users:      { action: 'get_users',      tbody: 'db-users-tbody',      render: renderUserRow },
    admins:     { action: 'get_admins',      tbody: 'db-admins-tbody',     render: renderAdminRow },
    products:   { action: 'get_products',    tbody: 'db-products-tbody',   render: renderProductRow },
    orders:     { action: 'get_orders',      tbody: 'db-orders-tbody',     render: renderOrderRow },
    newsletter: { action: 'get_newsletter',  tbody: 'db-newsletter-tbody', render: renderNewsRow },
  };
  const cfg = map[name];
  if (!cfg) return;
  api(cfg.action).then(d => {
    const key = name === 'newsletter' ? 'subs' : name;
    const rows = d[name] || d[key] || d.rows || [];
    const tbody = document.getElementById(cfg.tbody);
    if (!tbody) return;
    tbody.innerHTML = rows.length
      ? rows.map(cfg.render).join('')
      : `<tr><td colspan="8" style="color:var(--muted)">No records found.</td></tr>`;
  });
}

function loadUsersSection() {
  api('get_users').then(d => {
    document.getElementById('users-tbody').innerHTML = (d.users || []).map(u =>
      `<tr>
        <td>${u.id}</td>
        <td class="td-name">${u.first_name} ${u.last_name}</td>
        <td>${u.email}</td>
        <td>${roleTag(u.role)}</td>
        <td>${statusTag(u.is_active)}</td>
        <td style="color:var(--muted)">${u.last_login || '—'}</td>
        <td><div class="action-btns">
          <button class="btn-icon" onclick='editUser(${JSON.stringify(u)})' title="Edit">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
          </button>
          <button class="btn-icon danger" onclick="confirmDelete('user',${u.id},'${u.first_name} ${u.last_name}')" title="Delete">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>
          </button>
        </div></td>
      </tr>`
    ).join('') || '<tr><td colspan="7" style="color:var(--muted)">No users.</td></tr>';
  });
}

function loadProductsSection() {
  api('get_products').then(d => {
    document.getElementById('products-tbody').innerHTML = (d.products || []).map(p =>
      `<tr>
        <td>${p.id}</td><td class="td-name">${p.name}</td>
        <td><span class="tag tag-user">${p.category}</span></td>
        <td>$${p.price}</td><td>${p.stock}</td>
        <td>${p.is_featured == 1 ? '<span class="tag tag-active">Yes</span>' : '—'}</td>
        <td>${statusTag(p.is_active)}</td>
        <td><div class="action-btns">
          <button class="btn-icon danger" onclick="confirmDelete('product',${p.id},'${p.name}')" title="Delete">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
          </button>
        </div></td>
      </tr>`
    ).join('') || '<tr><td colspan="8" style="color:var(--muted)">No products.</td></tr>';
  });
}

function loadOrdersSection() {
  api('get_orders').then(d => {
    document.getElementById('orders-tbody').innerHTML = (d.orders || []).map(o =>
      `<tr>
        <td>#${o.id}</td><td>${o.user_email || o.user_id}</td>
        <td>${orderTag(o.status)}</td>
        <td>$${o.total_amount}</td>
        <td style="color:var(--muted)">${o.created_at}</td>
        <td><div class="action-btns">
          <button class="btn-icon" onclick="changeOrderStatus(${o.id})" title="Change Status">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
          </button>
        </div></td>
      </tr>`
    ).join('') || '<tr><td colspan="6" style="color:var(--muted)">No orders.</td></tr>';
  });
}

function loadNewsletterSection() {
  api('get_newsletter').then(d => {
    document.getElementById('newsletter-tbody').innerHTML = (d.subs || []).map(s =>
      `<tr>
        <td>${s.id}</td><td class="td-name">${s.email}</td>
        <td>${confirmedTag(s.confirmed)}</td>
        <td>${s.unsubscribed == 1 ? '<span class="tag tag-blocked">Unsub</span>' : '<span class="tag tag-active">Active</span>'}</td>
        <td style="color:var(--muted)">${s.subscribed_at}</td>
        <td><div class="action-btns">
          <button class="btn-icon danger" onclick="confirmDelete('sub',${s.id},'${s.email}')" title="Delete">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
          </button>
        </div></td>
      </tr>`
    ).join('') || '<tr><td colspan="6" style="color:var(--muted)">No subscribers.</td></tr>';
  });
}

function loadPromoteSection() {
  api('get_users').then(d => {
    const users = (d.users || []).filter(u => u.role !== 'admin');
    const sel = document.getElementById('promote-user-select');
    sel.innerHTML = users.length
      ? users.map(u => `<option value="${u.id}">${u.first_name} ${u.last_name} (${u.email})</option>`).join('')
      : '<option>No regular users found</option>';
  });
  api('get_admins').then(d => {
    document.getElementById('admins-list-tbody').innerHTML = (d.admins || []).map(a =>
      `<tr>
        <td class="td-name">${a.first_name} ${a.last_name}</td>
        <td style="font-size:10px;color:var(--muted)">${a.permissions ? JSON.parse(a.permissions).join(', ') : 'All'}</td>
        <td><button class="btn-icon danger" onclick="demoteAdmin(${a.user_id})" title="Remove admin">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button></td>
      </tr>`
    ).join('') || '<tr><td colspan="3" style="color:var(--muted)">No admins found.</td></tr>';
  });
}

// Row renderers for DB viewer
function renderUserRow(u) {
  return `<tr><td>${u.id}</td><td class="td-name">${u.first_name} ${u.last_name}</td><td>${u.email}</td><td>${roleTag(u.role)}</td><td>${statusTag(u.is_active)}</td><td style="color:var(--muted)">${u.last_login||'—'}</td><td style="color:var(--muted)">${u.created_at}</td>
  <td><div class="action-btns">
    <button class="btn-icon" onclick='editUser(${JSON.stringify(u)})' title="Edit"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg></button>
    <button class="btn-icon danger" onclick="confirmDelete('user',${u.id},'${u.first_name}')" title="Delete"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg></button>
  </div></td></tr>`;
}
function renderAdminRow(a) {
  return `<tr><td>${a.id}</td><td class="td-name">${a.first_name||''} ${a.last_name||''}</td><td>${a.email||''}</td><td style="font-size:10px;color:var(--muted)">${a.permissions?JSON.parse(a.permissions).join(', '):'All'}</td><td style="color:var(--muted)">${a.created_at}</td>
  <td><div class="action-btns"><button class="btn-icon danger" onclick="demoteAdmin(${a.user_id})" title="Remove"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button></div></td></tr>`;
}
function renderProductRow(p) {
  return `<tr>
    <td>${p.id}</td>
    <td class="td-name">${p.name}</td>
    <td><span class="tag tag-user">${p.category}</span></td>
    <td>$${p.price}</td>
    <td>${p.stock}</td>
    <td>${p.is_featured == 1 ? '<span class="tag tag-active">★ Yes</span>' : '—'}</td>
    <td>${statusTag(p.is_active)}</td>
    <td><div class="action-btns">
      <button class="btn-icon" onclick='editProduct(${JSON.stringify(p)})' title="Edit">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
          <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
        </svg>
      </button>
      <button class="btn-icon danger" onclick="confirmDelete('product',${p.id},'${p.name}')" title="Delete">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <polyline points="3 6 5 6 21 6"/>
          <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
        </svg>
      </button>
    </div></td>
  </tr>`;
}
function editProduct(p) {
  document.getElementById('ep-id').value       = p.id;
  document.getElementById('ep-name').value     = p.name;
  document.getElementById('ep-desc').value     = p.description || '';
  document.getElementById('ep-price').value    = p.price;
  document.getElementById('ep-stock').value    = p.stock;
  document.getElementById('ep-cat').value      = p.category;
  document.getElementById('ep-image').value    = p.image_url || '';
  document.getElementById('ep-active').value   = p.is_active;
  document.getElementById('ep-featured').checked = p.is_featured == 1;
  openModal('modal-edit-product');
}
function renderOrderRow(o) {
  return `<tr><td>#${o.id}</td><td>${o.user_email||o.user_id}</td><td>${orderTag(o.status)}</td><td>$${o.total_amount}</td><td style="color:var(--muted)">${o.created_at}</td><td>—</td></tr>`;
}
function renderNewsRow(s) {
  return `<tr><td>${s.id}</td><td class="td-name">${s.email}</td><td>${confirmedTag(s.confirmed)}</td><td>${s.unsubscribed==1?'<span class="tag tag-blocked">Unsub</span>':'<span class="tag tag-active">Active</span>'}</td><td style="color:var(--muted)">${s.subscribed_at}</td>
  <td><div class="action-btns"><button class="btn-icon danger" onclick="confirmDelete('sub',${s.id},'${s.email}')" title="Delete"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg></button></div></td></tr>`;
}

// ══ EDIT USER ══
function editUser(u) {
  document.getElementById('eu-id').value    = u.id;
  document.getElementById('eu-first').value = u.first_name;
  document.getElementById('eu-last').value  = u.last_name;
  document.getElementById('eu-email').value = u.email;
  document.getElementById('eu-role').value  = u.role;
  document.getElementById('eu-active').value = u.is_active;
  openModal('modal-edit-user');
}

// ══ CONFIRM DELETE ══
function confirmDelete(type, id, name) {
  document.getElementById('confirm-msg').textContent = `Delete ${type} "${name}"? This cannot be undone.`;
  document.getElementById('confirm-action-btn').onclick = () => {
    api('delete_' + type, { id }).then(d => {
      closeModal('modal-confirm');
      toast(d.message || 'Deleted.', d.success ? 'success' : 'danger');
      if (d.success) {
        loadDashboard();
        loadSection('users');
        loadSection('products');      // ← добавлено
        loadSection('newsletter');    // ← добавлено
        loadSection('database');
      }
    });
  };
  openModal('modal-confirm');
}

// ══ API ACTIONS ══
function apiAction(action) {
  let data = {};
  if (action === 'add_user') {
    data = { first_name: document.getElementById('nu-first').value, last_name: document.getElementById('nu-last').value, email: document.getElementById('nu-email').value, password: document.getElementById('nu-pass').value, role: document.getElementById('nu-role').value };
    closeModal('modal-add-user');
  }
   if (action === 'add_product') {
    data = {
      name:        document.getElementById('np-name').value,
      description: document.getElementById('np-desc').value,
      price:       document.getElementById('np-price').value,
      stock:       document.getElementById('np-stock').value,
      category:    document.getElementById('np-cat').value,
      image_url:   document.getElementById('np-image').value,
      is_featured: document.getElementById('np-featured').checked ? 1 : 0,
    };
    closeModal('modal-add-product');
  }
 
  if (action === 'edit_product') {
    data = {
      id:          document.getElementById('ep-id').value,
      name:        document.getElementById('ep-name').value,
      description: document.getElementById('ep-desc').value,
      price:       document.getElementById('ep-price').value,
      stock:       document.getElementById('ep-stock').value,
      category:    document.getElementById('ep-cat').value,
      image_url:   document.getElementById('ep-image').value,
      is_active:   document.getElementById('ep-active').value,
      is_featured: document.getElementById('ep-featured').checked ? 1 : 0,
    };
    closeModal('modal-edit-product');
  }
  if (action === 'edit_user') {
    data = { id: document.getElementById('eu-id').value, first_name: document.getElementById('eu-first').value, last_name: document.getElementById('eu-last').value, email: document.getElementById('eu-email').value, role: document.getElementById('eu-role').value, is_active: document.getElementById('eu-active').value };
    closeModal('modal-edit-user');
  }
  api(action, data).then(d => {
    toast(d.message || (d.success ? 'Done!' : 'Error'), d.success ? 'success' : 'danger');
    if (d.success) { loadDashboard(); loadSection('users'); loadSection('products'); }
  });
}

function promoteUser() {
  const userId = document.getElementById('promote-user-select').value;
  const perms   = [...document.querySelectorAll('#perm-grid .perm-check:checked')].map(c => c.value);
  api('promote_user', { user_id: userId, permissions: JSON.stringify(perms) }).then(d => {
    toast(d.message || 'Done!', d.success ? 'success' : 'danger');
    if (d.success) loadPromoteSection();
  });
}

function demoteAdmin(userId) {
  api('demote_admin', { user_id: userId }).then(d => {
    toast(d.message || 'Done!', d.success ? 'success' : 'danger');
    if (d.success) loadPromoteSection();
  });
}

function changeOrderStatus(orderId) {
  const s = prompt('New status (pending / paid / processing / shipped / delivered / cancelled):');
  if (!s) return;
  api('update_order_status', { id: orderId, status: s }).then(d => {
    toast(d.message || 'Updated', d.success ? 'success' : 'danger');
    if (d.success) loadOrdersSection();
  });
}

// ══ SCROLL REVEAL ══
const ro = new IntersectionObserver(entries => {
  entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); ro.unobserve(e.target); } });
}, { threshold: 0.08 });
document.querySelectorAll('.reveal').forEach(el => ro.observe(el));

// ══ INIT ══
loadDashboard();
</script>
</body>
</html>