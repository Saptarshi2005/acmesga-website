<?php
require_once __DIR__ . '/../config/config.php';
$current_page = basename($_SERVER['PHP_SELF'] ?? 'index.php');
if (!isset($page_title)) {
    $page_title = CONF_NAME . ' | ' . CONF_INSTITUTION;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($page_title); ?></title>
  <meta name="description" content="ACMESGA 2K27: 3rd International Conference on Advances in Communication, Medical Electronics & Smart Grid Automation at JIS College of Engineering, Kalyani, West Bengal. April 23–24, 2027.">
  <meta name="keywords" content="ACMESGA 2K27, ACMEmega 2K27, JIS College of Engineering, International Conference, Smart Grid, Medical Electronics, 5G, Atlantis Press, Springer Nature">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800;900&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo asset_url('css/style.css'); ?>">
  <link rel="stylesheet" href="<?php echo asset_url('css/components.css'); ?>">
  <link rel="stylesheet" href="<?php echo asset_url('css/accessibility.css'); ?>">
  <link rel="icon" type="image/png" href="<?php echo asset_url('images/favicon.png'); ?>">
  <link rel="shortcut icon" href="<?php echo base_url('favicon.ico'); ?>">
  <script src="<?php echo asset_url('js/base-path.js'); ?>"></script>
</head>
<body>
  <a href="#main-content" class="skip-link">Skip to main content</a>

  <!-- Institutional Topbar -->
  <div class="inst-topbar" role="complementary" aria-label="Institution Credentials">
    <div class="container inst-topbar-inner">
      <div class="inst-badges">
        <span class="badge-pill">JIS Group Educational Initiatives</span>
        <span class="badge-pill">Autonomous Institution</span>
        <span class="badge-pill">NAAC 'A' Accredited</span>
        <span class="badge-pill">NIRF Innovation Ranked</span>
      </div>
      <div class="inst-links">
        <a href="https://www.jiscollege.ac.in/" target="_blank" rel="noopener noreferrer" class="inst-link">
          Official College Portal ↗
        </a>
        <a href="<?php echo base_url('admin/index.php'); ?>" class="inst-link" style="color: var(--accent-gold-400); font-weight: 700;">
          🔒 Admin Portal
        </a>
      </div>
    </div>
  </div>

  <!-- Primary Header (Two-Tier Academic Conference Layout) -->
  <header class="site-header" role="banner">
    <!-- Tier 1: Identity & Actions Bar -->
    <div class="header-main-bar">
      <div class="container header-main-container">
        <a href="<?php echo base_url('index.php'); ?>" class="brand-lockup" aria-label="ACMESGA 2K27 Homepage">
          <img src="<?php echo asset_url('images/logo-jisce.png'); ?>" alt="JIS College of Engineering" class="brand-crest">
          <div class="brand-divider" aria-hidden="true"></div>
          <div class="brand-info">
            <div class="brand-title">ACMESGA <span class="edition-gold">2K27</span></div>
            <div class="brand-subtitle">3rd International Conference • April 23–24, 2027</div>
          </div>
        </a>

        <!-- Header Actions -->
        <div class="header-actions">
          <div class="a11y-controls" role="group" aria-label="Accessibility display controls">
            <button id="toggle-contrast" class="a11y-btn" title="Toggle High Contrast Mode">Contrast</button>
            <button id="font-decrease" class="a11y-btn" title="Decrease Font Size">A-</button>
            <button id="font-reset" class="a11y-btn" title="Default Font Size">A</button>
            <button id="font-increase" class="a11y-btn" title="Increase Font Size">A+</button>
          </div>
          <a href="<?php echo base_url('submit.php'); ?>" class="btn btn-primary btn-sm cta-submit">
            <span>Submit Paper</span> →
          </a>
          <button id="mobile-nav-toggle" class="mobile-nav-toggle" aria-label="Open Navigation Menu" aria-expanded="false">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
          </button>
        </div>
      </div>
    </div>

    <!-- Tier 2: Dedicated Navigation Bar -->
    <nav class="header-nav-bar" role="navigation" aria-label="Main Navigation">
      <div class="container">
        <div class="nav-menu">
          <a href="<?php echo base_url('index.php'); ?>" class="nav-link <?php echo $current_page === 'index.php' ? 'active' : ''; ?>">Home</a>
          <a href="<?php echo base_url('about.php'); ?>" class="nav-link <?php echo $current_page === 'about.php' ? 'active' : ''; ?>">About</a>
          <a href="<?php echo base_url('call-for-papers.php'); ?>" class="nav-link <?php echo $current_page === 'call-for-papers.php' ? 'active' : ''; ?>">Call for Papers</a>
          <a href="<?php echo base_url('dates.php'); ?>" class="nav-link <?php echo $current_page === 'dates.php' ? 'active' : ''; ?>">Important Dates</a>
          <a href="<?php echo base_url('submit.php'); ?>" class="nav-link <?php echo ($current_page === 'submit.php' || $current_page === 'submission-status.php') ? 'active' : ''; ?>">Submissions</a>
          <a href="<?php echo base_url('register.php'); ?>" class="nav-link <?php echo $current_page === 'register.php' ? 'active' : ''; ?>">Registration</a>
          <a href="<?php echo base_url('programme.php'); ?>" class="nav-link <?php echo $current_page === 'programme.php' ? 'active' : ''; ?>">Programme</a>
          <a href="<?php echo base_url('committee.php'); ?>" class="nav-link <?php echo $current_page === 'committee.php' ? 'active' : ''; ?>">Committee</a>
          <a href="<?php echo base_url('venue-contact.php'); ?>" class="nav-link <?php echo $current_page === 'venue-contact.php' ? 'active' : ''; ?>">Venue &amp; Contact</a>
          <a href="<?php echo base_url('downloads.php'); ?>" class="nav-link <?php echo $current_page === 'downloads.php' ? 'active' : ''; ?>">Downloads</a>
          <a href="<?php echo base_url('archive.php'); ?>" class="nav-link <?php echo $current_page === 'archive.php' ? 'active' : ''; ?>">Archive</a>
        </div>
      </div>
    </nav>
  </header>

  <!-- Mobile Off-Canvas Drawer -->
  <div id="mobile-drawer-overlay" class="mobile-drawer-overlay"></div>
  <aside id="mobile-drawer" class="mobile-drawer" role="dialog" aria-modal="true" aria-label="Mobile Navigation">
    <div class="drawer-header">
      <div class="brand-acronym">ACMESGA <span>2K27</span></div>
      <button id="drawer-close" class="drawer-close" aria-label="Close Navigation Menu">✕</button>
    </div>
    <nav class="drawer-nav">
      <a href="<?php echo base_url('index.php'); ?>" class="nav-link <?php echo $current_page === 'index.php' ? 'active' : ''; ?>">Home</a>
      <a href="<?php echo base_url('about.php'); ?>" class="nav-link">About the Conference</a>
      <a href="<?php echo base_url('call-for-papers.php'); ?>" class="nav-link">Call for Papers</a>
      <a href="<?php echo base_url('dates.php'); ?>" class="nav-link">Important Dates</a>
      <a href="<?php echo base_url('submit.php'); ?>" class="nav-link">Paper Submission Portal</a>
      <a href="<?php echo base_url('submission-status.php'); ?>" class="nav-link">Check Submission Status</a>
      <a href="<?php echo base_url('register.php'); ?>" class="nav-link">Registration &amp; Tariff</a>
      <a href="<?php echo base_url('programme.php'); ?>" class="nav-link">Programme &amp; Keynotes</a>
      <a href="<?php echo base_url('committee.php'); ?>" class="nav-link">Committees</a>
      <a href="<?php echo base_url('venue-contact.php'); ?>" class="nav-link">Venue &amp; Contact</a>
      <a href="<?php echo base_url('downloads.php'); ?>" class="nav-link">Downloads Center</a>
      <a href="<?php echo base_url('archive.php'); ?>" class="nav-link">Previous Editions (2K24/2K26)</a>
      <a href="<?php echo base_url('admin/index.php'); ?>" class="nav-link" style="color: var(--accent-gold-700); font-weight: bold;">🔒 Admin Portal</a>
    </nav>
  </aside>

  <!-- Flash Messages Alert -->
  <?php $flash = get_flash(); if ($flash): ?>
    <div class="container" style="margin-top: 1rem;">
      <div class="callout-box callout-<?php echo htmlspecialchars($flash['type']); ?>">
        <?php echo htmlspecialchars($flash['message']); ?>
      </div>
    </div>
  <?php endif; ?>
