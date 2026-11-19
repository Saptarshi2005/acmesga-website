<?php
$page_title = "Track Submission Status | ACMESGA 2K27 | JIS College of Engineering";
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/header.php';

$code = sanitize($_GET['code'] ?? '');
$email = sanitize($_GET['email'] ?? '');
$submission = null;
$searched = false;

if (!empty($code) || !empty($email)) {
    $searched = true;
    $db = get_db_connection();
    try {
        if (!empty($code)) {
            $stmt = $db->prepare("SELECT * FROM submissions WHERE submission_code = :code LIMIT 1");
            $stmt->execute([':code' => $code]);
        } else {
            $stmt = $db->prepare("SELECT * FROM submissions WHERE email = :email ORDER BY id DESC LIMIT 1");
            $stmt->execute([':email' => $email]);
        }
        $submission = $stmt->fetch();
    } catch (Exception $e) {
        // error handling
    }
}
?>

<div class="page-header">
  <div class="container">
    <div class="breadcrumb">
      <a href="<?php echo base_url('index.php'); ?>">Home</a>
      <span>/</span>
      <a href="<?php echo base_url('submit.php'); ?>">Submissions</a>
      <span>/</span>
      <span>Status Tracker</span>
    </div>
    <h1 class="page-title">Paper Review Status Tracker</h1>
    <p class="page-description">
      Check the real-time double-blind peer review progress, editorial feedback, and acceptance status of your submitted manuscript.
    </p>
  </div>
</div>

