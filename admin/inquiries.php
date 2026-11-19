<?php
require_once __DIR__ . '/../includes/db.php';

if (!is_admin_logged_in()) {
    header('Location: ' . base_url('admin/login.php'));
    exit;
}

$db = get_db_connection();
$notice = '';

// Handle status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $inq_id = intval($_POST['id'] ?? 0);
    $new_status = trim($_POST['status'] ?? '');

    $allowed = ['Unread', 'Read', 'Replied', 'Archived'];
    if ($inq_id > 0 && in_array($new_status, $allowed, true)) {
        $stmt = $db->prepare("UPDATE inquiries SET status = ? WHERE id = ?");
        $stmt->execute([$new_status, $inq_id]);
        $notice = "Inquiry #$inq_id marked as '$new_status'.";
    }
}

$inquiries = $db->query("SELECT * FROM inquiries ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inquiries &amp; Messages | ACMESGA 2K27 Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo asset_url('css/style.css'); ?>">
  <link rel="stylesheet" href="<?php echo asset_url('css/components.css'); ?>">
</head>
<body style="background: var(--surface-bg);">
  <!-- Topbar -->
  <header style="background: var(--primary-900); color: #ffffff; padding: 0.85rem 0; border-bottom: 2px solid var(--accent-gold-500);">
    <div class="container" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
      <div style="display: flex; align-items: center; gap: 1rem;">
        <span style="font-family: var(--font-heading); font-size: 1.25rem; font-weight: 900; color: #ffffff;">
          ACMESGA <span style="color: var(--accent-gold-400);">2K27</span> Admin
        </span>
        <span class="badge-pill" style="background: rgba(255,255,255,0.12); color: #ffffff;">Inquiries</span>
      </div>
      <div style="display: flex; align-items: center; gap: 1.25rem; font-size: 0.9rem;">
        <span>Logged in as: <strong><?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?></strong></span>
        <a href="<?php echo base_url('index.php'); ?>" target="_blank" style="color: #cbd5e1;">View Live Website ↗</a>
        <a href="<?php echo base_url('admin/logout.php'); ?>" class="btn btn-outline-white btn-sm" style="padding: 0.35rem 0.8rem;">Logout</a>
      </div>
    </div>
  </header>

  <!-- Nav -->
  <nav style="background: #ffffff; border-bottom: 1px solid var(--surface-border); box-shadow: var(--shadow-sm); padding: 0.5rem 0;">
    <div class="container" style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
      <a href="<?php echo base_url('admin/index.php'); ?>" class="nav-link">Dashboard Overview</a>
      <a href="<?php echo base_url('admin/submissions.php'); ?>" class="nav-link">Submissions</a>
      <a href="<?php echo base_url('admin/registrations.php'); ?>" class="nav-link">Registrations</a>
      <a href="<?php echo base_url('admin/inquiries.php'); ?>" class="nav-link active">Inquiries</a>
      <a href="<?php echo base_url('admin/announcements.php'); ?>" class="nav-link">Announcements Ticker</a>
    </div>
  </nav>

  <main class="container" style="padding-top: 2rem; padding-bottom: 4rem;">
    <div style="margin-bottom: 1.5rem;">
      <h1 style="font-size: 1.85rem; color: var(--primary-900); margin-bottom: 0.25rem;">Contact Messages &amp; Inquiries</h1>
      <p style="color: var(--text-muted); font-size: 0.95rem;">Messages received via the official conference Contact &amp; Secretarial desk.</p>
    </div>

    <?php if ($notice): ?>
      <div style="padding: 1rem 1.25rem; background: #ecfdf5; border-left: 4px solid var(--tech-emerald-600); color: #065f46; border-radius: var(--radius-sm); margin-bottom: 1.5rem; font-weight: 500;">
        ✓ <?php echo htmlspecialchars($notice); ?>
      </div>
    <?php endif; ?>

    <div style="display: flex; flex-direction: column; gap: 1rem;">
      <?php if (empty($inquiries)): ?>
        <div class="card" style="text-align: center; padding: 3rem; color: var(--text-subtle);">
          No contact inquiries recorded yet.
        </div>
      <?php else: ?>
        <?php foreach ($inquiries as $inq): ?>
          <div class="card" style="padding: 1.25rem; border-left: 4px solid <?php echo ($inq['status'] === 'Unread' ? 'var(--primary-600)' : '#94a3b8'); ?>;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 0.75rem; margin-bottom: 0.75rem;">
              <div>
                <strong style="font-size: 1.05rem; color: var(--text-dark);"><?php echo htmlspecialchars($inq['subject'] ?: 'No Subject'); ?></strong>
                <div style="font-size: 0.85rem; color: var(--text-muted); margin-top: 0.2rem;">
                  From: <strong><?php echo htmlspecialchars($inq['name']); ?></strong> (&lt;<a href="mailto:<?php echo htmlspecialchars($inq['email']); ?>"><?php echo htmlspecialchars($inq['email']); ?></a>&gt;)
                  <?php if (!empty($inq['phone'])): ?> | Tel: <?php echo htmlspecialchars($inq['phone']); ?><?php endif; ?>
                </div>
              </div>
              <div style="display: flex; align-items: center; gap: 0.75rem;">
                <span class="badge-pill" style="background: <?php echo ($inq['status'] === 'Unread' ? '#dbeafe' : '#f1f5f9'); ?>; color: <?php echo ($inq['status'] === 'Unread' ? '#1e40af' : '#475569'); ?>; font-weight: 700;">
                  <?php echo htmlspecialchars($inq['status']); ?>
                </span>
                <span style="font-size: 0.8rem; color: var(--text-subtle);">
                  <?php echo date('M d, Y H:i', strtotime($inq['created_at'])); ?>
                </span>
              </div>
            </div>

            <div style="background: var(--surface-card); padding: 1rem; border-radius: var(--radius-sm); font-size: 0.92rem; color: var(--text-body); line-height: 1.6; white-space: pre-wrap; margin-bottom: 1rem;">
              <?php echo htmlspecialchars($inq['message']); ?>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 0.5rem; align-items: center;">
              <form method="POST" action="" style="display: inline-flex; gap: 0.5rem;">
                <input type="hidden" name="action" value="update_status">
                <input type="hidden" name="id" value="<?php echo $inq['id']; ?>">
                
                <?php if ($inq['status'] === 'Unread'): ?>
                  <button type="submit" name="status" value="Read" class="btn btn-outline btn-sm">Mark Read</button>
                <?php endif; ?>
                <?php if ($inq['status'] !== 'Replied'): ?>
                  <a href="mailto:<?php echo htmlspecialchars($inq['email']); ?>?subject=Re: <?php echo urlencode($inq['subject'] ?? 'ACMESGA 2K27 Inquiry'); ?>" class="btn btn-primary btn-sm">Reply by Email ✉</a>
                  <button type="submit" name="status" value="Replied" class="btn btn-outline btn-sm">Mark Replied</button>
                <?php endif; ?>
                <?php if ($inq['status'] !== 'Archived'): ?>
                  <button type="submit" name="status" value="Archived" class="btn btn-outline btn-sm" style="color: var(--text-subtle);">Archive</button>
                <?php endif; ?>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>
