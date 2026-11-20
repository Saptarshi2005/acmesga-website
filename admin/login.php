<?php
require_once __DIR__ . '/../includes/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($password)) {
        $db = get_db_connection();
        $stmt = $db->prepare("SELECT * FROM users WHERE username = :u LIMIT 1");
        $stmt->execute([':u' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['admin_user_id'] = $user['id'];
            $_SESSION['admin_username'] = $user['username'];
            $_SESSION['admin_name'] = $user['full_name'];
            header('Location: ' . base_url('admin/index.php'));
            exit;
        } else {
            $error = 'Invalid username or password. Default is admin / password123';
        }
    } else {
        $error = 'Please enter both username and password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login | ACMESGA 2K27 Secretariat</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Plus+Jakarta+Sans:wght@700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo asset_url('css/style.css'); ?>">
  <link rel="stylesheet" href="<?php echo asset_url('css/components.css'); ?>">
</head>
<body style="background: var(--surface-bg); display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 1.5rem;">
  <div class="card" style="max-width: 440px; width: 100%; border-top: 4px solid var(--primary-800); box-shadow: var(--shadow-xl); padding: 2.5rem;">
    <div style="text-align: center; margin-bottom: 2rem;">
      <img src="<?php echo asset_url('images/logo-jisce.png'); ?>" alt="JIS College of Engineering" style="height: 48px; width: auto; margin: 0 auto 1rem auto; display: block;">
      <h1 style="font-size: 1.45rem; color: var(--primary-900); margin-bottom: 0.25rem;">Conference Admin Portal</h1>
      <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0;">ACMESGA 2K27 Executive Secretariat</p>
    </div>

    <?php if (!empty($error)): ?>
      <div class="callout-box callout-warning" style="margin-bottom: 1.5rem; padding: 0.85rem;">
        <?php echo htmlspecialchars($error); ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo base_url('admin/login.php'); ?>">
      <div class="form-group" style="margin-bottom: 1.25rem;">
        <label for="username">Admin Username</label>
        <input type="text" id="username" name="username" class="form-input" value="admin" required autofocus>
      </div>

      <div class="form-group" style="margin-bottom: 1.5rem;">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" class="form-input" placeholder="Enter password (default: password123)" required>
      </div>

      <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.85rem;">
        Sign In to Conference Console →
      </button>
    </form>

    <div style="margin-top: 1.75rem; text-align: center; border-top: 1px solid var(--surface-border); padding-top: 1.25rem; font-size: 0.82rem; color: var(--text-subtle);">
      <span>Default Test Credentials: <strong>admin</strong> / <strong>password123</strong></span><br>
      <a href="<?php echo base_url('index.php'); ?>" style="color: var(--primary-600); font-weight: 600; display: inline-block; margin-top: 0.5rem;">← Return to Main Website</a>
    </div>
  </div>
</body>
</html>
