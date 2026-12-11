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
        $subId = intval($_POST['id'] ?? 0);
        $status = sanitize_plain($_POST['status'] ?? '', 50);
        $comments = sanitize_plain($_POST['reviewer_comments'] ?? '', 2000);
        $allowed = ['Under Review', 'Revision Required', 'Accepted', 'Rejected'];
        if ($subId > 0 && in_array($status, $allowed, true)) {
            $stmt = $db->prepare('UPDATE submissions SET status = ?, reviewer_comments = ? WHERE id = ?');
            $stmt->execute([$status, $comments, $subId]);
            $notice = "Updated submission #$subId status to $status.";
        }
    }
}

$q = sanitize_plain($_GET['q'] ?? '', 100);
$sql = 'SELECT * FROM submissions WHERE 1=1';
$params = [];
if ($q !== '') {
    $sql .= ' AND (submission_code LIKE ? OR title LIKE ? OR primary_author LIKE ? OR email LIKE ? OR track_name LIKE ?)';
    $like = '%' . $q . '%';
    $params = [$like, $like, $like, $like, $like];
}
$sql .= ' ORDER BY id DESC';
$stmt = $db->prepare($sql);
$stmt->execute($params);
$submissions = $stmt->fetchAll();

render_admin_header('Submissions', 'submissions');
?>
<main class="container" style="padding-top: 2rem;">
  <h1 style="margin: 0 0 0.35rem 0; font-size: 1.65rem;">Paper Submission Records</h1>
  <p style="color: var(--text-secondary); margin: 0 0 1.5rem 0;">Primary 2027 manuscript intake is managed on Microsoft CMT; stored institutional records appear below.</p>

  <?php if ($notice): ?><div class="flash-banner flash-success"><?php echo e($notice); ?></div><?php endif; ?>
  <?php if ($error): ?><div class="flash-banner flash-warning"><?php echo e($error); ?></div><?php endif; ?>

  <form method="GET" style="display: flex; gap: 0.75rem; margin-bottom: 1.5rem; flex-wrap: wrap;">
    <input type="search" name="q" value="<?php echo e($q); ?>" class="form-input" placeholder="Search by code, title, author, email, or track..." style="max-width: 420px;">
    <button type="submit" class="btn btn-primary btn-sm">Search</button>
  </form>

  <div class="table-scroll-wrap">
    <table class="admin-table">
      <thead>
        <tr><th>Code</th><th>Title &amp; Track</th><th>Author</th><th>Status</th><th>Update</th></tr>
      </thead>
      <tbody>
        <?php if (empty($submissions)): ?>
          <tr><td colspan="5" style="text-align: center; color: var(--text-secondary);">No submission records stored.</td></tr>
        <?php else: foreach ($submissions as $s): ?>
          <tr>
            <td><code><?php echo e($s['submission_code']); ?></code></td>
            <td><strong><?php echo e($s['title']); ?></strong><br><span style="color: var(--text-secondary); font-size: 0.8rem;"><?php echo e($s['track_id'] . ' — ' . $s['track_name']); ?></span></td>
            <td><?php echo e($s['primary_author']); ?><br><span style="color: var(--text-secondary); font-size: 0.8rem;"><?php echo e($s['email']); ?></span></td>
            <td><span class="track-badge"><?php echo e($s['status']); ?></span></td>
            <td>
              <form method="POST" style="display: flex; flex-direction: column; gap: 0.4rem;">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="update_status">
                <input type="hidden" name="id" value="<?php echo (int)$s['id']; ?>">
                <select name="status" class="form-select" style="padding: 0.35rem; font-size: 0.8rem;">
                  <?php foreach (['Under Review', 'Revision Required', 'Accepted', 'Rejected'] as $st): ?>
                    <option value="<?php echo e($st); ?>" <?php echo $s['status'] === $st ? 'selected' : ''; ?>><?php echo e($st); ?></option>
                  <?php endforeach; ?>
                </select>
                <input type="text" name="reviewer_comments" value="<?php echo e($s['reviewer_comments'] ?? ''); ?>" placeholder="Notes" class="form-input" style="padding: 0.35rem; font-size: 0.8rem;">
                <button type="submit" class="btn btn-outline btn-sm">Save</button>
              </form>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</main>
<?php render_admin_footer(); ?>