<main id="main-content">
  <section class="section">
    <div class="container" style="max-width: 820px;">
      <!-- Lookup Box -->
      <div class="card" style="margin-bottom: 2.5rem; border-top: 4px solid var(--primary-600);">
        <h2 style="font-size: 1.4rem; color: var(--primary-900); margin-bottom: 1rem;">Track Manuscript by Submission Code or Email</h2>
        <form action="<?php echo base_url('submission-status.php'); ?>" method="GET" style="display: grid; grid-template-columns: 1fr 1fr auto; gap: 1rem; align-items: flex-end;">
          <div class="form-group">
            <label for="track_code">Submission Code</label>
            <input type="text" id="track_code" name="code" class="form-input" placeholder="e.g. ACMESGA27-P104" value="<?php echo htmlspecialchars($code); ?>">
          </div>
          <div class="form-group">
            <label for="track_email">Or Corresponding Email</label>
            <input type="email" id="track_email" name="email" class="form-input" placeholder="e.g. author@university.edu" value="<?php echo htmlspecialchars($email); ?>">
          </div>
          <div>
            <button type="submit" class="btn btn-primary" style="padding: 0.7rem 1.4rem;">
              Search Status
            </button>
          </div>
        </form>
      </div>

      <!-- Result Card -->
      <?php if ($searched): ?>
        <?php if ($submission): ?>
          <div class="card" style="border: 2px solid var(--primary-600); box-shadow: var(--shadow-lg);">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid var(--surface-border);">
              <div>
                <span class="status-pill status-scheduled" style="font-family: var(--font-mono); font-size: 0.85rem;">
                  <?php echo htmlspecialchars($submission['submission_code']); ?>
                </span>
                <h3 style="color: var(--primary-900); font-size: 1.5rem; margin-top: 0.5rem; margin-bottom: 0.25rem;">
                  <?php echo htmlspecialchars($submission['title']); ?>
                </h3>
                <div style="color: var(--text-subtle); font-size: 0.88rem;">
                  Track: <strong><?php echo htmlspecialchars($submission['track_id']); ?> — <?php echo htmlspecialchars($submission['track_name']); ?></strong>
                </div>
              </div>
              <div>
                <?php
                  $status = $submission['status'];
                  $status_class = 'status-scheduled';
                  if ($status === 'Accepted' || $status === 'Camera-Ready') $status_class = 'status-confirmed';
                  if ($status === 'Under Review') $status_class = 'status-active';
                  if ($status === 'Rejected') $status_class = 'status-completed';
                ?>
                <span class="status-pill <?php echo $status_class; ?>" style="font-size: 0.95rem; padding: 0.4rem 0.9rem;">
                  Status: <?php echo htmlspecialchars($status); ?>
                </span>
              </div>
            </div>

            <!-- Author & Details Matrix -->
            <table style="width: 100%; border-collapse: collapse; font-size: 0.92rem; margin-bottom: 1.5rem;">
              <tr style="border-bottom: 1px solid var(--surface-border);">
                <td style="padding: 0.6rem 0; font-weight: 700; width: 35%; color: var(--primary-900);">Primary Author:</td>
                <td style="padding: 0.6rem 0;"><?php echo htmlspecialchars($submission['primary_author']); ?> (<?php echo htmlspecialchars($submission['email']); ?>)</td>
              </tr>
              <tr style="border-bottom: 1px solid var(--surface-border);">
                <td style="padding: 0.6rem 0; font-weight: 700; color: var(--primary-900);">Affiliation:</td>
                <td style="padding: 0.6rem 0;"><?php echo htmlspecialchars($submission['affiliation']); ?>, <?php echo htmlspecialchars($submission['country']); ?></td>
              </tr>
              <?php if (!empty($submission['coauthors'])): ?>
              <tr style="border-bottom: 1px solid var(--surface-border);">
                <td style="padding: 0.6rem 0; font-weight: 700; color: var(--primary-900);">Co-Authors:</td>
                <td style="padding: 0.6rem 0;"><?php echo htmlspecialchars($submission['coauthors']); ?></td>
              </tr>
              <?php endif; ?>
              <tr style="border-bottom: 1px solid var(--surface-border);">
                <td style="padding: 0.6rem 0; font-weight: 700; color: var(--primary-900);">Date Submitted:</td>
                <td style="padding: 0.6rem 0;"><?php echo htmlspecialchars($submission['created_at']); ?></td>
              </tr>
              <tr>
                <td style="padding: 0.6rem 0; font-weight: 700; color: var(--primary-900);">Manuscript File:</td>
                <td style="padding: 0.6rem 0;">
                  <a href="<?php echo base_url(htmlspecialchars($submission['file_path'])); ?>" target="_blank" style="color: var(--primary-600); font-weight: 600;">
                    📥 <?php echo htmlspecialchars($submission['file_name']); ?>
                  </a>
                </td>
              </tr>
            </table>

            <!-- Reviewer Comments if present -->
            <?php if (!empty($submission['reviewer_comments'])): ?>
              <div class="callout-box callout-info" style="margin-top: 1rem;">
                <div class="callout-title">Technical Program Committee Feedback:</div>
                <p style="font-size: 0.92rem; color: var(--text-muted); margin-bottom: 0;">
                  <?php echo nl2br(htmlspecialchars($submission['reviewer_comments'])); ?>
                </p>
              </div>
            <?php else: ?>
              <div class="callout-box callout-info" style="margin-top: 1rem;">
                <div class="callout-title">Current Review Status:</div>
                <p style="font-size: 0.92rem; color: var(--text-muted); margin-bottom: 0;">
                  Your manuscript is currently undergoing double-blind evaluation by minimum 2 independent domain experts. Official acceptance notifications are scheduled for <strong>February 15, 2027</strong>.
                </p>
              </div>
            <?php endif; ?>

            <?php if ($status === 'Accepted'): ?>
              <div style="margin-top: 1.5rem; text-align: center;">
                <a href="<?php echo base_url('register.php?code=' . urlencode($submission['submission_code'])); ?>" class="btn btn-accent">
                  Proceed to Conference Registration &amp; Camera-Ready Upload →
                </a>
              </div>
            <?php endif; ?>
          </div>
        <?php else: ?>
          <div class="callout-box callout-warning">
            <div class="callout-title">Submission Not Found</div>
            <p style="margin-bottom: 0;">
              No manuscript was found matching the code <strong><?php echo htmlspecialchars($code ?: $email); ?></strong>. Please verify your tracking code or contact the conference secretariat at <a href="mailto:acmesga.jisce@jisgroup.org">acmesga.jisce@jisgroup.org</a>.
            </p>
          </div>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
