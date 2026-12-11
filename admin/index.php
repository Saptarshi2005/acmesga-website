<?php
require_once __DIR__ . '/_layout.php';
require_admin_auth();

$db = get_db_connection();
$total_submissions = (int)$db->query('SELECT COUNT(*) FROM submissions')->fetchColumn();
$total_registrations = (int)$db->query('SELECT COUNT(*) FROM registrations')->fetchColumn();
$unread_inquiries = (int)$db->query("SELECT COUNT(*) FROM inquiries WHERE status = 'Unread'")->fetchColumn();
$active_announcements = (int)$db->query('SELECT COUNT(*) FROM announcements WHERE is_active = 1')->fetchColumn();

$recent_inquiries = $db->query('SELECT * FROM inquiries ORDER BY id DESC LIMIT 5')->fetchAll();

render_admin_header('Admin Overview', 'dashboard');
?>
<main class="container" style="padding-top: 2.25rem;">
  <h1 style="margin: 0 0 0.35rem 0; font-size: 1.75rem;">Conference Secretariat Dashboard</h1>
  <p style="color: var(--text-secondary); margin: 0 0 2rem 0;">Manage inquiries, announcements, and stored conference records.</p>

  <div class="grid-4" style="margin-bottom: 2.5rem;">
    <div class="card">
      <div class="member-role">Submissions Stored</div>
      <div class="highlight-value"><?php echo $total_submissions; ?></div>
      <a href="<?php echo e(base_url('admin/submissions.php')); ?>" style="font-size: 0.84rem;">View Records →</a>
    </div>
    <div class="card">
      <div class="member-role">Registrations Stored</div>
      <div class="highlight-value"><?php echo $total_registrations; ?></div>
      <a href="<?php echo e(base_url('admin/registrations.php')); ?>" style="font-size: 0.84rem;">View Records →</a>
    </div>
    <div class="card">
      <div class="member-role">Unread Inquiries</div>
      <div class="highlight-value"><?php echo $unread_inquiries; ?></div>
      <a href="<?php echo e(base_url('admin/inquiries.php')); ?>" style="font-size: 0.84rem;">Open Inbox →</a>
    </div>
    <div class="card">
      <div class="member-role">Active Announcements</div>
      <div class="highlight-value"><?php echo $active_announcements; ?></div>
      <a href="<?php echo e(base_url('admin/announcements.php')); ?>" style="font-size: 0.84rem;">Manage Ticker →</a>
    </div>
  </div>

  <div class="card">
    <h2 style="margin: 0 0 1rem 0; font-size: 1.2rem;">Recent Secretariat Inquiries</h2>
    <?php if (empty($recent_inquiries)): ?>
      <p style="color: var(--text-secondary); margin: 0;">No contact inquiries submitted yet.</p>
    <?php else: ?>
      <div class="table-scroll-wrap">
        <table class="admin-table">
          <thead>
            <tr><th>Name</th><th>Email</th><th>Subject</th><th>Status</th><th>Received</th></tr>
          </thead>
          <tbody>
            <?php foreach ($recent_inquiries as $row): ?>
              <tr>
                <td><?php echo e($row['name']); ?></td>
                <td><?php echo e($row['email']); ?></td>
                <td><?php echo e($row['subject']); ?></td>
                <td><span class="track-badge"><?php echo e($row['status']); ?></span></td>
                <td><?php echo e($row['created_at']); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</main>
<?php render_admin_footer(); ?>
