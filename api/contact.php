<?php
/**
 * API Endpoint: Process Contact Inquiries
 */
require_once __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . base_url('venue-contact.php'));
    exit;
}

$name = sanitize($_POST['name'] ?? '');
$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$subject = sanitize($_POST['subject'] ?? 'General Inquiry');
$message = sanitize($_POST['message'] ?? '');

if (empty($name) || !$email || empty($message)) {
    set_flash('warning', 'Please provide your name, valid email, and inquiry details.');
    header('Location: ' . base_url('venue-contact.php'));
    exit;
}

$db = get_db_connection();
try {
    $stmt = $db->prepare("
        INSERT INTO inquiries (name, email, subject, message, status)
        VALUES (:name, :email, :subject, :message, 'Unread')
    ");
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':subject' => $subject,
        ':message' => $message
    ]);

    set_flash('success', 'Thank you, ' . $name . '! Your inquiry has been received by the ACMESGA 2K27 Secretariat. We will respond to ' . $email . ' within 48 hours.');
    header('Location: ' . base_url('venue-contact.php#contact-form'));
    exit;

} catch (Exception $e) {
    set_flash('warning', 'Database error sending inquiry. Please try again or email us directly.');
    header('Location: ' . base_url('venue-contact.php'));
    exit;
}
