<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/components.php';

$conf = get_conference_data();
$meta = $conf['meta'] ?? [];
$page_title = 'Previous Editions Archive | ' . $meta['acronym'];
$page_desc = 'Historical conference archives of earlier ACMESGA editions (2024 and 2026) hosted by JIS College of Engineering, Kalyani.';
require_once __DIR__ . '/includes/header.php';
?>

<main id="main-content">
  <section class="page-hero">
    <div class="container">
      <div class="breadcrumb">
        <a href="<?php echo e(base_url('index.php')); ?>">Home</a> / <span>Archive</span>
      </div>
      <span class="section-tag">Historical Archive</span>
      <h1 class="section-title">Previous ACMESGA Editions</h1>
      <p class="section-subtitle" style="margin: 0 auto;">
        Historical records of prior conference editions organized by ECE, EE, and BME at JIS College of Engineering.
      </p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="grid-2">
        <?php foreach ($conf['archive'] as $ed): ?>
          <article class="card">
            <span class="track-badge" style="margin-bottom: 0.65rem;">Edition Year: <?php echo e($ed['year']); ?></span>
            <h2 style="margin: 0 0 0.45rem 0; font-size: 1.35rem;"><?php echo e($ed['editionTitle']); ?></h2>
            <p style="color: var(--accent-primary); font-size: 0.88rem; font-weight: 600; margin: 0 0 0.65rem 0;">
              <?php echo e($ed['dates']); ?> &bull; <?php echo e($ed['theme']); ?>
            </p>
            <p style="color: var(--text-secondary); font-size: 0.9rem; margin: 0;">
              <?php echo e($ed['highlights']); ?>
            </p>
          </article>
        <?php endforeach; ?>
      </div>

      <div class="card" style="margin-top: 2rem; text-align: center;">
        <h3 style="margin: 0 0 0.5rem 0;">Current Edition: ACMESGA 2027 (23–24 April 2027)</h3>
        <p style="color: var(--text-secondary); margin: 0 0 1.25rem 0;">Explore tracks, dates, and Microsoft CMT submission instructions for the 3<sup>rd</sup> edition.</p>
        <a href="<?php echo e(base_url('index.php')); ?>" class="btn btn-primary btn-sm">Return to ACMESGA 2027 Home →</a>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
