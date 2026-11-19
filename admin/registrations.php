<?php
require_once __DIR__ . '/../includes/db.php';

if (!is_admin_logged_in()) {
    header('Location: ' . base_url('admin/login.php'));
    exit;
}

$db = get_db_connection();
$notice = '';

// Handle payment status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_payment') {
    $reg_id = intval($_POST['id'] ?? 0);
    $new_status = trim($_POST['payment_status'] ?? '');

    $allowed = ['Pending Verification', 'Verified', 'Rejected'];
    if ($reg_id > 0 && in_array($new_status, $allowed, true)) {
        $stmt = $db->prepare("UPDATE registrations SET payment_status = ? WHERE id = ?");
        $stmt->execute([$new_status, $reg_id]);
        $notice = "Registration #$reg_id payment status updated to '$new_status'.";
    }
}

// Search & Filter
$cat_filter = trim($_GET['category'] ?? '');
$search_query = trim($_GET['q'] ?? '');

$sql = "SELECT * FROM registrations WHERE 1=1";
$params = [];

if ($cat_filter !== '') {
    $sql .= " AND category = ?";
    $params[] = $cat_filter;
}

if ($search_query !== '') {
    $sql .= " AND (reg_id LIKE ? OR delegate_name LIKE ? OR email LIKE ? OR transaction_id LIKE ? OR paper_id LIKE ?)";
    $like = '%' . $search_query . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

$sql .= " ORDER BY id DESC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$registrations = $stmt->fetchAll();

// Distinct categories for filter
$cats_stmt = $db->query("SELECT DISTINCT category FROM registrations ORDER BY category ASC");
$all_categories = $cats_stmt->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Registrations | ACMESGA 2K27 Admin</title>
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
        <span class="badge-pill" style="background: rgba(255,255,255,0.12); color: #ffffff;">Delegate Registrations</span>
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
      <a href="<?php echo base_url('admin/submissions.php'); ?>" class="nav-link">Submissions</a>
      <a href="<?php echo base_url('admin/registrations.php'); ?>" class="nav-link active">Registrations</a>
      <a href="<?php echo base_url('admin/inquiries.php'); ?>" class="nav-link">Inquiries</a>
      <a href="<?php echo base_url('admin/announcements.php'); ?>" class="nav-link">Announcements Ticker</a>
      <a href="<?php echo base_url('admin/export.php?type=registrations'); ?>" class="nav-link" style="color: var(--primary-700);">📥 Export Delegates (CSV)</a>
    </div>
  </nav>

  <main class="container" style="padding-top: 2rem; padding-bottom: 4rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem;">
      <div>
        <h1 style="font-size: 1.85rem; color: var(--primary-900); margin-bottom: 0.25rem;">Conference Delegate Registrations</h1>
        <p style="color: var(--text-muted); font-size: 0.95rem;">Verify NEFT/RTGS/UPI transaction proof receipts and confirm delegate seats.</p>
      </div>
      <div>
        <a href="<?php echo base_url('admin/export.php?type=registrations'); ?>" class="btn btn-secondary btn-sm">
          📥 Download Delegates CSV (<?php echo count($registrations); ?> records)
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
          <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--text-muted); margin-bottom: 0.35rem;">Search Reg ID, Delegate Name, Email, UTR, Paper ID</label>
          <input type="text" name="q" value="<?php echo htmlspecialchars($search_query); ?>" placeholder="e.g. ACMESGA27-R2001 or UTR / UPI Ref" class="form-control" style="width: 100%; padding: 0.6rem 0.8rem; border: 1px solid var(--surface-border); border-radius: var(--radius-sm);">
        </div>
        <div style="flex: 1; min-width: 200px;">
          <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--text-muted); margin-bottom: 0.35rem;">Delegate Category</label>
          <select name="category" class="form-control" style="width: 100%; padding: 0.6rem 0.8rem; border: 1px solid var(--surface-border); border-radius: var(--radius-sm);">
            <option value="">-- All Categories --</option>
            <?php foreach ($all_categories as $c): ?>
              <option value="<?php echo htmlspecialchars($c); ?>" <?php if ($cat_filter === $c) echo 'selected'; ?>>
                <?php echo htmlspecialchars($c); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <button type="submit" class="btn btn-primary" style="padding: 0.65rem 1.25rem;">Filter</button>
          <?php if ($search_query !== '' || $cat_filter !== ''): ?>
            <a href="<?php echo base_url('admin/registrations.php'); ?>" class="btn btn-outline" style="padding: 0.65rem 1rem;">Reset</a>
          <?php endif; ?>
        </div>
      </form>
    </div>

    <!-- Table -->
    <div class="card" style="padding: 0; overflow: hidden;">
      <div style="overflow-x: auto;">
        <table class="table" style="width: 100%; margin: 0; font-size: 0.9rem;">
          <thead>
            <tr style="background: var(--surface-card); border-bottom: 2px solid var(--surface-border);">
              <th style="padding: 0.85rem 1rem;">Reg ID</th>
              <th style="padding: 0.85rem 1rem;">Delegate Profile</th>
              <th style="padding: 0.85rem 1rem;">Category &amp; Paper</th>
              <th style="padding: 0.85rem 1rem;">Payment Remitted</th>
              <th style="padding: 0.85rem 1rem;">Proof Receipt</th>
              <th style="padding: 0.85rem 1rem;">Verification Status</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($registrations)): ?>
              <tr>
                <td colspan="6" style="text-align: center; padding: 3rem; color: var(--text-subtle);">
                  No registrations found matching your query.
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($registrations as $r): ?>
                <?php
                $is_verified = ($r['payment_status'] === 'Verified');
                $is_rejected = ($r['payment_status'] === 'Rejected');
                ?>
                <tr style="border-bottom: 1px solid var(--surface-border);">
                  <td style="padding: 1rem; vertical-align: top; font-family: var(--font-mono); font-weight: 700; color: var(--primary-700);">
                    <?php echo htmlspecialchars($r['reg_id']); ?>
                    <div style="font-size: 0.75rem; color: var(--text-subtle); font-family: var(--font-body); font-weight: 400; margin-top: 0.25rem;">
                      <?php echo date('M d, Y', strtotime($r['created_at'])); ?>
                    </div>
                  </td>
                  <td style="padding: 1rem; vertical-align: top;">
                    <strong><?php echo htmlspecialchars($r['delegate_name']); ?></strong>
                    <div style="color: var(--text-muted); font-size: 0.82rem;"><?php echo htmlspecialchars($r['designation'] ?? ''); ?>, <?php echo htmlspecialchars($r['institution']); ?></div>
                    <div style="color: var(--primary-600); font-size: 0.82rem;"><a href="mailto:<?php echo htmlspecialchars($r['email']); ?>"><?php echo htmlspecialchars($r['email']); ?></a></div>
                    <div style="color: var(--text-subtle); font-size: 0.8rem;"><?php echo htmlspecialchars($r['phone'] ?? ''); ?></div>
                  </td>
                  <td style="padding: 1rem; vertical-align: top;">
                    <span class="badge-pill" style="background: var(--surface-accent); color: var(--primary-800); font-size: 0.75rem;">
                      <?php echo htmlspecialchars($r['category']); ?>
                    </span>
                    <?php if (!empty($r['paper_id'])): ?>
                      <div style="font-family: var(--font-mono); font-size: 0.8rem; font-weight: 700; color: var(--tech-emerald-700); margin-top: 0.4rem;">
                        Paper: <?php echo htmlspecialchars($r['paper_id']); ?>
                      </div>
                    <?php endif; ?>
                    <div style="font-size: 0.75rem; color: var(--text-subtle); margin-top: 0.25rem;">
                      Mode: <?php echo htmlspecialchars($r['presentation_mode'] ?? 'In-Person'); ?>
                    </div>
                  </td>
                  <td style="padding: 1rem; vertical-align: top;">
                    <div style="font-weight: 800; font-size: 1.05rem; color: var(--text-dark);">
                      <?php echo $r['currency'] === 'INR' ? '₹' : '$'; ?><?php echo number_format($r['amount']); ?>
                    </div>
                    <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.25rem;">
                      UTR: <strong style="font-family: var(--font-mono); color: var(--primary-800);"><?php echo htmlspecialchars($r['transaction_id']); ?></strong>
                    </div>
                    <div style="font-size: 0.75rem; color: var(--text-subtle);">
                      Date: <?php echo htmlspecialchars($r['payment_date'] ?? 'N/A'); ?>
                    </div>
                  </td>
                  <td style="padding: 1rem; vertical-align: top;">
                    <?php if (!empty($r['receipt_file'])): ?>
                      <a href="<?php echo base_url($r['receipt_file']); ?>" target="_blank" class="btn btn-outline btn-sm" style="display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.35rem 0.65rem;">
                        🧾 View Receipt
                      </a>
                    <?php else: ?>
                      <span style="color: var(--text-subtle); font-size: 0.8rem;">No file uploaded</span>
                    <?php endif; ?>
                  </td>
                  <td style="padding: 1rem; vertical-align: top; min-width: 180px;">
                    <form method="POST" action="">
                      <input type="hidden" name="action" value="update_payment">
                      <input type="hidden" name="id" value="<?php echo $r['id']; ?>">
                      
                      <div style="margin-bottom: 0.5rem;">
                        <select name="payment_status" class="form-control" style="width: 100%; font-size: 0.82rem; padding: 0.35rem 0.5rem; font-weight: 600; <?php if ($is_verified) echo 'color: #065f46; background: #ecfdf5;'; elseif ($is_rejected) echo 'color: #991b1b; background: #fee2e2;'; else echo 'color: #92400e; background: #fef3c7;'; ?>">
                          <option value="Pending Verification" <?php if ($r['payment_status'] === 'Pending Verification') echo 'selected'; ?>>⏳ Pending Verification</option>
                          <option value="Verified" <?php if ($r['payment_status'] === 'Verified') echo 'selected'; ?>>✓ Verified &amp; Confirmed</option>
                          <option value="Rejected" <?php if ($r['payment_status'] === 'Rejected') echo 'selected'; ?>>✕ Payment Rejected</option>
                        </select>
                      </div>

                      <button type="submit" class="btn btn-primary btn-sm" style="width: 100%; padding: 0.3rem;">
                        Save Status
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
