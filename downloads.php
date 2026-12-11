<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/components.php';

$conf = get_conference_data();
$meta = $conf['meta'] ?? [];
$page_title = 'Official Poster & Downloads | ' . $meta['acronym'];
$page_desc = 'Download the official ACMESGA 2027 Call for Papers poster, conference brochure, and supplied Springer Nature manuscript template (.docm).';
require_once __DIR__ . '/includes/header.php';

function format_file_size($relPath) {
    $full = __DIR__ . '/' . ltrim($relPath, '/');
    if (!is_file($full)) return 'File unavailable';
    $bytes = filesize($full);
    if ($bytes >= 1048576) return round($bytes / 1048576, 2) . ' MB';
    return max(1, round($bytes / 1024)) . ' KB';
}
?>

<main id="main-content">
  <section class="page-hero">
    <div class="container">
      <div class="breadcrumb">
        <a href="<?php echo e(base_url('index.php')); ?>">Home</a> / <span>Downloads</span>
      </div>
      <span class="section-tag">Author &amp; Official Resources</span>
      <h1 class="section-title">Official Poster &amp; Downloads</h1>
      <p class="section-subtitle" style="margin: 0 auto;">
        Verified 2027 conference poster, updated brochure, and supplied Springer Nature manuscript formatting template.
      </p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="poster-showcase-grid" style="margin-bottom: 3rem;">
        <div class="poster-frame">
          <img src="<?php echo e(asset_url('images/acmesga-official-poster.png')); ?>" alt="Official ACMESGA 2027 Poster">
        </div>
        <div class="card">
          <span class="section-tag">Latest Approved Poster</span>
          <h2 style="margin: 0 0 0.65rem 0;">ACMESGA 2027 Call for Papers Poster</h2>
          <p style="color: var(--text-secondary); font-size: 0.92rem; margin: 0 0 1.25rem 0;">
            Source-of-truth poster displaying Track 01–05 order, confirmed 2027 dates, Atlantis Press (part of Springer Nature) publication notice, Call for Reviewers, and Microsoft CMT QR code.
          </p>
          <div style="display: flex; gap: 0.75rem; flex-wrap: wrap; margin-bottom: 1rem;">
            <button type="button" class="btn btn-outline-accent" data-open-poster>🔍 View Full Poster</button>
            <a href="<?php echo e(asset_url('downloads/ACMESGA_2027_Official_Poster.pdf')); ?>" class="btn btn-primary" download>📥 Download Official Poster PDF</a>
          </div>
          <div style="font-size: 0.82rem; color: var(--text-muted);">
            PDF Size: <?php echo e(format_file_size('assets/downloads/ACMESGA_2027_Official_Poster.pdf')); ?> &bull; High-Res PNG available via preview
          </div>
        </div>
      </div>

      <div class="grid-3">
        <?php foreach ($conf['downloads'] as $dl):
          $sizeStr = format_file_size($dl['filename']);
          $isTemplate = ($dl['id'] ?? '') === 'springer-template';
          $btnText = $dl['buttonLabel'] ?? ('Download (' . $dl['format'] . ')');
        ?>
          <article class="card card-hover" style="display: flex; flex-direction: column; justify-content: space-between; <?php echo $isTemplate ? 'border-color: rgba(163, 255, 0, 0.45);' : ''; ?>">
            <div>
              <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.5rem; margin-bottom: 0.75rem;">
                <span class="track-badge"><?php echo e($dl['category']); ?></span>
                <span style="font-family: var(--font-mono); font-size: 0.78rem; color: var(--text-secondary);"><?php echo e($dl['format']); ?> • <?php echo e($sizeStr); ?></span>
              </div>
              <h3 style="margin: 0 0 0.35rem 0; font-size: 1.12rem;"><?php echo e($dl['title']); ?></h3>
              <?php if (!empty($dl['mimeLabel'])): ?>
                <div style="font-size: 0.8rem; color: var(--accent-primary); font-weight: 600; margin-bottom: 0.55rem;">
                  <?php echo e($dl['mimeLabel']); ?>
                </div>
              <?php endif; ?>
              <p style="margin: 0 0 1.25rem 0; font-size: 0.88rem; color: var(--text-secondary);"><?php echo e($dl['description']); ?></p>
            </div>
            <a href="<?php echo e(base_url($dl['filename'])); ?>" class="btn <?php echo $isTemplate ? 'btn-primary' : 'btn-outline'; ?> btn-sm" download>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><polyline points="9 15 12 18 15 15"/></svg>
              <?php echo e($btnText); ?>
            </a>
          </article>
        <?php endforeach; ?>
      </div>

      <div class="notice-banner" style="margin-top: 2rem;">
        <strong>Publication &amp; Template Notice:</strong> Accepted and presented papers will be submitted for consideration by <strong>Atlantis Press, part of Springer Nature</strong> (*Advances in Engineering Research*), subject to the publisher’s scope and quality requirements. The supplied <code>splnproc2311_mac.docm</code> file (Microsoft Word Macro-enabled Document) is provided verbatim as supplied for initial manuscript preparation pending final publisher-specific camera-ready formatting confirmation; maintain standard Microsoft Word security settings when opening downloaded documents.
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
