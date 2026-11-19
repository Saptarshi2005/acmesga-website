<?php
require_once __DIR__ . '/../includes/db.php';
admin_logout();
header('Location: ' . base_url('admin/login.php'));
exit;
