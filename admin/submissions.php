<?php
require_once __DIR__ . '/../includes/db.php';

if (!is_admin_logged_in()) {
    header('Location: ' . base_url('admin/login.php'));
    exit;
}

$db = get_db_connection();
$notice = '';

// Handle status or reviewer comments update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_submission') {
    $sub_id = intval($_POST['id'] ?? 0);
    $new_status = trim($_POST['status'] ?? '');
    $comments = trim($_POST['reviewer_comments'] ?? '');

    $allowed_statuses = ['Submitted', 'Under Review', 'Revision Requested', 'Accepted', 'Rejected', 'Camera-Ready Received'];
    if ($sub_id > 0 && in_array($new_status, $allowed_statuses, true)) {
        $stmt = $db->prepare("UPDATE submissions SET status = ?, reviewer_comments = ? WHERE id = ?");
        $stmt->execute([$new_status, $comments, $sub_id]);
        $notice = "Paper #$sub_id status updated successfully to '$new_status'.";
    }
}

// Filters
$track_filter = trim($_GET['track'] ?? '');
$search_query = trim($_GET['q'] ?? '');

$sql = "SELECT * FROM submissions WHERE 1=1";
$params = [];

if ($track_filter !== '') {
    $sql .= " AND track = ?";
    $params[] = $track_filter;
}

