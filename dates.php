<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/components.php';

$conf = get_conference_data();
$meta = $conf['meta'] ?? [];
$page_title = 'Important Dates | ' . $meta['acronym'];
$page_desc = 'Confirmed important dates and milestones for ACMESGA 2027: 31 January 2027 submission, 15 February 2027 notification, 15 March 2027 camera-ready, 23–24 April 2027 conference.';
require_once __DIR__ . '/includes/header.php';
?>

<main id="main-content">
  <section class="page-hero">
    <div class="container">
      <div class="breadcrumb">
        <a href="<?php echo e(base_url('index.php')); ?>">Home</a> / <span>Important Dates</span>
      </div>
      <span class="section-tag">Confirmed Milestones</span>
      <h1 class="section-title">Important Dates</h1>
      <p class="section-subtitle" style="margin: 0 auto;">
        Official ACMESGA 2027 schedule synchronized with the latest approved conference poster.
      </p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <?php render_dates_grid($conf); ?>

      <div class="notice-banner" style="margin-top: 2rem;">
        <strong>Schedule Confirmation Notice:</strong> Only the four official dates published on the conference poster are listed above. Any future deadline adjustments or Early Bird registration cutoff dates will be posted here only upon official institutional confirmation.
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
