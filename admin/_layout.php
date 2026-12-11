<?php
/**
 * ACMESGA 2027 - Admin Shared Layout & Auth Guard
 */
require_once __DIR__ . '/../includes/db.php';

function require_admin_auth() {
    if (!is_admin_logged_in()) {
        header('Location: ' . base_url('admin/login.php'));
        exit;
    }
}

function render_admin_header($title, $activeNav = 'dashboard') {
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title><?php echo e($title); ?> | ACMESGA 2027 Admin</title>
  <link rel="stylesheet" href="<?php echo e(asset_url('css/theme.css')); ?>">
  <style>
    .admin-nav { background: var(--bg-secondary); border-bottom: 1px solid var(--border-default); padding: 0.6rem 0; }
    .admin-nav-inner { display: flex; gap: 0.5rem; flex-wrap: wrap; align-items: center; }
    .admin-table { width: 100%; border-collapse: collapse; min-width: 720px; }
    .admin-table th, .admin-table td { padding: 0.85rem 1rem; border-bottom: 1px solid var(--border-subtle); text-align: left; font-size: 0.86rem; vertical-align: top; }
    .admin-table th { background: var(--bg-elevated); color: var(--accent-primary); font-size: 0.76rem; text-transform: uppercase; letter-spacing: 0.05em; }
  </style>
</head>
<body>
  <header class="site-header">
    <div class="container header-inner" style="min-height: 64px;">
      <a href="<?php echo e(base_url('admin/index.php')); ?>" class="brand-link">
        <span class="brand-badge" style="width: 38px; height: 38px;">
          <img src="<?php echo e(asset_url('logos/jisce-crest.png')); ?>" alt="JISCE">
        </span>
        <span class="brand-text-wrap">
          <span class="brand-title">ACMESGA <span>2027</span> Admin</span>
          <span class="brand-sub">Executive Secretariat Console</span>
        </span>
      </a>
      <div style="display: flex; align-items: center; gap: 0.85rem; flex-wrap: wrap;">
        <span style="font-size: 0.84rem; color: var(--text-secondary);">User: <strong style="color: var(--text-primary);"><?php echo e($_SESSION['admin_username'] ?? 'admin'); ?></strong></span>
        <a href="<?php echo e(base_url('index.php')); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm">View Site ↗</a>
        <a href="<?php echo e(base_url('admin/logout.php')); ?>" class="btn btn-outline-accent btn-sm">Logout</a>
      </div>
    </div>
  </header>

  <nav class="admin-nav" aria-label="Admin Navigation">
    <div class="container admin-nav-inner">
      <a href="<?php echo e(base_url('admin/index.php')); ?>" class="nav-link <?php echo $activeNav === 'dashboard' ? 'active' : ''; ?>">Overview</a>
      <a href="<?php echo e(base_url('admin/submissions.php')); ?>" class="nav-link <?php echo $activeNav === 'submissions' ? 'active' : ''; ?>">Submissions</a>
      <a href="<?php echo e(base_url('admin/registrations.php')); ?>" class="nav-link <?php echo $activeNav === 'registrations' ? 'active' : ''; ?>">Registrations</a>
      <a href="<?php echo e(base_url('admin/inquiries.php')); ?>" class="nav-link <?php echo $activeNav === 'inquiries' ? 'active' : ''; ?>">Inquiries</a>
      <a href="<?php echo e(base_url('admin/announcements.php')); ?>" class="nav-link <?php echo $activeNav === 'announcements' ? 'active' : ''; ?>">Announcements</a>
      <a href="<?php echo e(base_url('admin/export.php?type=submissions')); ?>" class="btn btn-outline btn-sm" style="margin-left: auto;">Export Submissions CSV</a>
      <a href="<?php echo e(base_url('admin/export.php?type=registrations')); ?>" class="btn btn-outline btn-sm">Export Registrations CSV</a>
    </div>
  </nav>
    <?php
}

function render_admin_footer() {
    ?>
  <footer class="site-footer" style="padding: 1.5rem 0; margin-top: 3rem;">
    <div class="container" style="text-align: center; font-size: 0.8rem; color: var(--text-muted);">
      ACMESGA 2027 Administrative Secretariat Console &bull; Restricted Access
    </div>
  </footer>
</body>
</html>
    <?php
}
