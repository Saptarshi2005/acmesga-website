<?php
/**
 * API Endpoint: Process Delegate & Author Registration
 */
require_once __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . base_url('register.php'));
    exit;
}

$category = sanitize($_POST['category'] ?? '');
$submission_code = sanitize($_POST['submission_code'] ?? '');
$delegate_name = sanitize($_POST['delegate_name'] ?? '');
$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$phone = sanitize($_POST['phone'] ?? '');
$affiliation = sanitize($_POST['affiliation'] ?? '');
$country = sanitize($_POST['country'] ?? 'India');
$amount = floatval($_POST['amount'] ?? 0);
$currency = sanitize($_POST['currency'] ?? 'INR');
$payment_mode = sanitize($_POST['payment_mode'] ?? 'NEFT/RTGS');
$transaction_utr = sanitize($_POST['transaction_utr'] ?? '');

if (empty($category) || empty($delegate_name) || !$email || empty($transaction_utr)) {
    set_flash('warning', 'Please complete all required fields and provide transaction reference (UTR).');
    header('Location: ' . base_url('register.php'));
    exit;
}

// Receipt File Upload (Optional but recommended)
$relative_receipt_path = null;
if (isset($_FILES['receipt']) && $_FILES['receipt']['error'] === UPLOAD_ERR_OK) {
    $receipt = $_FILES['receipt'];
    $receipt_ext = strtolower(pathinfo($receipt['name'], PATHINFO_EXTENSION));
    $allowed_receipt_exts = ['jpg', 'jpeg', 'png', 'pdf'];

    if (in_array($receipt_ext, $allowed_receipt_exts) && $receipt['size'] <= 10 * 1024 * 1024) {
        $reg_prefix = 'REC_' . time() . '_' . rand(100, 999);
        $safe_receipt_name = $reg_prefix . '.' . $receipt_ext;
        $dest_receipt_dir = __DIR__ . '/../uploads/receipts/';
        if (!is_dir($dest_receipt_dir)) {
            mkdir($dest_receipt_dir, 0755, true);
        }
        $dest_receipt_path = $dest_receipt_dir . $safe_receipt_name;
        if (move_uploaded_file($receipt['tmp_name'], $dest_receipt_path)) {
            $relative_receipt_path = 'uploads/receipts/' . $safe_receipt_name;
        }
    }
}

$db = get_db_connection();
$reg_code = 'ACMESGA27-R' . rand(1000, 9999);

try {
    $stmt = $db->prepare("
        INSERT INTO registrations (
            reg_code, submission_code, category, delegate_name, 
            email, phone, affiliation, country, amount, currency, 
            payment_mode, transaction_utr, receipt_path, status
        ) VALUES (
            :reg_code, :submission_code, :category, :name, 
            :email, :phone, :affiliation, :country, :amount, :currency, 
            :payment_mode, :utr, :receipt_path, 'Pending Verification'
        )
    ");

    $stmt->execute([
        ':reg_code' => $reg_code,
        ':submission_code' => $submission_code,
        ':category' => $category,
        ':name' => $delegate_name,
        ':email' => $email,
        ':phone' => $phone,
        ':affiliation' => $affiliation,
        ':country' => $country,
        ':amount' => $amount,
        ':currency' => $currency,
        ':payment_mode' => $payment_mode,
        ':utr' => $transaction_utr,
        ':receipt_path' => $relative_receipt_path
    ]);

    set_flash('success', 'Registration submitted successfully! Your Registration Reference Code is: ' . $reg_code . '. Verification receipt will be sent within 2 business days.');
    header('Location: ' . base_url('register.php?success=' . urlencode($reg_code)));
    exit;

} catch (Exception $e) {
    set_flash('warning', 'Database error recording registration: ' . htmlspecialchars($e->getMessage()));
    header('Location: ' . base_url('register.php'));
    exit;
}
