<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/components.php';

$conf = get_conference_data();
$meta = $conf['meta'] ?? [];
$page_title = 'Call for Papers & Tracks | ' . $meta['acronym'];
$page_desc = 'Explore all five official ACMESGA 2027 technical tracks, search topics, and submit original manuscripts via Microsoft CMT.';
require_once __DIR__ . '/includes/header.php';
?>

<main id="main-content">
  <section class="page-hero">
    <div class="container">
      <div class="breadcrumb">
        <a href="<?php echo e(base_url('index.php')); ?>">Home</a> / <span>Call for Papers</span>
      </div>
      <span class="section-tag">Technical Scope</span>
      <h1 class="section-title">Call for Papers &amp; Conference Tracks</h1>
      <p class="section-subtitle" style="margin: 0 auto;">
        Submit original, unpublished research manuscripts across five approved technical domains by <strong>31 January 2027</strong>.
      </p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <?php render_tracks_interactive($conf, true); ?>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container">
      <div class="card" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1.5rem;">
        <div style="flex: 1 1 360px;">
          <span class="section-tag">Microsoft CMT</span>
          <h2 style="margin: 0 0 0.5rem 0; font-size: 1.4rem;">Ready to Submit Your Manuscript?</h2>
          <p style="margin: 0; color: var(--text-secondary); font-size: 0.92rem;">
            Submissions are accepted exclusively via Microsoft CMT under Track ID <code>ACMESGA2027</code>. Review the submission guidelines and formatting templates before uploading.
          </p>
        </div>
        <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
          <a href="<?php echo e($meta['cmtSubmissionUrl']); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary">Open Microsoft CMT ↗</a>
          <a href="<?php echo e(base_url('submit.php')); ?>" class="btn btn-outline">Submission Guidelines &amp; QR →</a>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
