<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/components.php';

$conf = get_conference_data();
$meta = $conf['meta'] ?? [];
$page_title = 'Submission Record Lookup | ' . $meta['acronym'];
$page_desc = 'Check existing institutional tracking status records for ACMESGA 2027.';
require_once __DIR__ . '/includes/header.php';

$code = sanitize_plain($_GET['code'] ?? '', 40);
$record = null;
if ($code !== '') {
    $db = get_db_connection();
    $stmt = $db->prepare('SELECT submission_code, title, track_id, track_name, primary_author, affiliation, status, reviewer_comments, created_at FROM submissions WHERE submission_code = ?');
    $stmt->execute([$code]);
    $record = $stmt->fetch();
}
?>

<main id="main-content">
  <section class="page-hero">
    <div class="container">
      <div class="breadcrumb">
        <a href="<?php echo e(base_url('index.php')); ?>">Home</a> / <span>Record Lookup</span>
      </div>
      <span class="section-tag">Tracking Lookup</span>
      <h1 class="section-title">Submission Tracking Lookup</h1>
      <p class="section-subtitle" style="margin: 0 auto;">
        Manuscript submissions are managed directly in Microsoft CMT. Use this utility only if checking an existing institutional tracking ID.
      </p>
    </div>
  </section>

  <section class="section">
    <div class="container" style="max-width: 720px;">
      <div class="card" style="margin-bottom: 1.5rem;">
        <form method="GET" action="<?php echo e(base_url('submission-status.php')); ?>" style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
          <label for="status-code" class="sr-only">Tracking Code</label>
          <input id="status-code" type="text" name="code" value="<?php echo e($code); ?>" class="form-input" placeholder="Enter Tracking Code" style="flex: 1;" required>
          <button type="submit" class="btn btn-primary">Lookup</button>
        </form>
      </div>

      <?php if ($code !== ''): ?>
        <?php if ($record): ?>
          <div class="card">
            <span class="track-badge" style="margin-bottom: 0.65rem;"><?php echo e($record['status']); ?></span>
            <h2 style="margin: 0 0 0.45rem 0; font-size: 1.25rem;"><?php echo e($record['title']); ?></h2>
            <p style="color: var(--text-secondary); font-size: 0.9rem; margin: 0 0 0.5rem 0;">
              <strong>Code:</strong> <code><?php echo e($record['submission_code']); ?></code> &bull;
              <strong>Track:</strong> <?php echo e($record['track_id']); ?> — <?php echo e($record['track_name']); ?>
            </p>
            <?php if (!empty($record['reviewer_comments'])): ?>
              <div class="notice-banner" style="margin-top: 0.75rem;">
                <strong>Reviewer Notes:</strong> <?php echo e($record['reviewer_comments']); ?>
              </div>
            <?php endif; ?>
          </div>
        <?php else: ?>
          <div class="flash-banner flash-warning">
            No local record matched <code><?php echo e($code); ?></code>. Please verify your submission directly on <a href="<?php echo e($meta['cmtSubmissionUrl']); ?>" target="_blank" rel="noopener noreferrer">Microsoft CMT ↗</a>.
          </div>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
