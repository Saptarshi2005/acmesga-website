<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/components.php';

$conf = get_conference_data();
$meta = $conf['meta'] ?? [];
$page_title = 'Programme Overview | ' . $meta['acronym'];
$page_desc = 'ACMESGA 2027 conference dates (23–24 April 2027), hybrid schedule overview, and technical session announcement status.';
require_once __DIR__ . '/includes/header.php';
?>

<main id="main-content">
  <section class="page-hero">
    <div class="container">
      <div class="breadcrumb">
        <a href="<?php echo e(base_url('index.php')); ?>">Home</a> / <span>Programme</span>
      </div>
      <span class="section-tag">23–24 April 2027</span>
      <h1 class="section-title">Conference Programme &amp; Schedule</h1>
      <p class="section-subtitle" style="margin: 0 auto;">
        <?php echo e($meta['mode']); ?> &bull; <?php echo e($meta['venueShort']); ?>
      </p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="card" style="max-width: 820px; margin: 0 auto 2.5rem auto; border-top: 4px solid var(--accent-primary); text-align: center; padding: 2.25rem;">
        <span class="section-tag">Schedule Status</span>
        <h2 style="margin: 0 0 0.75rem 0; color: var(--accent-primary);"><?php echo e($conf['programme']['statusMessage']); ?></h2>
        <p style="color: var(--text-secondary); font-size: 0.95rem; margin: 0 0 1.5rem 0;">
          <?php echo e($conf['programme']['note']); ?>
        </p>
        <div style="display: flex; justify-content: center; gap: 0.85rem; flex-wrap: wrap;">
          <a href="<?php echo e(base_url('dates.php')); ?>" class="btn btn-primary btn-sm">View Important Dates →</a>
          <a href="<?php echo e(base_url('speakers.php')); ?>" class="btn btn-outline btn-sm">Speakers Status →</a>
        </div>
      </div>

      <div class="grid-2">
        <div class="card">
          <span class="track-badge" style="margin-bottom: 0.65rem;">Day 1</span>
          <h3 style="margin: 0 0 0.45rem 0;">23 April 2027</h3>
          <p style="color: var(--text-secondary); font-size: 0.9rem; margin: 0;">
            Conference commencement at JIS College of Engineering, Kalyani (hybrid technical &amp; plenary sessions — exact room and session timings awaiting release).
          </p>
        </div>
        <div class="card">
          <span class="track-badge" style="margin-bottom: 0.65rem;">Day 2</span>
          <h3 style="margin: 0 0 0.45rem 0;">24 April 2027</h3>
          <p style="color: var(--text-secondary); font-size: 0.9rem; margin: 0;">
            Continuation of technical track presentations and concluding conference sessions in hybrid mode (detailed session timetable awaiting release).
          </p>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
