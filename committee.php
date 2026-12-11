<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/components.php';

$conf = get_conference_data();
$meta = $conf['meta'] ?? [];
$comm = $conf['committee'] ?? [];
$editorsStatus = $comm['proceedingsEditorsStatus'] ?? [];
$editors = $comm['proceedingsEditors'] ?? [];
$conveners = $comm['conveners'] ?? [];
$convenerPrimary = array_slice($conveners, 0, 1);
$coConveners = array_slice($conveners, 1);

$page_title = 'Organizing Committee & Advisory Board | ' . $meta['acronym'];
$page_desc = 'Official committee hierarchy for ACMESGA 2027: Chief Patron, Patrons, General Chair, Programme Chair, Advisory Boards, Proceedings Editors, and Conveners.';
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
        Official leadership structure of ACMESGA 2027 organized by JIS College of Engineering, Kalyani (Departments of ECE, EE, and BME).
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
          <button type="button" class="filter-chip committee-filter-chip active" data-group="all">All Sections (01–08)</button>
          <button type="button" class="filter-chip committee-filter-chip" data-group="chief-patron">01. Chief Patron</button>
          <button type="button" class="filter-chip committee-filter-chip" data-group="patrons">02. Patrons</button>
          <button type="button" class="filter-chip committee-filter-chip" data-group="general-chair">03. General Chair</button>
          <button type="button" class="filter-chip committee-filter-chip" data-group="programme-chair">04. Programme Chair</button>
          <button type="button" class="filter-chip committee-filter-chip" data-group="intl">05. International Advisory</button>
          <button type="button" class="filter-chip committee-filter-chip" data-group="national">06. National Advisory</button>
          <button type="button" class="filter-chip committee-filter-chip" data-group="editors">07. Proceedings Editors</button>
          <button type="button" class="filter-chip committee-filter-chip" data-group="conveners">08. Conveners</button>
        </div>
        <div id="committee-count" class="tracks-meta-row" aria-live="polite"></div>
      </div>

      <!-- 01. Chief Patron -->
      <section id="chief-patron" class="committee-section-block" data-section-group="chief-patron">
        <div class="committee-tier-header">
          <h2 class="committee-tier-title">01. Chief Patron</h2>
          <span class="committee-tier-sub">Institutional Patronage</span>
        </div>
        <div class="committee-solo-wrap">
          <?php foreach ($comm['chiefPatron'] as $m) render_committee_card($m, 'chief-patron', true); ?>
        </div>
      </section>

      <!-- 02. Patrons -->
      <section id="patrons" class="committee-section-block" data-section-group="patrons">
        <div class="committee-tier-header">
          <h2 class="committee-tier-title">02. Patrons</h2>
          <span class="committee-tier-sub">JIS Group Patronage Council</span>
        </div>
        <div class="grid-4">
          <?php foreach ($comm['patrons'] as $m) render_committee_card($m, 'patrons', false); ?>
        </div>
      </section>

      <!-- 03. Conference General Chair -->
      <section id="general-chair" class="committee-section-block" data-section-group="general-chair">
        <div class="committee-tier-header">
          <h2 class="committee-tier-title">03. Conference General Chair</h2>
          <span class="committee-tier-sub">Host Institution Chair</span>
        </div>
        <div class="committee-solo-wrap">
          <?php foreach ($comm['generalChair'] as $m) render_committee_card($m, 'general-chair', true); ?>
        </div>
      </section>

      <!-- 04. Conference Programme Chair -->
      <section id="programme-chair" class="committee-section-block" data-section-group="programme-chair">
        <div class="committee-tier-header">
          <h2 class="committee-tier-title">04. Conference Programme Chair</h2>
          <span class="committee-tier-sub">Technical Programme Chair</span>
        </div>
        <div class="committee-solo-wrap">
          <?php foreach ($comm['programmeChair'] as $m) render_committee_card($m, 'programme-chair', true); ?>
        </div>
      </section>

      <!-- 05. International Advisory Board -->
      <section id="international-advisory" class="committee-section-block" data-section-group="intl">
        <div class="committee-tier-header">
          <h2 class="committee-tier-title">05. International Advisory Board</h2>
          <span class="committee-tier-sub"><?php echo count($comm['internationalAdvisory']); ?> Distinguished International Advisors</span>
        </div>
        <div class="grid-3 committee-advisory-compact">
          <?php foreach ($comm['internationalAdvisory'] as $m) render_committee_card($m, 'intl', false); ?>
        </div>
      </section>

      <!-- 06. National Advisory Board -->
      <section id="national-advisory" class="committee-section-block" data-section-group="national">
        <div class="committee-tier-header">
          <h2 class="committee-tier-title">06. National Advisory Board</h2>
          <span class="committee-tier-sub">Academia &amp; Industry Leaders</span>
        </div>

        <h3 class="committee-subdivision-title">Academia (<?php echo count($comm['nationalAdvisoryAcademic']); ?>)</h3>
        <div class="grid-3 committee-advisory-compact" style="margin-bottom: 1.5rem;">
          <?php foreach ($comm['nationalAdvisoryAcademic'] as $m) render_committee_card($m, 'national', false); ?>
        </div>

        <h3 class="committee-subdivision-title">Industry &amp; Research Organizations (<?php echo count($comm['nationalAdvisoryIndustry']); ?>)</h3>
        <div class="grid-3 committee-advisory-compact">
          <?php foreach ($comm['nationalAdvisoryIndustry'] as $m) render_committee_card($m, 'national', false); ?>
        </div>
      </section>

      <!-- 07. Conference Proceedings Editors -->
      <section id="proceedings-editors" class="committee-section-block" data-section-group="editors">
        <div class="committee-tier-header">
          <h2 class="committee-tier-title">07. Conference Proceedings Editors</h2>
          <span class="committee-tier-sub">Atlantis Press — Advances in Engineering Research</span>
        </div>
        <?php if (!empty($editors)): ?>
          <div class="grid-2">
            <?php foreach ($editors as $m) render_committee_card($m, 'editors', true); ?>
          </div>
        <?php else: ?>
          <div class="card committee-member-card" data-group="editors" style="border-left: 4px solid var(--accent-primary);">
            <div>
              <div class="member-role">Editorial Board Status</div>
              <h4 class="member-name"><?php echo e($editorsStatus['statusMessage'] ?? 'Conference Proceedings Editors will be announced soon.'); ?></h4>
              <p class="member-meta" style="margin-top: 0.35rem;">
                <?php echo e($editorsStatus['note'] ?? 'Official Conference Proceedings Editors profiles and biographies are awaiting institutional confirmation.'); ?>
              </p>
            </div>
          </div>
        <?php endif; ?>
      </section>

      <!-- 08. Conveners -->
      <section id="conveners" class="committee-section-block" data-section-group="conveners">
        <div class="committee-tier-header">
          <h2 class="committee-tier-title">08. Conveners</h2>
          <span class="committee-tier-sub">Departments of ECE, EE &amp; BME • JIS College of Engineering</span>
        </div>
        <?php if (!empty($convenerPrimary)): ?>
          <div class="committee-conveners-lead">
            <?php foreach ($convenerPrimary as $m) render_committee_card($m, 'conveners', true); ?>
          </div>
        <?php endif; ?>
        <?php if (!empty($coConveners)): ?>
          <div class="grid-2">
            <?php foreach ($coConveners as $m) render_committee_card($m, 'conveners', true); ?>
          </div>
        <?php endif; ?>
      </section>
    </div>
  </section>

  <!-- Call for Reviewers Separation Band -->
  <section class="section section-alt">
    <div class="container">
      <div class="card" style="border-left: 4px solid var(--accent-primary); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1.5rem;">
        <div style="flex: 1 1 360px;">
          <span class="section-tag">Peer Review Contribution</span>
          <h2 style="margin: 0 0 0.45rem 0; font-size: 1.35rem;">Call for Reviewers</h2>
          <p style="margin: 0; color: var(--text-secondary); font-size: 0.92rem;">
            ACMESGA 2027 invites experts from academia, industry, and research organizations to express their interest in contributing to the conference's peer-review process.
            Reviewer enquiries: <a href="mailto:<?php echo e($meta['email']); ?>"><?php echo e($meta['email']); ?></a>.
          </p>
        </div>
        <a href="<?php echo e($meta['reviewerFormUrl']); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
          Apply as a Reviewer ↗
        </a>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
