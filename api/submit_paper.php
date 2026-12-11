<?php
/**
 * API Endpoint: Legacy/Internal Submission Handler
 * Official ACMESGA 2027 paper submissions are handled exclusively via Microsoft CMT.
 */
require_once __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . base_url('submit.php'));
    exit;
}

set_flash('warning', 'Official ACMESGA 2027 paper submissions are accepted only through Microsoft CMT (Track ID: ACMESGA2027).');
header('Location: ' . base_url('submit.php'));
exit;
