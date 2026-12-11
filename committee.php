<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/components.php';

$conf = get_conference_data();
$meta = $conf['meta'] ?? [];
$comm = $conf['committee'] ?? [];
$page_title = 'Organizing Committee & Advisory Board | ' . $meta['acronym'];
$page_desc = 'Leadership, Conveners (Dr. Moumita Pal, Dr. Alok Kumar Shrivastav, Dr. Karabi Ganguly), and International & National Advisory Committees for ACMESGA 2027.';
require_once __DIR__ . '/includes/header.php';
?>

<main id="main-content">
  <section class="page-hero">
    <div class="container">
      <div class="breadcrumb">
        <a href="<?php echo e(base_url('index.php')); ?>">Home</a> / <span>Committees</span>
      </div>
      <span class="section-tag">Conference Governance</span>
      <h1 class="section-title">Organizing Committee &amp; Advisory Boards</h1>
      <p class="section-subtitle" style="margin: 0 auto;">
        Distinguished leadership from JIS Group, JIS College of Engineering, and international &amp; national academic and industry advisors.
      </p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="tracks-toolbar" style="margin-bottom: 2.5rem;">
        <div class="search-input-wrap">
          <svg class="search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          <label for="committee-search" class="sr-only">Search committee members by name or affiliation</label>
          <input id="committee-search" type="search" class="search-input" placeholder="Search committee members by name, role, or institution...">
        </div>
        <div class="filter-chips">
          <button type="button" class="filter-chip committee-filter-chip active" data-group="all">All Categories</button>
          <button type="button" class="filter-chip committee-filter-chip" data-group="leadership">Leadership &amp; Patrons</button>
          <button type="button" class="filter-chip committee-filter-chip" data-group="conveners">Conveners</button>
          <button type="button" class="filter-chip committee-filter-chip" data-group="intl">International Advisory</button>
          <button type="button" class="filter-chip committee-filter-chip" data-group="nat-acad">National Advisory (Academic)</button>
          <button type="button" class="filter-chip committee-filter-chip" data-group="nat-ind">National Advisory (Industry)</button>
        </div>
        <div id="committee-count" class="tracks-meta-row" aria-live="polite"></div>
      </div>

      <h2 style="font-size: 1.35rem; margin: 0 0 1rem 0; color: var(--accent-primary);">01. Chief Patron &amp; Conference Chairs</h2>
      <div class="grid-3" style="margin-bottom: 2.5rem;">
        <?php foreach ($comm['leadership'] as $m) render_committee_card($m, 'leadership', true); ?>
      </div>

      <h2 style="font-size: 1.35rem; margin: 0 0 1rem 0; color: var(--accent-primary);">02. Conference Conveners (ECE, EE &amp; BME)</h2>
      <div class="grid-3" style="margin-bottom: 2.5rem;">
        <?php foreach ($comm['conveners'] as $m) render_committee_card($m, 'conveners', true); ?>
      </div>

      <h2 style="font-size: 1.35rem; margin: 0 0 1rem 0; color: var(--accent-primary);">03. Patrons Council (JIS Group)</h2>
      <div class="grid-4" style="margin-bottom: 2.5rem;">
        <?php foreach ($comm['patrons'] as $m) render_committee_card($m, 'leadership', false); ?>
      </div>

      <h2 style="font-size: 1.35rem; margin: 0 0 1rem 0; color: var(--accent-primary);">04. International Advisory Committee</h2>
      <div class="grid-3" style="margin-bottom: 2.5rem;">
        <?php foreach ($comm['internationalAdvisory'] as $m) render_committee_card($m, 'intl', false); ?>
      </div>

      <h2 style="font-size: 1.35rem; margin: 0 0 1rem 0; color: var(--accent-primary);">05. National Advisory Committee (Academia)</h2>
      <div class="grid-3" style="margin-bottom: 2.5rem;">
        <?php foreach ($comm['nationalAdvisoryAcademic'] as $m) render_committee_card($m, 'nat-acad', false); ?>
      </div>

      <h2 style="font-size: 1.35rem; margin: 0 0 1rem 0; color: var(--accent-primary);">06. National Advisory Committee (Industry)</h2>
      <div class="grid-3">
        <?php foreach ($comm['nationalAdvisoryIndustry'] as $m) render_committee_card($m, 'nat-ind', false); ?>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
