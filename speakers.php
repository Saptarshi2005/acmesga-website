<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/components.php';

$conf = get_conference_data();
$meta = $conf['meta'] ?? [];
$page_title = 'Keynote & Invited Speakers | ' . $meta['acronym'];
$page_desc = 'Keynote and invited speaker announcements for ACMESGA 2027 at JIS College of Engineering, Kalyani.';
require_once __DIR__ . '/includes/header.php';
?>

<main id="main-content">
  <section class="page-hero">
    <div class="container">
      <div class="breadcrumb">
        <a href="<?php echo e(base_url('index.php')); ?>">Home</a> / <span>Speakers</span>
      </div>
      <span class="section-tag">Plenary Sessions</span>
      <h1 class="section-title">Keynote &amp; Invited Speakers</h1>
      <p class="section-subtitle" style="margin: 0 auto;">
        Official plenary and invited speaker lineup for ACMESGA 2027.
      </p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="card" style="max-width: 780px; margin: 0 auto 3rem auto; text-align: center; border-top: 4px solid var(--accent-primary); padding: 2.5rem;">
        <span class="section-tag">Announcement Pending</span>
        <h2 style="margin: 0 0 0.75rem 0; font-size: 1.65rem; color: var(--accent-primary);">
          <?php echo e($conf['speakers']['statusMessage']); ?>
        </h2>
        <p style="color: var(--text-secondary); font-size: 0.96rem; margin: 0 0 1.5rem 0;">
          <?php echo e($conf['speakers']['note']); ?>
        </p>
        <div style="display: flex; justify-content: center; gap: 0.85rem; flex-wrap: wrap;">
          <a href="<?php echo e(base_url('call-for-papers.php')); ?>" class="btn btn-primary btn-sm">Explore Technical Tracks →</a>
          <a href="<?php echo e(base_url('committee.php')); ?>" class="btn btn-outline btn-sm">View Advisory Committee →</a>
        </div>
      </div>

      <div class="section-header">
        <span class="section-tag">Thematic Alignment</span>
        <h2 class="section-title" style="font-size: 1.65rem;">Plenary Themes Across Official Tracks</h2>
      </div>

      <div class="grid-3">
        <?php foreach ($conf['tracks'] as $t): ?>
          <div class="card">
            <span class="track-badge" style="margin-bottom: 0.65rem;">Track <?php echo e($t['number']); ?></span>
            <h3 style="margin: 0 0 0.45rem 0; font-size: 1.08rem;"><?php echo e($t['name']); ?></h3>
            <p style="margin: 0; font-size: 0.86rem; color: var(--text-secondary);"><?php echo e($t['shortDesc']); ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
