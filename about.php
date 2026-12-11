<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/components.php';

$conf = get_conference_data();
$meta = $conf['meta'] ?? [];
$page_title = 'About ACMESGA 2027 | ' . $meta['acronym'];
$page_desc = 'About the 3rd International Conference on Advances in Communication, Medical Electronics and Smart Grid Automation and host institution JIS College of Engineering, Kalyani.';
require_once __DIR__ . '/includes/header.php';
?>

<main id="main-content">
  <section class="page-hero">
    <div class="container">
      <div class="breadcrumb">
        <a href="<?php echo e(base_url('index.php')); ?>">Home</a> / <span>About</span>
      </div>
      <span class="section-tag">About the Conference</span>
      <h1 class="section-title">ACMESGA 2027 &amp; Host Institution</h1>
      <p class="section-subtitle" style="margin: 0 auto;">
        3<sup>rd</sup> International Conference on Advances in Communication, Medical Electronics and Smart Grid Automation • <?php echo e($meta['dates']); ?>
      </p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="about-feature-card" style="margin-bottom: 2.5rem;">
        <h2 style="margin: 0 0 0.75rem 0; font-size: 1.55rem;">Conference Overview &amp; Objectives</h2>
        <p class="about-lead">
          <strong>ACMESGA 2027</strong> convenes researchers, academicians, industry practitioners, and postgraduate scholars to exchange original breakthroughs across communication networks, renewable smart grids, biomedical electronics, artificial intelligence, and emerging engineering technologies.
        </p>
        <div class="grid-3">
          <div class="about-subcard">
            <h3 style="margin: 0 0 0.45rem 0; color: var(--accent-primary); font-size: 1rem;">Interdisciplinary Research</h3>
            <p style="margin: 0; font-size: 0.88rem; color: var(--text-secondary);">Bridging ECE, EE, BME, and computational sciences across five focused technical tracks.</p>
          </div>
          <div class="about-subcard">
            <h3 style="margin: 0 0 0.45rem 0; color: var(--accent-primary); font-size: 1rem;">Hybrid Global Access</h3>
            <p style="margin: 0; font-size: 0.88rem; color: var(--text-secondary);">Combining physical technical sessions at Kalyani campus with virtual online presentations.</p>
          </div>
          <div class="about-subcard">
            <h3 style="margin: 0 0 0.45rem 0; color: var(--accent-primary); font-size: 1rem;">Scholarly Dissemination</h3>
            <p style="margin: 0; font-size: 0.88rem; color: var(--text-secondary);">Accepted and presented papers will be submitted for consideration by Atlantis Press, part of Springer Nature (Advances in Engineering Research).</p>
          </div>
        </div>
      </div>

      <div class="grid-2" style="align-items: center;">
        <div>
          <img src="<?php echo e(asset_url('images/campus-official.jpg')); ?>" alt="JIS College of Engineering Campus in Kalyani, West Bengal" style="width: 100%; border-radius: var(--radius-card); border: 1px solid var(--border-default);" loading="lazy">
        </div>
        <div class="card">
          <span class="section-tag">Host Institution</span>
          <h2 style="margin: 0 0 0.75rem 0; font-size: 1.5rem;">JIS College of Engineering (Autonomous)</h2>
          <p style="color: var(--text-secondary); font-size: 0.94rem; margin: 0 0 1rem 0;">
            Located in Block A, Phase III, Kalyani, Nadia, West Bengal, JIS College of Engineering operates under JIS Group Educational Initiatives with NAAC 'A', NBA, IQAC, and NIRF accreditations.
          </p>
          <h3 style="margin: 0 0 0.5rem 0; font-size: 1.02rem; color: var(--accent-primary);">Organizing Departments</h3>
          <ul style="margin: 0 0 1.25rem 0; padding-left: 1.2rem; color: var(--text-primary); font-size: 0.92rem;">
            <?php foreach ($meta['organizers'] as $org): ?>
              <li style="margin-bottom: 0.35rem;"><?php echo e($org); ?></li>
            <?php endforeach; ?>
          </ul>
          <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
            <a href="<?php echo e($meta['jiscePortalUrl']); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm">jiscollege.ac.in ↗</a>
            <a href="<?php echo e($meta['jisGroupUrl']); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm">jisgroup.org ↗</a>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
