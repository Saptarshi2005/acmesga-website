<?php
require_once __DIR__ . '/_layout.php';
require_admin_auth();

$db = get_db_connection();
$type = $_GET['type'] ?? 'submissions';

if ($type === 'submissions') {
    $filename = 'ACMESGA_2027_Submissions_' . date('Y-m-d_His') . '.csv';
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');

    $out = fopen('php://output', 'w');
    fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
    fputcsv($out, ['ID', 'Submission Code', 'Title', 'Track ID', 'Track Name', 'Primary Author', 'Email', 'Affiliation', 'Country', 'Status', 'Created At']);

    $stmt = $db->query('SELECT * FROM submissions ORDER BY id ASC');
    while ($r = $stmt->fetch(PDO::FETCH_ASSOC)) {
        fputcsv($out, [
            $r['id'],
            csv_safe_cell($r['submission_code']),
            csv_safe_cell($r['title']),
            csv_safe_cell($r['track_id']),
            csv_safe_cell($r['track_name']),
            csv_safe_cell($r['primary_author']),
            csv_safe_cell($r['email']),
            csv_safe_cell($r['affiliation']),
            csv_safe_cell($r['country']),
            csv_safe_cell($r['status']),
            csv_safe_cell($r['created_at']),
        ]);
    }
    fclose($out);
    exit;
}

if ($type === 'registrations') {
    $filename = 'ACMESGA_2027_Registrations_' . date('Y-m-d_His') . '.csv';
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');

    $out = fopen('php://output', 'w');
    fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
    fputcsv($out, ['ID', 'Reg Code', 'Submission Code', 'Category', 'Delegate Name', 'Email', 'Phone', 'Affiliation', 'Country', 'Amount', 'Currency', 'Payment Mode', 'Transaction UTR', 'Status', 'Created At']);

    $stmt = $db->query('SELECT * FROM registrations ORDER BY id ASC');
    while ($r = $stmt->fetch(PDO::FETCH_ASSOC)) {
        fputcsv($out, [
            $r['id'],
            csv_safe_cell($r['reg_code']),
            csv_safe_cell($r['submission_code'] ?? ''),
            csv_safe_cell($r['category']),
            csv_safe_cell($r['delegate_name']),
            csv_safe_cell($r['email']),
            csv_safe_cell($r['phone'] ?? ''),
            csv_safe_cell($r['affiliation']),
            csv_safe_cell($r['country']),
            $r['amount'],
            csv_safe_cell($r['currency']),
            csv_safe_cell($r['payment_mode']),
            csv_safe_cell($r['transaction_utr']),
            csv_safe_cell($r['status']),
            csv_safe_cell($r['created_at']),
        ]);
    }
    fclose($out);
    exit;
}

header('Location: ' . base_url('admin/index.php'));
exit;
