<?php
/**
 * API Endpoint: Process Manuscript Submission
 */
require_once __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . base_url('submit.php'));
    exit;
}

$title = sanitize($_POST['title'] ?? '');
$track_id = sanitize($_POST['track_id'] ?? '');
$track_name = sanitize($_POST['track_name'] ?? '');
$primary_author = sanitize($_POST['primary_author'] ?? '');
$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$affiliation = sanitize($_POST['affiliation'] ?? '');
$country = sanitize($_POST['country'] ?? 'India');
$coauthors = sanitize($_POST['coauthors'] ?? '');
$abstract = sanitize($_POST['abstract'] ?? '');
$keywords = sanitize($_POST['keywords'] ?? '');

if (empty($title) || empty($track_id) || empty($primary_author) || !$email || empty($abstract)) {
    set_flash('warning', 'Please complete all required fields and provide a valid email address.');
    header('Location: ' . base_url('submit.php'));
    exit;
}

// Check File Upload
if (!isset($_FILES['manuscript']) || $_FILES['manuscript']['error'] !== UPLOAD_ERR_OK) {
    set_flash('warning', 'Please select and upload a valid PDF or DOCX manuscript file.');
    header('Location: ' . base_url('submit.php'));
    exit;
}

$file = $_FILES['manuscript'];
$file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$allowed_exts = ['pdf', 'docx'];

if (!in_array($file_ext, $allowed_exts)) {
    set_flash('warning', 'Only PDF (.pdf) and Microsoft Word (.docx) formats are permitted.');
    header('Location: ' . base_url('submit.php'));
    exit;
}

if ($file['size'] > 15 * 1024 * 1024) { // 15MB limit
    set_flash('warning', 'File size exceeds the 15 MB limit.');
    header('Location: ' . base_url('submit.php'));
    exit;
}

// Generate unique submission tracking code
$db = get_db_connection();
$submission_code = 'ACMESGA27-P' . rand(1000, 9999);

// Create safe storage name
$safe_filename = $submission_code . '_' . time() . '.' . $file_ext;
$dest_dir = __DIR__ . '/../uploads/manuscripts/';
if (!is_dir($dest_dir)) {
    mkdir($dest_dir, 0755, true);
}
$dest_path = $dest_dir . $safe_filename;
$relative_path = 'uploads/manuscripts/' . $safe_filename;

if (!move_uploaded_file($file['tmp_name'], $dest_path)) {
    set_flash('warning', 'Server error uploading manuscript. Please try again.');
    header('Location: ' . base_url('submit.php'));
    exit;
}

try {
    $stmt = $db->prepare("
        INSERT INTO submissions (
            submission_code, title, track_id, track_name, primary_author, 
            email, affiliation, country, coauthors, abstract, keywords, 
            file_path, file_name, file_size, status
        ) VALUES (
            :code, :title, :track_id, :track_name, :author, 
            :email, :affiliation, :country, :coauthors, :abstract, :keywords, 
            :file_path, :file_name, :file_size, 'Under Review'
        )
    ");

    $stmt->execute([
        ':code' => $submission_code,
        ':title' => $title,
        ':track_id' => $track_id,
        ':track_name' => $track_name,
        ':author' => $primary_author,
        ':email' => $email,
        ':affiliation' => $affiliation,
        ':country' => $country,
        ':coauthors' => $coauthors,
        ':abstract' => $abstract,
        ':keywords' => $keywords,
        ':file_path' => $relative_path,
        ':file_name' => $file['name'],
        ':file_size' => $file['size']
    ]);

    set_flash('success', 'Manuscript submitted successfully! Your tracking code is: ' . $submission_code . '. Save this code to track your review status.');
    header('Location: ' . base_url('submission-status.php?code=' . urlencode($submission_code)));
    exit;

} catch (Exception $e) {
    set_flash('warning', 'Database error recording submission: ' . htmlspecialchars($e->getMessage()));
    header('Location: ' . base_url('submit.php'));
    exit;
}
