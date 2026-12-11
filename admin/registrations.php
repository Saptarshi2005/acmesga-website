<?php
require_once __DIR__ . '/_layout.php';
require_admin_auth();

$db = get_db_connection();
$notice = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_payment') {
    if (!verify_csrf()) {
        $error = 'Invalid security token.';
    } else {
        $regId = intval($_POST['id'] ?? 0);
        $status = sanitize_plain($_POST['status'] ?? '', 50);
        $allowed = ['Pending Verification', 'Verified', 'Rejected'];
        if ($regId > 0 && in_array($status, $allowed, true)) {
            $stmt = $db->prepare('UPDATE registrations SET status = ? WHERE id = ?');
            $stmt->execute([$status, $regId]);
            $notice = "Registration #$regId updated to $status.";
        }
    }
}

$q = sanitize_plain($_GET['q'] ?? '', 100);
$sql = 'SELECT * FROM registrations WHERE 1=1';
$params = [];
if ($q !== '') {
    $sql .= ' AND (reg_code LIKE ? OR delegate_name LIKE ? OR email LIKE ? OR transaction_utr LIKE ? OR submission_code LIKE ?)';
    $like = '%' . $q . '%';
    $params = [$like, $like, $like, $like, $like];
}
$sql .= ' ORDER BY id DESC';
$stmt = $db->prepare($sql);
$stmt->execute($params);
$registrations = $stmt->fetchAll();

render_admin_header('Registrations', 'registrations');
?>
<main class="container" style="padding-top: 2rem;">
  <h1 style="margin: 0 0 0.35rem 0; font-size: 1.65rem;">Delegate Registrations</h1>
  <p style="color: var(--text-secondary); margin: 0 0 1.5rem 0;">Manage stored delegate registration and verification records.</p>

  <?php if ($notice): ?><div class="flash-banner flash-success"><?php echo e($notice); ?></div><?php endif; ?>
  <?php if ($error): ?><div class="flash-banner flash-warning"><?php echo e($error); ?></div><?php endif; ?>

  <form method="GET" style="display: flex; gap: 0.75rem; margin-bottom: 1.5rem; flex-wrap: wrap;">
    <input type="search" name="q" value="<?php echo e($q); ?>" class="form-input" placeholder="Search by code, name, email, or UTR..." style="max-width: 420px;">
    <button type="submit" class="btn btn-primary btn-sm">Search</button>
  </form>

  <div class="table-scroll-wrap">
    <table class="admin-table">
      <thead>
        <tr><th>Reg Code</th><th>Delegate</th><th>Category</th><th>Amount</th><th>Status</th><th>Action</th></tr>
      </thead>
      <tbody>
        <?php if (empty($registrations)): ?>
          <tr><td colspan="6" style="text-align: center; color: var(--text-secondary);">No registration records stored.</td></tr>
        <?php else: foreach ($registrations as $r): ?>
          <tr>
            <td><code><?php echo e($r['reg_code']); ?></code></td>
            <td><strong><?php echo e($r['delegate_name']); ?></strong><br><span style="color: var(--text-secondary); font-size: 0.8rem;"><?php echo e($r['email']); ?></span></td>
            <td><?php echo e($r['category']); ?></td>
            <td><?php echo e($r['currency'] . ' ' . $r['amount']); ?></td>
            <td><span class="track-badge"><?php echo e($r['status']); ?></span></td>
            <td>
              <form method="POST" style="display: flex; gap: 0.4rem;">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="update_payment">
                <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
                <select name="status" class="form-select" style="padding: 0.35rem; font-size: 0.8rem;">
                  <?php foreach (['Pending Verification', 'Verified', 'Rejected'] as $st): ?>
                    <option value="<?php echo e($st); ?>" <?php echo $r['status'] === $st ? 'selected' : ''; ?>><?php echo e($st); ?></option>
                  <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-outline btn-sm">Update</button>
              </form>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</main>
<?php render_admin_footer(); ?>
