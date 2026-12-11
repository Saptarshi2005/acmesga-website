<?php
require_once __DIR__ . '/_layout.php';
require_admin_auth();

$db = get_db_connection();
$notice = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Invalid security token.';
    } else {
        $action = $_POST['action'] ?? '';
        if ($action === 'add') {
            $title = sanitize_plain($_POST['title'] ?? '', 255);
            $badge = sanitize_plain($_POST['badge'] ?? 'Notice', 50);
            $type = sanitize_plain($_POST['type'] ?? 'primary', 30);
            $content = sanitize_plain($_POST['content'] ?? '', 1000);
            $isActive = isset($_POST['is_active']) ? 1 : 0;
            if ($title !== '' && $content !== '') {
                $stmt = $db->prepare('INSERT INTO announcements (title, badge, type, content, is_active) VALUES (?, ?, ?, ?, ?)');
                $stmt->execute([$title, $badge ?: 'Notice', $type, $content, $isActive]);
                $notice = "Announcement added.";
            } else {
                $error = 'Title and content are required.';
            }
        } elseif ($action === 'toggle') {
            $id = intval($_POST['id'] ?? 0);
            if ($id > 0) {
                $stmt = $db->prepare('UPDATE announcements SET is_active = CASE WHEN is_active = 1 THEN 0 ELSE 1 END WHERE id = ?');
                $stmt->execute([$id]);
                $notice = 'Announcement visibility updated.';
            }
        } elseif ($action === 'delete') {
            $id = intval($_POST['id'] ?? 0);
            if ($id > 0) {
                $stmt = $db->prepare('DELETE FROM announcements WHERE id = ?');
                $stmt->execute([$id]);
                $notice = 'Announcement removed.';
            }
        }
    }
}

$announcements = $db->query('SELECT * FROM announcements ORDER BY id DESC')->fetchAll();

render_admin_header('Announcements', 'announcements');
?>
<main class="container" style="padding-top: 2rem;">
  <h1 style="margin: 0 0 0.35rem 0; font-size: 1.65rem;">Announcements Manager</h1>
  <p style="color: var(--text-secondary); margin: 0 0 1.5rem 0;">Manage official secretariat notices stored in SQLite/MySQL.</p>

  <?php if ($notice): ?><div class="flash-banner flash-success"><?php echo e($notice); ?></div><?php endif; ?>
  <?php if ($error): ?><div class="flash-banner flash-warning"><?php echo e($error); ?></div><?php endif; ?>

  <div class="grid-2" style="align-items: start;">
    <div class="card">
      <h2 style="margin: 0 0 1rem 0; font-size: 1.2rem;">Create Announcement</h2>
      <form method="POST">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="action" value="add">
        <div class="form-group">
          <label for="ann-title" class="form-label">Title *</label>
          <input id="ann-title" name="title" type="text" class="form-input" required maxlength="255">
        </div>
        <div class="form-group">
          <label for="ann-badge" class="form-label">Badge Label *</label>
          <input id="ann-badge" name="badge" type="text" class="form-input" value="Official" required maxlength="50">
        </div>
        <div class="form-group">
          <label for="ann-type" class="form-label">Type</label>
          <select id="ann-type" name="type" class="form-select">
            <option value="primary">Primary</option>
            <option value="info">Info</option>
            <option value="success">Confirmed</option>
          </select>
        </div>
        <div class="form-group">
          <label for="ann-content" class="form-label">Content *</label>
          <textarea id="ann-content" name="content" rows="3" class="form-textarea" required maxlength="1000"></textarea>
        </div>
        <label style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem; font-size: 0.88rem;">
          <input type="checkbox" name="is_active" checked> Publish immediately
        </label>
        <button type="submit" class="btn btn-primary">Save Announcement</button>
      </form>
    </div>

    <div style="display: flex; flex-direction: column; gap: 1rem;">
      <?php foreach ($announcements as $ann): ?>
        <div class="card">
          <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
            <span class="track-badge"><?php echo e($ann['badge']); ?></span>
            <span style="font-size: 0.8rem; color: var(--text-muted);"><?php echo $ann['is_active'] ? 'Active' : 'Hidden'; ?></span>
          </div>
          <h3 style="margin: 0 0 0.35rem 0; font-size: 1.05rem;"><?php echo e($ann['title']); ?></h3>
          <p style="margin: 0 0 0.85rem 0; font-size: 0.88rem; color: var(--text-secondary);"><?php echo e($ann['content']); ?></p>
          <div style="display: flex; gap: 0.5rem;">
            <form method="POST">
              <?php echo csrf_field(); ?>
              <input type="hidden" name="action" value="toggle">
              <input type="hidden" name="id" value="<?php echo (int)$ann['id']; ?>">
              <button type="submit" class="btn btn-outline btn-sm"><?php echo $ann['is_active'] ? 'Hide' : 'Show'; ?></button>
            </form>
            <form method="POST">
              <?php echo csrf_field(); ?>
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?php echo (int)$ann['id']; ?>">
              <button type="submit" class="btn btn-outline btn-sm">Delete</button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</main>
<?php render_admin_footer(); ?>
