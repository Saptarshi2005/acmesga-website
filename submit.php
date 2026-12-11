<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/components.php';

$conf = get_conference_data();
$meta = $conf['meta'] ?? [];
$page_title = 'Paper Submission (Microsoft CMT) | ' . $meta['acronym'];
$page_desc = 'Submit manuscripts to ACMESGA 2027 via Microsoft CMT, scan the official submission QR code, review guidelines, and download formatting templates.';
require_once __DIR__ . '/includes/header.php';
?>

<main id="main-content">
  <section class="page-hero">
    <div class="container">
      <div class="breadcrumb">
        <a href="<?php echo e(base_url('index.php')); ?>">Home</a> / <span>Submissions</span>
      </div>
      <span class="section-tag">Microsoft CMT Workflow</span>
      <h1 class="section-title">Paper Submission &amp; Author Guidelines</h1>
      <p class="section-subtitle" style="margin: 0 auto;">
        Official manuscript intake is managed exclusively through Microsoft Conference Management Toolkit (Track ID: <code>ACMESGA2027</code>).
      </p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <!-- Microsoft CMT Primary Card + QR Code -->
      <div class="card" style="border: 1px solid var(--accent-primary); box-shadow: 0 0 28px rgba(163, 255, 0, 0.12); margin-bottom: 2.5rem;">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 2rem;">
          <div style="flex: 1 1 380px;">
            <span class="section-tag">Official Submission Portal</span>
            <h2 style="margin: 0 0 0.65rem 0; font-size: 1.55rem;">Submit Manuscript via Microsoft CMT</h2>
            <p style="color: var(--text-secondary); font-size: 0.94rem; margin: 0 0 1rem 0;">
              Submit original, unpublished work across Track 01 to Track 05 before the full paper deadline on <strong>31 January 2027</strong>. Note that manuscript submission and author registration are separate actions.
            </p>
            <p style="font-size: 0.86rem; color: var(--text-secondary); margin: 0 0 1.25rem 0;">
              <strong>Conference Email:</strong> <a href="mailto:<?php echo e($meta['email']); ?>"><?php echo e($meta['email']); ?></a> &bull; <strong>Track ID:</strong> <code>ACMESGA2027</code>
            </p>
            <div style="display: flex; gap: 0.85rem; flex-wrap: wrap;">
              <a href="<?php echo e($meta['cmtSubmissionUrl']); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
                Submit Your Manuscript →
              </a>
              <a href="<?php echo e($meta['cmtSubmissionUrl']); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-accent">
                Open Microsoft CMT ↗
              </a>
              <a href="<?php echo e(base_url('register.php')); ?>" class="btn btn-outline">
                Registration &amp; Fees (Separate)
              </a>
            </div>
          </div>

          <div class="qr-card">
            <img src="<?php echo e(asset_url('images/cmt-submission-qr.png')); ?>" alt="Scan to submit to ACMESGA 2027 Microsoft CMT portal">
            <span class="qr-caption">Scan to submit</span>
            <span style="font-size: 0.72rem; color: #475569; margin-top: 0.15rem;">Microsoft CMT Portal</span>
          </div>
        </div>
      </div>

      <!-- Guidelines, Templates & Tracks Summary -->
      <div class="grid-3">
        <div class="card">
          <span class="section-tag">Author Guidelines</span>
          <h3 style="margin: 0 0 0.65rem 0; font-size: 1.15rem;">Submission Standards</h3>
          <ul style="margin: 0; padding-left: 1.15rem; color: var(--text-secondary); font-size: 0.88rem;">
            <li style="margin-bottom: 0.45rem;">Manuscripts must report original, unpublished research not submitted elsewhere.</li>
            <li style="margin-bottom: 0.45rem;">Select the matching track (Track 01–05) during Microsoft CMT submission.</li>
            <li style="margin-bottom: 0.45rem;">Strict similarity screening applies; avoid unverified or hallucinated references.</li>
            <li><?php echo e($meta['publicationStatement']); ?></li>
          </ul>
        </div>

        <div class="card">
          <span class="section-tag">Approved Sequence</span>
          <h3 style="margin: 0 0 0.65rem 0; font-size: 1.15rem;">Official Tracks (1–5)</h3>
          <ol style="margin: 0 0 1rem 0; padding-left: 1.2rem; color: var(--text-secondary); font-size: 0.88rem;">
            <?php foreach ($conf['tracks'] as $t): ?>
              <li style="margin-bottom: 0.35rem;"><a href="<?php echo e(base_url('call-for-papers.php#' . $t['id'])); ?>"><?php echo e($t['name']); ?></a></li>
            <?php endforeach; ?>
          </ol>
          <a href="<?php echo e(base_url('call-for-papers.php')); ?>" class="btn btn-outline btn-sm">Explore Track Topics →</a>
        </div>

        <div class="card">
          <span class="section-tag">Author Resources</span>
          <h3 style="margin: 0 0 0.65rem 0; font-size: 1.15rem;">Manuscript Template &amp; Poster</h3>
          <p style="color: var(--text-secondary); font-size: 0.86rem; margin: 0 0 0.85rem 0;">
            Download the supplied Springer Nature manuscript template (<code>.docm</code>), brochure, and official poster PDF:
          </p>
          <div style="display: flex; flex-direction: column; gap: 0.55rem; margin-bottom: 1.15rem;">
            <?php foreach ($conf['downloads'] as $dl):
              $isTpl = ($dl['id'] ?? '') === 'springer-template';
              $btnText = $dl['buttonLabel'] ?? ($dl['format'] . ' — ' . $dl['title']);
            ?>
              <a href="<?php echo e(base_url($dl['filename'])); ?>" class="btn <?php echo $isTpl ? 'btn-primary' : 'btn-outline'; ?> btn-sm" style="justify-content: flex-start;" download>
                📥 <?php echo e($btnText); ?> (<?php echo e($dl['format']); ?>)
              </a>
            <?php endforeach; ?>
          </div>
          <div style="border-top: 1px solid var(--border-subtle); padding-top: 0.85rem;">
            <div style="font-size: 0.78rem; color: var(--text-secondary); margin-bottom: 0.5rem;">
              <strong>Call for Reviewers:</strong> Experts invited to join peer review.
            </div>
            <a href="<?php echo e($meta['reviewerFormUrl']); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-accent btn-sm">
              Apply as a Reviewer ↗
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container">
      <div class="section-header">
        <span class="section-tag">Milestones</span>
        <h2 class="section-title">Submission &amp; Review Timeline</h2>
      </div>
      <?php render_dates_grid($conf); ?>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
