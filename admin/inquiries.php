<?php
require_once __DIR__ . '/_layout.php';
require_admin_auth();

$db = get_db_connection();
$notice = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_status') {
    if (!verify_csrf()) {
        $error = 'Invalid security token.';
    } else {
        $inqId = intval($_POST['id'] ?? 0);
        $newStatus = sanitize_plain($_POST['status'] ?? '', 30);
        $allowed = ['Unread', 'Read', 'Replied', 'Archived'];
        if ($inqId > 0 && in_array($newStatus, $allowed, true)) {
            $stmt = $db->prepare('UPDATE inquiries SET status = ? WHERE id = ?');
            $stmt->execute([$newStatus, $inqId]);
            $notice = "Inquiry #$inqId marked as '$newStatus'.";
        }
    }
}

$inquiries = $db->query('SELECT * FROM inquiries ORDER BY id DESC')->fetchAll();

render_admin_header('Inquiries', 'inquiries');
?>
<main class="container" style="padding-top: 2rem;">
  <h1 style="margin: 0 0 0.35rem 0; font-size: 1.65rem;">Secretariat Contact Inquiries</h1>
  <p style="color: var(--text-secondary); margin: 0 0 1.5rem 0;">Messages received via the website Contact Secretariat forms.</p>

  <?php if ($notice): ?><div class="flash-banner flash-success"><?php echo e($notice); ?></div><?php endif; ?>
  <?php if ($error): ?><div class="flash-banner flash-warning"><?php echo e($error); ?></div><?php endif; ?>

  <div style="display: flex; flex-direction: column; gap: 1rem;">
    <?php if (empty($inquiries)): ?>
      <div class="card" style="text-align: center; color: var(--text-secondary);">No contact inquiries recorded yet.</div>
    <?php else: foreach ($inquiries as $inq): ?>
      <article class="card">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 0.75rem; margin-bottom: 0.75rem;">
          <div>
            <strong style="font-size: 1.05rem;"><?php echo e($inq['subject']); ?></strong>
            <div style="font-size: 0.85rem; color: var(--text-secondary);">
              From: <strong><?php echo e($inq['name']); ?></strong> (&lt;<a href="mailto:<?php echo e($inq['email']); ?>"><?php echo e($inq['email']); ?></a>&gt;)
            </div>
          </div>
          <div style="display: flex; align-items: center; gap: 0.65rem;">
            <span class="track-badge"><?php echo e($inq['status']); ?></span>
            <span style="font-size: 0.8rem; color: var(--text-muted);"><?php echo e($inq['created_at']); ?></span>
          </div>
        </div>
        <p style="background: var(--bg-primary); padding: 0.9rem; border-radius: var(--radius-sm); white-space: pre-wrap; margin: 0 0 1rem 0; color: var(--text-secondary);"><?php echo e($inq['message']); ?></p>
        <form method="POST" style="display: flex; gap: 0.5rem; justify-content: flex-end; flex-wrap: wrap;">
          <?php echo csrf_field(); ?>
          <input type="hidden" name="action" value="update_status">
          <input type="hidden" name="id" value="<?php echo (int)$inq['id']; ?>">
          <button type="submit" name="status" value="Read" class="btn btn-outline btn-sm">Mark Read</button>
          <button type="submit" name="status" value="Replied" class="btn btn-outline btn-sm">Mark Replied</button>
          <button type="submit" name="status" value="Archived" class="btn btn-outline btn-sm">Archive</button>
        </form>
      </article>
    <?php endforeach; endif; ?>
  </div>
</main>
<?php render_admin_footer(); ?>
