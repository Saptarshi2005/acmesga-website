<?php
require_once __DIR__ . '/../includes/db.php';

if (is_admin_logged_in()) {
    header('Location: ' . base_url('admin/index.php'));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Security validation failed. Please refresh and try again.';
    } elseif (!check_rate_limit('admin_login', 8, 300)) {
        $error = 'Too many login attempts. Please wait 5 minutes before trying again.';
    } else {
        $username = sanitize_plain($_POST['username'] ?? '', 60);
        $password = $_POST['password'] ?? '';

        if ($username !== '' && $password !== '') {
            $db = get_db_connection();
            $stmt = $db->prepare('SELECT id, username, password, full_name, role FROM users WHERE username = :u LIMIT 1');
            $stmt->execute([':u' => $username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['admin_user_id'] = $user['id'];
                $_SESSION['admin_username'] = $user['username'];
                $_SESSION['admin_name'] = $user['full_name'];
                $_SESSION['admin_role'] = $user['role'];
                header('Location: ' . base_url('admin/index.php'));
                exit;
            }
            $error = 'Invalid credentials.';
        } else {
            $error = 'Please enter both username and password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title>Secretariat Login | ACMESGA 2027</title>
  <link rel="stylesheet" href="<?php echo e(asset_url('css/theme.css')); ?>">
</head>
<body style="display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 1.5rem;">
  <div class="card" style="max-width: 430px; width: 100%; border-top: 4px solid var(--accent-primary); padding: 2.25rem;">
    <div style="text-align: center; margin-bottom: 1.75rem;">
      <span class="brand-badge" style="width: 56px; height: 56px; margin: 0 auto 1rem auto;">
        <img src="<?php echo e(asset_url('logos/jisce-crest.png')); ?>" alt="JIS College of Engineering">
      </span>
      <h1 style="font-size: 1.4rem; margin: 0 0 0.25rem 0;">ACMESGA 2027 Secretariat</h1>
      <p style="font-size: 0.86rem; color: var(--text-secondary); margin: 0;">Authorized Administrator Sign In</p>
    </div>

    <?php if ($error !== ''): ?>
      <div class="flash-banner flash-warning" role="alert"><?php echo e($error); ?></div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(base_url('admin/login.php')); ?>">
      <?php echo csrf_field(); ?>
      <div class="form-group">
        <label for="username" class="form-label">Username</label>
        <input id="username" name="username" type="text" class="form-input" required autocomplete="username" autofocus>
      </div>
      <div class="form-group" style="margin-bottom: 1.5rem;">
        <label for="password" class="form-label">Password</label>
        <input id="password" name="password" type="password" class="form-input" required autocomplete="current-password">
      </div>
      <button type="submit" class="btn btn-primary" style="width: 100%;">Sign In →</button>
    </form>

    <div style="margin-top: 1.5rem; text-align: center; font-size: 0.82rem;">
      <a href="<?php echo e(base_url('index.php')); ?>">← Return to Conference Website</a>
    </div>
  </div>
</body>
</html>
