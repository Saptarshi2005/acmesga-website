<?php
/**
 * API Endpoint: Registration Handler
 * Payment portal and bank details are awaiting institutional confirmation;
 * redirects safely without accepting unconfirmed payment submissions.
 */
require_once __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . base_url('register.php'));
    exit;
}

set_flash('warning', 'Official payment instructions and registration portal URL are awaiting institutional confirmation. Contact ' . CONF_EMAIL . ' for details.');
header('Location: ' . base_url('register.php'));
exit;
