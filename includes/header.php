<?php
require_once __DIR__ . '/../config/config.php';
$conf = get_conference_data();
$meta = $conf['meta'] ?? [];
$current_page = basename($_SERVER['PHP_SELF'] ?? 'index.php');

$page_title = $page_title ?? ($meta['acronym'] . ' | ' . $meta['officialName']);
$page_desc = $page_desc ?? ($meta['officialName'] . ' organized by Departments of ECE, EE and BME, JIS College of Engineering, Kalyani, India on ' . $meta['dates'] . '.');
$canonical_url = '';
if (CONF_CANONICAL_BASE !== '') {
    $canonical_url = rtrim(CONF_CANONICAL_BASE, '/') . '/' . ($current_page === 'index.php' ? '' : $current_page);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo e($page_title); ?></title>
  <meta name="description" content="<?php echo e($page_desc); ?>">
  <meta name="keywords" content="ACMESGA 2027, JIS College of Engineering, Communication, Medical Electronics, Smart Grid Automation, Atlantis Press, Advances in Engineering Research">

  <!-- Open Graph Metadata -->
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?php echo e($page_title); ?>">
  <meta property="og:description" content="<?php echo e($page_desc); ?>">
  <meta property="og:image" content="<?php echo e(asset_url('images/acmesga-official-poster.png')); ?>">
  <?php if ($canonical_url !== ''): ?>
  <link rel="canonical" href="<?php echo e($canonical_url); ?>">
  <?php endif; ?>

  <link rel="icon" type="image/png" href="<?php echo e(asset_url('logos/jisce-crest.png')); ?>">
  <link rel="shortcut icon" href="<?php echo e(base_url('favicon.ico')); ?>">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Manrope:wght@600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo e(asset_url('css/theme.css')); ?>">

  <?php if (!empty($include_event_schema)): ?>
  <script type="application/ld+json">
  <?php
  $schema = [
      '@context' => 'https://schema.org',
      '@type' => 'Event',
      'name' => $meta['officialName'],
      'alternateName' => $meta['acronym'],
      'startDate' => $meta['startDateIso'] ?? '2027-04-23T09:00:00+05:30',
      'endDate' => $meta['endDateIso'] ?? '2027-04-24T18:00:00+05:30',
      'eventAttendanceMode' => 'https://schema.org/MixedEventAttendanceMode',
      'eventStatus' => 'https://schema.org/EventScheduled',
      'location' => [
          '@type' => 'Place',
          'name' => 'JIS College of Engineering',
          'address' => [
              '@type' => 'PostalAddress',
              'streetAddress' => 'Block A, Phase III',
              'addressLocality' => 'Kalyani, Nadia',
              'addressRegion' => 'West Bengal',
              'postalCode' => '741235',
              'addressCountry' => 'IN',
          ],
      ],
      'organizer' => [
          '@type' => 'Organization',
          'name' => 'Departments of ECE, EE and BME, JIS College of Engineering',
          'email' => $meta['email'] ?? 'acmesga@jiscollege.ac.in',
      ],
  ];
  echo json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
  ?>
  </script>
  <?php endif; ?>
</head>
<body>
  <a href="#main-content" class="skip-link">Skip to main content</a>

  <!-- Top Institutional Bar -->
  <div class="top-bar" role="region" aria-label="Institutional affiliations">
    <div class="container top-bar-inner">
      <div class="top-bar-tags">
        <span class="top-dot-item"><span class="neon-dot" aria-hidden="true"></span> JIS Group</span>
        <span class="top-dot-item"><span class="neon-dot" aria-hidden="true"></span> JIS College of Engineering</span>
        <span class="top-dot-item"><span class="neon-dot" aria-hidden="true"></span> Depts. of ECE, EE &amp; BME</span>
        <span class="top-dot-item"><span class="neon-dot" aria-hidden="true"></span> Atlantis Press (Springer Nature)</span>
      </div>
      <div class="top-bar-mode">
        Hybrid Mode • Kalyani, WB, India &amp; Virtual
      </div>
    </div>
  </div>

  <!-- Sticky Navigation Header -->
  <header class="site-header">
    <div class="container header-inner">
      <a href="<?php echo e(base_url('index.php')); ?>" class="brand-link" aria-label="ACMESGA 2027 Home">
        <span class="brand-badge">
          <img src="<?php echo e(asset_url('logos/acmesga-2027.png')); ?>" alt="ACMESGA 2027 Emblem">
        </span>
        <span class="brand-text-wrap">
          <span class="brand-title">ACMESGA <span>2027</span></span>
          <span class="brand-sub">3rd Int'l Conf. • JISCE Kalyani</span>
        </span>
      </a>

      <nav class="desktop-nav" aria-label="Primary Navigation">
        <div class="nav-item">
          <a href="<?php echo e(base_url('index.php')); ?>" class="nav-link <?php echo $current_page === 'index.php' ? 'active' : ''; ?>">Home</a>
        </div>

        <div class="nav-item has-dropdown">
          <button type="button" class="nav-dropdown-trigger" aria-expanded="false">
            About <span aria-hidden="true">▾</span>
          </button>
          <div class="nav-dropdown-menu" role="menu">
            <a href="<?php echo e(base_url('about.php')); ?>" class="dropdown-link" role="menuitem">About ACMESGA &amp; JISCE</a>
            <a href="<?php echo e(base_url('speakers.php')); ?>" class="dropdown-link" role="menuitem">Keynote &amp; Invited Speakers</a>
            <a href="<?php echo e(base_url('committee.php')); ?>" class="dropdown-link" role="menuitem">Organizing Committee</a>
            <a href="<?php echo e(base_url('programme.php')); ?>" class="dropdown-link" role="menuitem">Programme Overview</a>
            <a href="<?php echo e(base_url('archive.php')); ?>" class="dropdown-link" role="menuitem">Previous Editions (Archive)</a>
          </div>
        </div>

        <div class="nav-item has-dropdown">
          <button type="button" class="nav-dropdown-trigger" aria-expanded="false">
            Tracks &amp; CFP <span aria-hidden="true">▾</span>
          </button>
          <div class="nav-dropdown-menu" role="menu">
            <a href="<?php echo e(base_url('call-for-papers.php')); ?>" class="dropdown-link" role="menuitem">Technical Tracks (1–5)</a>
            <a href="<?php echo e(base_url('dates.php')); ?>" class="dropdown-link" role="menuitem">Important Dates</a>
            <a href="<?php echo e(base_url('index.php#publication')); ?>" class="dropdown-link" role="menuitem">Publication (Atlantis Press)</a>
            <a href="<?php echo e(base_url('index.php#reviewers')); ?>" class="dropdown-link" role="menuitem">Call for Reviewers</a>
            <a href="<?php echo e(base_url('downloads.php')); ?>" class="dropdown-link" role="menuitem">Poster &amp; Downloads</a>
          </div>
        </div>

        <div class="nav-item">
          <a href="<?php echo e(base_url('submit.php')); ?>" class="nav-link <?php echo $current_page === 'submit.php' ? 'active' : ''; ?>">Submissions</a>
        </div>

        <div class="nav-item has-dropdown">
          <button type="button" class="nav-dropdown-trigger" aria-expanded="false">
            Registration <span aria-hidden="true">▾</span>
          </button>
          <div class="nav-dropdown-menu" role="menu">
            <a href="<?php echo e(base_url('register.php')); ?>" class="dropdown-link" role="menuitem">Fees &amp; Calculator</a>
            <a href="<?php echo e(base_url('participants.php')); ?>" class="dropdown-link" role="menuitem">Participants Guide</a>
          </div>
        </div>

        <div class="nav-item has-dropdown">
          <button type="button" class="nav-dropdown-trigger" aria-expanded="false">
            Venue &amp; Help <span aria-hidden="true">▾</span>
          </button>
          <div class="nav-dropdown-menu" role="menu">
            <a href="<?php echo e(base_url('venue-contact.php')); ?>" class="dropdown-link" role="menuitem">Venue &amp; Travel</a>
            <a href="<?php echo e(base_url('index.php#faq')); ?>" class="dropdown-link" role="menuitem">FAQ</a>
            <a href="<?php echo e(base_url('venue-contact.php#contact')); ?>" class="dropdown-link" role="menuitem">Contact Secretariat</a>
          </div>
        </div>
      </nav>

      <div class="header-cta-wrap">
        <a href="<?php echo e(base_url('submit.php')); ?>" class="btn btn-primary btn-sm btn-header-submit">
          Submit Paper <span aria-hidden="true">→</span>
        </a>
        <button id="menu-toggle" type="button" class="menu-toggle" aria-label="Toggle Navigation Menu" aria-expanded="false" aria-controls="mobile-drawer">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
      </div>
    </div>
  </header>

  <!-- Mobile Navigation Drawer -->
  <nav id="mobile-drawer" class="mobile-drawer" aria-label="Mobile Navigation">
    <div class="mobile-nav-group">
      <div class="mobile-nav-label">Conference</div>
      <a href="<?php echo e(base_url('index.php')); ?>" class="mobile-nav-link">Home</a>
      <a href="<?php echo e(base_url('about.php')); ?>" class="mobile-nav-link">About Conference &amp; JISCE</a>
      <a href="<?php echo e(base_url('call-for-papers.php')); ?>" class="mobile-nav-link">Technical Tracks (1–5)</a>
      <a href="<?php echo e(base_url('dates.php')); ?>" class="mobile-nav-link">Important Dates</a>
      <a href="<?php echo e(base_url('speakers.php')); ?>" class="mobile-nav-link">Keynote &amp; Invited Speakers</a>
      <a href="<?php echo e(base_url('committee.php')); ?>" class="mobile-nav-link">Organizing Committee</a>
      <a href="<?php echo e(base_url('programme.php')); ?>" class="mobile-nav-link">Programme Overview</a>
    </div>
    <div class="mobile-nav-group">
      <div class="mobile-nav-label">Authors &amp; Participants</div>
      <a href="<?php echo e(base_url('submit.php')); ?>" class="mobile-nav-link">Paper Submission (Microsoft CMT)</a>
      <a href="<?php echo e(base_url('register.php')); ?>" class="mobile-nav-link">Registration &amp; Fee Calculator</a>
      <a href="<?php echo e(base_url('participants.php')); ?>" class="mobile-nav-link">Participants Guide</a>
      <a href="<?php echo e(base_url('index.php#publication')); ?>" class="mobile-nav-link">Publication (Atlantis Press)</a>
      <a href="<?php echo e(base_url('downloads.php')); ?>" class="mobile-nav-link">Official Poster &amp; Downloads</a>
    </div>
    <div class="mobile-nav-group">
      <div class="mobile-nav-label">Venue, Help &amp; History</div>
      <a href="<?php echo e(base_url('venue-contact.php')); ?>" class="mobile-nav-link">Venue &amp; Travel</a>
      <a href="<?php echo e(base_url('index.php#faq')); ?>" class="mobile-nav-link">Frequently Asked Questions</a>
      <a href="<?php echo e(base_url('venue-contact.php#contact')); ?>" class="mobile-nav-link">Contact Secretariat</a>
      <a href="<?php echo e(base_url('archive.php')); ?>" class="mobile-nav-link">Previous Editions (Archive)</a>
    </div>
    <div style="margin-top: 1rem;">
      <a href="<?php echo e(base_url('submit.php')); ?>" class="btn btn-primary" style="width: 100%;">Submit Paper via CMT →</a>
    </div>
  </nav>
