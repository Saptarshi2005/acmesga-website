<?php
require_once __DIR__ . '/../includes/db.php';

if (!is_admin_logged_in()) {
    header('Location: ' . base_url('admin/login.php'));
    exit;
}

$db = get_db_connection();
$notice = '';

// Add announcement
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_announcement') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $link_url = trim($_POST['link_url'] ?? '');
    $type = trim($_POST['type'] ?? 'news');
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    if ($title !== '') {
        $stmt = $db->prepare("INSERT INTO announcements (title, content, link_url, type, is_active) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$title, $content, $link_url, $type, $is_active]);
        $notice = "Announcement '$title' posted successfully.";
    }
}

// Toggle or Delete
if (isset($_GET['action'])) {
    $id = intval($_GET['id'] ?? 0);
    if ($_GET['action'] === 'toggle' && $id > 0) {
        $db->query("UPDATE announcements SET is_active = CASE WHEN is_active = 1 THEN 0 ELSE 1 END WHERE id = $id");
        $notice = "Announcement visibility toggled.";
    } elseif ($_GET['action'] === 'delete' && $id > 0) {
        $db->query("DELETE FROM announcements WHERE id = $id");
        $notice = "Announcement deleted.";
    }
}

$announcements = $db->query("SELECT * FROM announcements ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Announcements Ticker Manager | ACMESGA 2K27 Admin</title>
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
        <span class="badge-pill" style="background: rgba(255,255,255,0.12); color: #ffffff;">Announcements</span>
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
      <a href="<?php echo base_url('admin/inquiries.php'); ?>" class="nav-link">Inquiries</a>
      <a href="<?php echo base_url('admin/announcements.php'); ?>" class="nav-link active">Announcements Ticker</a>
    </div>
  </nav>

  <main class="container" style="padding-top: 2rem; padding-bottom: 4rem;">
    <div style="margin-bottom: 1.5rem;">
      <h1 style="font-size: 1.85rem; color: var(--primary-900); margin-bottom: 0.25rem;">Live Broadcasts &amp; Announcements</h1>
      <p style="color: var(--text-muted); font-size: 0.95rem;">Manage the scrolling notices and alerts displayed on the conference homepage.</p>
    </div>

    <?php if ($notice): ?>
      <div style="padding: 1rem 1.25rem; background: #ecfdf5; border-left: 4px solid var(--tech-emerald-600); color: #065f46; border-radius: var(--radius-sm); margin-bottom: 1.5rem; font-weight: 500;">
        ✓ <?php echo htmlspecialchars($notice); ?>
      </div>
    <?php endif; ?>

    <div class="grid-2col" style="gap: 2rem; align-items: start;">
      <!-- Add New Announcement -->
      <div class="card" style="padding: 1.5rem;">
        <h2 style="font-size: 1.25rem; margin-bottom: 1rem; color: var(--primary-900);">Post New Announcement</h2>
        <form method="POST" action="">
          <input type="hidden" name="action" value="add_announcement">

          <div class="form-group" style="margin-bottom: 1rem;">
            <label class="form-label" style="font-size: 0.85rem; font-weight: 700;">Headline / Title *</label>
            <input type="text" name="title" required placeholder="e.g. Call for Papers portal is now accepting submissions" class="form-control" style="width: 100%; padding: 0.6rem; border: 1px solid var(--surface-border); border-radius: var(--radius-sm);">
          </div>

          <div class="form-group" style="margin-bottom: 1rem;">
            <label class="form-label" style="font-size: 0.85rem; font-weight: 700;">Detail Description (Optional)</label>
            <textarea name="content" rows="3" placeholder="Additional details..." class="form-control" style="width: 100%; padding: 0.6rem; border: 1px solid var(--surface-border); border-radius: var(--radius-sm);"></textarea>
          </div>

          <div class="form-group" style="margin-bottom: 1rem;">
            <label class="form-label" style="font-size: 0.85rem; font-weight: 700;">Category / Type</label>
            <select name="type" class="form-control" style="width: 100%; padding: 0.6rem; border: 1px solid var(--surface-border); border-radius: var(--radius-sm);">
              <option value="news">General News (Blue)</option>
              <option value="urgent">Urgent / Alert (Red)</option>
              <option value="deadline">Deadline Reminder (Gold)</option>
              <option value="update">Editorial Update (Green)</option>
            </select>
          </div>

          <div class="form-group" style="margin-bottom: 1rem;">
            <label class="form-label" style="font-size: 0.85rem; font-weight: 700;">Target Link (Optional)</label>
            <input type="text" name="link_url" placeholder="e.g. call-for-papers.php" class="form-control" style="width: 100%; padding: 0.6rem; border: 1px solid var(--surface-border); border-radius: var(--radius-sm);">
          </div>

          <div class="form-group" style="margin-bottom: 1.25rem;">
            <label style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.9rem; cursor: pointer;">
              <input type="checkbox" name="is_active" value="1" checked>
              <strong>Publish Immediately to Homepage Ticker</strong>
            </label>
          </div>

          <button type="submit" class="btn btn-primary" style="width: 100%;">Post Announcement</button>
        </form>
      </div>

      <!-- Current Announcements List -->
      <div class="card" style="padding: 1.5rem;">
        <h2 style="font-size: 1.25rem; margin-bottom: 1rem; color: var(--primary-900);">Active &amp; Archived Ticker Notices</h2>
        <?php if (empty($announcements)): ?>
          <p style="color: var(--text-subtle);">No announcements created yet.</p>
        <?php else: ?>
          <div style="display: flex; flex-direction: column; gap: 1rem;">
            <?php foreach ($announcements as $a): ?>
              <div style="border: 1px solid var(--surface-border); border-radius: var(--radius-sm); padding: 1rem; background: <?php echo $a['is_active'] ? '#ffffff' : '#f8fafc'; ?>; opacity: <?php echo $a['is_active'] ? '1' : '0.65'; ?>;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 0.5rem;">
                  <div>
                    <span class="badge-pill" style="font-size: 0.72rem; text-transform: uppercase;">
                      <?php echo htmlspecialchars($a['type']); ?>
                    </span>
                    <strong style="display: block; margin-top: 0.35rem; color: var(--text-dark);"><?php echo htmlspecialchars($a['title']); ?></strong>
                  </div>
                  <span class="badge-pill" style="background: <?php echo $a['is_active'] ? '#d1fae5' : '#e2e8f0'; ?>; color: <?php echo $a['is_active'] ? '#065f46' : '#64748b'; ?>; font-size: 0.72rem;">
                    <?php echo $a['is_active'] ? 'Active' : 'Hidden'; ?>
                  </span>
                </div>
                <?php if (!empty($a['content'])): ?>
                  <p style="font-size: 0.85rem; color: var(--text-muted); margin: 0.4rem 0 0.6rem 0;"><?php echo htmlspecialchars($a['content']); ?></p>
                <?php endif; ?>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 0.75rem; font-size: 0.8rem; border-top: 1px solid var(--surface-border); padding-top: 0.5rem;">
                  <span style="color: var(--text-subtle);"><?php echo date('M d, Y', strtotime($a['created_at'])); ?></span>
                  <div style="display: flex; gap: 0.75rem;">
                    <a href="?action=toggle&id=<?php echo $a['id']; ?>" style="color: var(--primary-600); font-weight: 600;">
                      <?php echo $a['is_active'] ? 'Hide' : 'Unhide'; ?>
                    </a>
                    <a href="?action=delete&id=<?php echo $a['id']; ?>" onclick="return confirm('Are you sure you want to delete this announcement?');" style="color: #dc2626; font-weight: 600;">
                      Delete
                    </a>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </main>
</body>
</html>
