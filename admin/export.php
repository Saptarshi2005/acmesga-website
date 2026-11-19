<?php
require_once __DIR__ . '/../includes/db.php';

if (!is_admin_logged_in()) {
    header('Location: ' . base_url('admin/login.php'));
    exit;
}

$db = get_db_connection();
$type = $_GET['type'] ?? 'submissions';

if ($type === 'submissions') {
    $filename = "ACMESGA_2027_Submissions_" . date('Y-m-d_His') . ".csv";
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=' . $filename);

    $output = fopen('php://output', 'w');
    // BOM for Excel UTF-8 compatibility
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

    fputcsv($output, [
        'ID', 'Paper ID', 'Title', 'Track', 'Corresponding Author',
        'Email', 'Phone', 'Affiliation', 'Co-Authors', 'Status',
        'Keywords', 'File Name', 'Reviewer Comments', 'Submission Date'
    ]);

    $stmt = $db->query("SELECT * FROM submissions ORDER BY id ASC");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        fputcsv($output, [
            $row['id'],
            $row['paper_id'],
            $row['title'],
            $row['track'],
            $row['corresponding_author'],
            $row['author_email'],
            $row['author_phone'] ?? '',
            $row['affiliation'] ?? '',
            $row['co_authors'] ?? '',
            $row['status'],
            $row['keywords'] ?? '',
            $row['file_name'] ?? '',
            $row['reviewer_comments'] ?? '',
            $row['created_at']
        ]);
    }
    fclose($output);
    exit;

} elseif ($type === 'registrations') {
    $filename = "ACMESGA_2027_Delegates_" . date('Y-m-d_His') . ".csv";
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=' . $filename);

    $output = fopen('php://output', 'w');
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

    fputcsv($output, [
        'ID', 'Registration ID', 'Paper ID', 'Delegate Name', 'Email',
        'Phone', 'Institution', 'Designation', 'Category', 'Mode',
        'Amount', 'Currency', 'Transaction ID / UTR', 'Payment Date',
        'Payment Status', 'Created Date'
    ]);

    $stmt = $db->query("SELECT * FROM registrations ORDER BY id ASC");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        fputcsv($output, [
            $row['id'],
            $row['reg_id'],
            $row['paper_id'] ?? '',
            $row['delegate_name'],
            $row['email'],
            $row['phone'] ?? '',
            $row['institution'] ?? '',
            $row['designation'] ?? '',
            $row['category'],
            $row['presentation_mode'] ?? 'In-Person',
            $row['amount'],
            $row['currency'],
            $row['transaction_id'],
            $row['payment_date'] ?? '',
            $row['payment_status'],
            $row['created_at']
        ]);
    }
    fclose($output);
    exit;

} else {
    header('Location: ' . base_url('admin/index.php'));
    exit;
}
