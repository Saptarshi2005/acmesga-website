<?php
require_once __DIR__ . '/../includes/db.php';

if (!is_admin_logged_in()) {
    header('Location: ' . base_url('admin/login.php'));
    exit;
}

$db = get_db_connection();

// Metrics queries
$total_submissions = $db->query("SELECT COUNT(*) FROM submissions")->fetchColumn();
$total_registrations = $db->query("SELECT COUNT(*) FROM registrations")->fetchColumn();
$total_inr_revenue = $db->query("SELECT SUM(amount) FROM registrations WHERE currency = 'INR'")->fetchColumn() ?: 0;
$total_usd_revenue = $db->query("SELECT SUM(amount) FROM registrations WHERE currency = 'USD'")->fetchColumn() ?: 0;
$unread_inquiries = $db->query("SELECT COUNT(*) FROM inquiries WHERE status = 'Unread'")->fetchColumn();

// Recent Submissions
$recent_subs = $db->query("SELECT * FROM submissions ORDER BY id DESC LIMIT 5")->fetchAll();

// Recent Registrations
$recent_regs = $db->query("SELECT * FROM registrations ORDER BY id DESC LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard | ACMESGA 2K27 Executive Console</title>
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
        <span class="badge-pill" style="background: rgba(255,255,255,0.12); color: #ffffff;">JIS College of Engineering</span>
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
      <a href="<?php echo base_url('admin/index.php'); ?>" class="nav-link active">Dashboard Overview</a>
      <a href="<?php echo base_url('admin/submissions.php'); ?>" class="nav-link">Submissions (<?php echo $total_submissions; ?>)</a>
      <a href="<?php echo base_url('admin/registrations.php'); ?>" class="nav-link">Registrations (<?php echo $total_registrations; ?>)</a>
      <a href="<?php echo base_url('admin/inquiries.php'); ?>" class="nav-link">Inquiries (<?php echo $unread_inquiries; ?> unread)</a>
      <a href="<?php echo base_url('admin/announcements.php'); ?>" class="nav-link">Announcements Ticker</a>
      <a href="<?php echo base_url('admin/export.php?type=submissions'); ?>" class="nav-link" style="color: var(--tech-emerald-700);">📥 Export Papers (CSV)</a>
      <a href="<?php echo base_url('admin/export.php?type=registrations'); ?>" class="nav-link" style="color: var(--primary-700);">📥 Export Delegates (CSV)</a>
    </div>
  </nav>

  <main class="container" style="padding-top: 2.5rem; padding-bottom: 4rem;">
    <!-- Welcome Header -->
    <div style="margin-bottom: 2rem;">
      <h1 style="font-size: 1.85rem; color: var(--primary-900); margin-bottom: 0.25rem;">Conference Operations Dashboard</h1>
      <p style="color: var(--text-muted); font-size: 0.95rem;">Real-time submission pipeline, peer review status, and delegate registration verification.</p>
    </div>

    <!-- Metrics Cards -->
    <div class="cards-grid-4" style="margin-bottom: 2.5rem;">
      <div class="card" style="border-top: 4px solid var(--primary-600);">
        <div style="font-size: 0.82rem; text-transform: uppercase; font-weight: 700; color: var(--text-subtle);">Total Submissions</div>
        <div style="font-family: var(--font-heading); font-size: 2.2rem; font-weight: 900; color: var(--primary-800); margin: 0.25rem 0;">
          <?php echo $total_submissions; ?>
        </div>
        <a href="<?php echo base_url('admin/submissions.php'); ?>" style="font-size: 0.85rem; color: var(--primary-600); font-weight: 600;">Manage Papers →</a>
      </div>

      <div class="card" style="border-top: 4px solid var(--tech-emerald-600);">
        <div style="font-size: 0.82rem; text-transform: uppercase; font-weight: 700; color: var(--text-subtle);">Registered Delegates</div>
        <div style="font-family: var(--font-heading); font-size: 2.2rem; font-weight: 900; color: var(--tech-emerald-700); margin: 0.25rem 0;">
          <?php echo $total_registrations; ?>
        </div>
        <a href="<?php echo base_url('admin/registrations.php'); ?>" style="font-size: 0.85rem; color: var(--tech-emerald-700); font-weight: 600;">View Delegates →</a>
      </div>

      <div class="card" style="border-top: 4px solid var(--accent-gold-500);">
        <div style="font-size: 0.82rem; text-transform: uppercase; font-weight: 700; color: var(--text-subtle);">Total Revenue Recorded</div>
        <div style="font-family: var(--font-heading); font-size: 1.65rem; font-weight: 900; color: var(--accent-gold-700); margin: 0.25rem 0;">
          ₹<?php echo number_format($total_inr_revenue); ?> <small style="font-size: 1rem; color: var(--text-subtle);">+ $<?php echo number_format($total_usd_revenue); ?></small>
        </div>
        <span style="font-size: 0.82rem; color: var(--text-subtle);">Remitted to PNB JISCE Account</span>
      </div>

      <div class="card" style="border-top: 4px solid #8b5cf6;">
        <div style="font-size: 0.82rem; text-transform: uppercase; font-weight: 700; color: var(--text-subtle);">Inquiries &amp; Messages</div>
        <div style="font-family: var(--font-heading); font-size: 2.2rem; font-weight: 900; color: #6d28d9; margin: 0.25rem 0;">
          <?php echo $unread_inquiries; ?> <small style="font-size: 0.9rem; color: var(--text-subtle);">unread</small>
        </div>
        <a href="<?php echo base_url('admin/inquiries.php'); ?>" style="font-size: 0.85rem; color: #6d28d9; font-weight: 600;">Read Inquiries →</a>
      </div>
    </div>

    <!-- Recent Submissions Table -->
    <div class="card" style="margin-bottom: 2.5rem; padding: 1.75rem;">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
        <div>
          <h2 style="font-size: 1.35rem; color: var(--primary-900); margin-bottom: 0.2rem;">Recent Manuscript Submissions</h2>
          <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0;">Latest papers submitted through online intake.</p>
        </div>
        <a href="<?php echo base_url('admin/submissions.php'); ?>" class="btn btn-outline btn-sm">View All Submissions →</a>
      </div>

      <?php if (!empty($recent_subs)): ?>
        <div class="fee-table-container" style="margin-bottom: 0;">
          <table class="fee-table" style="font-size: 0.88rem;">
            <thead>
              <tr>
                <th>Code</th>
                <th>Paper Title</th>
                <th>Track</th>
                <th>Primary Author</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($recent_subs as $s): ?>
                <tr>
                  <td style="font-family: var(--font-mono); font-weight: 700; color: var(--primary-800);">
                    <?php echo htmlspecialchars($s['submission_code']); ?>
                  </td>
                  <td><strong><?php echo htmlspecialchars($s['title']); ?></strong></td>
                  <td><span class="status-pill status-scheduled"><?php echo htmlspecialchars($s['track_id']); ?></span></td>
                  <td><?php echo htmlspecialchars($s['primary_author']); ?></td>
                  <td>
                    <span class="status-pill <?php echo $s['status'] === 'Accepted' ? 'status-confirmed' : 'status-active'; ?>">
                      <?php echo htmlspecialchars($s['status']); ?>
                    </span>
                  </td>
                  <td>
                    <a href="<?php echo base_url('admin/submissions.php?id=' . $s['id']); ?>" style="color: var(--primary-600); font-weight: 600;">
                      Review / Edit →
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="callout-box callout-info">
          No manuscript submissions received yet. New submissions will populate here automatically.
        </div>
      <?php endif; ?>
    </div>

    <!-- Recent Registrations Table -->
    <div class="card" style="padding: 1.75rem;">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
        <div>
          <h2 style="font-size: 1.35rem; color: var(--primary-900); margin-bottom: 0.2rem;">Recent Registrations</h2>
          <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0;">Bank transaction UTRs submitted by registered delegates.</p>
        </div>
        <a href="<?php echo base_url('admin/registrations.php'); ?>" class="btn btn-outline btn-sm">View All Registrations →</a>
      </div>

      <?php if (!empty($recent_regs)): ?>
        <div class="fee-table-container" style="margin-bottom: 0;">
          <table class="fee-table" style="font-size: 0.88rem;">
            <thead>
              <tr>
                <th>Reg Code</th>
                <th>Delegate Name</th>
                <th>Category</th>
                <th>Amount</th>
                <th>Transaction UTR</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($recent_regs as $r): ?>
                <tr>
                  <td style="font-family: var(--font-mono); font-weight: 700; color: var(--primary-800);">
                    <?php echo htmlspecialchars($r['reg_code']); ?>
                  </td>
                  <td><strong><?php echo htmlspecialchars($r['delegate_name']); ?></strong> (<?php echo htmlspecialchars($r['affiliation']); ?>)</td>
                  <td><?php echo htmlspecialchars($r['category']); ?></td>
                  <td style="font-weight: 700; color: var(--tech-emerald-700);">
                    <?php echo $r['currency'] === 'INR' ? '₹' : '$'; ?><?php echo number_format($r['amount']); ?>
                  </td>
                  <td style="font-family: var(--font-mono);"><?php echo htmlspecialchars($r['transaction_utr']); ?></td>
                  <td>
                    <span class="status-pill <?php echo $r['status'] === 'Verified' ? 'status-confirmed' : 'status-upcoming'; ?>">
                      <?php echo htmlspecialchars($r['status']); ?>
                    </span>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="callout-box callout-info">
          No registrations submitted yet.
        </div>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>