if ($search_query !== '') {
    $sql .= " AND (paper_id LIKE ? OR title LIKE ? OR corresponding_author LIKE ? OR author_email LIKE ?)";
    $like = '%' . $search_query . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

$sql .= " ORDER BY id DESC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$submissions = $stmt->fetchAll();

// Distinct tracks for filter dropdown
$tracks_stmt = $db->query("SELECT DISTINCT track FROM submissions ORDER BY track ASC");
$all_tracks = $tracks_stmt->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Paper Submissions | ACMESGA 2K27 Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800;900&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo asset_url('css/style.css'); ?>">
  <link rel="stylesheet" href="<?php echo asset_url('css/components.css'); ?>">
</head>
<body style="background: var(--surface-bg);">
  <!-- Admin Topbar -->
  <header style="background: var(--primary-900); color: #ffffff; padding: 0.85rem 0; border-bottom: 2px solid var(--accent-gold-500);">
    <div class="container" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
      <div style="display: flex; align-items: center; gap: 1rem;">
        <span style="font-family: var(--font-heading); font-size: 1.25rem; font-weight: 900; color: #ffffff;">
          ACMESGA <span style="color: var(--accent-gold-400);">2K27</span> Admin
        </span>
        <span class="badge-pill" style="background: rgba(255,255,255,0.12); color: #ffffff;">Submissions Management</span>
      </div>
      <div style="display: flex; align-items: center; gap: 1.25rem; font-size: 0.9rem;">
        <span>Logged in as: <strong><?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?></strong></span>
        <a href="<?php echo base_url('index.php'); ?>" target="_blank" style="color: #cbd5e1;">View Live Website ↗</a>
        <a href="<?php echo base_url('admin/logout.php'); ?>" class="btn btn-outline-white btn-sm" style="padding: 0.35rem 0.8rem;">Logout</a>
      </div>
    </div>
  </header>

  <!-- Admin Navigation Subbar -->
  <nav style="background: #ffffff; border-bottom: 1px solid var(--surface-border); box-shadow: var(--shadow-sm); padding: 0.5rem 0;">
    <div class="container" style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
      <a href="<?php echo base_url('admin/index.php'); ?>" class="nav-link">Dashboard Overview</a>
      <a href="<?php echo base_url('admin/submissions.php'); ?>" class="nav-link active">Submissions</a>
      <a href="<?php echo base_url('admin/registrations.php'); ?>" class="nav-link">Registrations</a>
      <a href="<?php echo base_url('admin/inquiries.php'); ?>" class="nav-link">Inquiries</a>
      <a href="<?php echo base_url('admin/announcements.php'); ?>" class="nav-link">Announcements Ticker</a>
      <a href="<?php echo base_url('admin/export.php?type=submissions'); ?>" class="nav-link" style="color: var(--tech-emerald-700);">📥 Export Papers (CSV)</a>
    </div>
  </nav>

  <main class="container" style="padding-top: 2rem; padding-bottom: 4rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem;">
      <div>
        <h1 style="font-size: 1.85rem; color: var(--primary-900); margin-bottom: 0.25rem;">Paper Submissions Review Queue</h1>
        <p style="color: var(--text-muted); font-size: 0.95rem;">Review uploaded manuscripts, assign peer review verdicts, and deliver editorial decisions.</p>
      </div>
      <div>
        <a href="<?php echo base_url('admin/export.php?type=submissions'); ?>" class="btn btn-secondary btn-sm">
          📥 Download Full CSV (<?php echo count($submissions); ?> records)
        </a>
      </div>
    </div>

    <?php if ($notice): ?>
      <div style="padding: 1rem 1.25rem; background: #ecfdf5; border-left: 4px solid var(--tech-emerald-600); color: #065f46; border-radius: var(--radius-sm); margin-bottom: 1.5rem; font-weight: 500;">
        ✓ <?php echo htmlspecialchars($notice); ?>
      </div>
    <?php endif; ?>

    <!-- Filter Bar -->
    <div class="card" style="padding: 1.25rem; margin-bottom: 1.5rem;">
      <form method="GET" action="" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: flex-end;">
        <div style="flex: 2; min-width: 240px;">
          <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--text-muted); margin-bottom: 0.35rem;">Search Paper ID, Title, Author</label>
          <input type="text" name="q" value="<?php echo htmlspecialchars($search_query); ?>" placeholder="e.g. ACMESGA27-P1001 or Smart Grid" class="form-control" style="width: 100%; padding: 0.6rem 0.8rem; border: 1px solid var(--surface-border); border-radius: var(--radius-sm);">
        </div>
        <div style="flex: 1; min-width: 200px;">
          <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--text-muted); margin-bottom: 0.35rem;">Filter by Track</label>
          <select name="track" class="form-control" style="width: 100%; padding: 0.6rem 0.8rem; border: 1px solid var(--surface-border); border-radius: var(--radius-sm);">
            <option value="">-- All Tracks --</option>
            <?php foreach ($all_tracks as $t): ?>
              <option value="<?php echo htmlspecialchars($t); ?>" <?php if ($track_filter === $t) echo 'selected'; ?>>
                <?php echo htmlspecialchars($t); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <button type="submit" class="btn btn-primary" style="padding: 0.65rem 1.25rem;">Filter</button>
          <?php if ($search_query !== '' || $track_filter !== ''): ?>
            <a href="<?php echo base_url('admin/submissions.php'); ?>" class="btn btn-outline" style="padding: 0.65rem 1rem;">Reset</a>
          <?php endif; ?>
        </div>
      </form>
    </div>

    <!-- Submissions Table -->
    <div class="card" style="padding: 0; overflow: hidden;">
      <div style="overflow-x: auto;">
        <table class="table" style="width: 100%; margin: 0; font-size: 0.9rem;">
          <thead>
            <tr style="background: var(--surface-card); border-bottom: 2px solid var(--surface-border);">
              <th style="padding: 0.85rem 1rem;">Paper ID</th>
              <th style="padding: 0.85rem 1rem;">Title &amp; Track</th>
              <th style="padding: 0.85rem 1rem;">Corresponding Author</th>
              <th style="padding: 0.85rem 1rem;">Manuscript</th>
              <th style="padding: 0.85rem 1rem;">Current Status</th>
              <th style="padding: 0.85rem 1rem;">Editorial Decision</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($submissions)): ?>
              <tr>
                <td colspan="6" style="text-align: center; padding: 3rem; color: var(--text-subtle);">
                  No submissions found matching your search criteria.
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($submissions as $sub): ?>
                <?php
                $badge_bg = '#e2e8f0';
                $badge_fg = '#334155';
                if ($sub['status'] === 'Accepted') { $badge_bg = '#d1fae5'; $badge_fg = '#065f46'; }
                elseif ($sub['status'] === 'Rejected') { $badge_bg = '#fee2e2'; $badge_fg = '#991b1b'; }
                elseif ($sub['status'] === 'Under Review') { $badge_bg = '#e0e7ff'; $badge_fg = '#3730a3'; }
                elseif ($sub['status'] === 'Revision Requested') { $badge_bg = '#fef3c7'; $badge_fg = '#92400e'; }
                elseif ($sub['status'] === 'Camera-Ready Received') { $badge_bg = '#f3e8ff'; $badge_fg = '#6b21a8'; }
                ?>
                <tr style="border-bottom: 1px solid var(--surface-border);">
                  <td style="padding: 1rem; vertical-align: top; font-family: var(--font-mono); font-weight: 700; color: var(--primary-700);">
                    <?php echo htmlspecialchars($sub['paper_id']); ?>
                    <div style="font-size: 0.75rem; color: var(--text-subtle); font-family: var(--font-body); font-weight: 400; margin-top: 0.25rem;">
                      <?php echo date('M d, Y', strtotime($sub['created_at'])); ?>
                    </div>
                  </td>
                  <td style="padding: 1rem; vertical-align: top; max-width: 320px;">
                    <div style="font-weight: 700; color: var(--text-dark); margin-bottom: 0.35rem; line-height: 1.4;">
                      <?php echo htmlspecialchars($sub['title']); ?>
                    </div>
                    <span class="badge-pill" style="background: var(--surface-accent); color: var(--primary-800); font-size: 0.75rem;">
                      <?php echo htmlspecialchars($sub['track']); ?>
                    </span>
                    <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.35rem;">
                      Authors: <?php echo htmlspecialchars($sub['co_authors'] ? $sub['corresponding_author'] . ', ' . $sub['co_authors'] : $sub['corresponding_author']); ?>
                    </div>
                  </td>
                  <td style="padding: 1rem; vertical-align: top; font-size: 0.85rem;">
                    <strong><?php echo htmlspecialchars($sub['corresponding_author']); ?></strong>
                    <div style="color: var(--text-muted);"><?php echo htmlspecialchars($sub['affiliation']); ?></div>
                    <div style="color: var(--primary-600);"><a href="mailto:<?php echo htmlspecialchars($sub['author_email']); ?>"><?php echo htmlspecialchars($sub['author_email']); ?></a></div>
                    <div style="color: var(--text-subtle);"><?php echo htmlspecialchars($sub['author_phone'] ?? ''); ?></div>
                  </td>
                  <td style="padding: 1rem; vertical-align: top; font-size: 0.85rem;">
                    <?php if (!empty($sub['file_path'])): ?>
                      <a href="<?php echo base_url($sub['file_path']); ?>" target="_blank" class="btn btn-outline btn-sm" style="display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.35rem 0.65rem;">
                        📄 <?php echo htmlspecialchars($sub['file_name'] ?: 'Download'); ?>
                      </a>
                    <?php else: ?>
                      <span style="color: var(--text-subtle);">No file</span>
                    <?php endif; ?>
                  </td>
                  <td style="padding: 1rem; vertical-align: top;">
                    <span class="badge-pill" style="background: <?php echo $badge_bg; ?>; color: <?php echo $badge_fg; ?>; font-weight: 700;">
                      <?php echo htmlspecialchars($sub['status']); ?>
                    </span>
                  </td>
                  <td style="padding: 1rem; vertical-align: top; min-width: 240px;">
                    <form method="POST" action="">
                      <input type="hidden" name="action" value="update_submission">
                      <input type="hidden" name="id" value="<?php echo $sub['id']; ?>">
                      
                      <div style="margin-bottom: 0.5rem;">
                        <select name="status" class="form-control" style="width: 100%; font-size: 0.82rem; padding: 0.4rem 0.5rem;">
                          <?php foreach ($allowed_statuses as $st): ?>
                            <option value="<?php echo $st; ?>" <?php if ($sub['status'] === $st) echo 'selected'; ?>>
                              <?php echo $st; ?>
                            </option>
                          <?php endforeach; ?>
                        </select>
                      </div>

                      <div style="margin-bottom: 0.5rem;">
                        <textarea name="reviewer_comments" rows="2" placeholder="Reviewer notes / Feedback to author..." style="width: 100%; font-size: 0.8rem; padding: 0.4rem; border: 1px solid var(--surface-border); border-radius: var(--radius-sm); resize: vertical;"><?php echo htmlspecialchars($sub['reviewer_comments'] ?? ''); ?></textarea>
                      </div>

                      <button type="submit" class="btn btn-primary btn-sm" style="width: 100%; padding: 0.35rem;">
                        Update Decision
                      </button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</body>
</html>
