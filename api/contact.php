<?php
/**
 * API Endpoint: Secretariat Contact Inquiries
 * Includes CSRF protection, honeypot spam trap, rate limiting, and prepared PDO insert.
 */
require_once __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . base_url('venue-contact.php#contact'));
    exit;
}

if (!verify_csrf()) {
    set_flash('warning', 'Security validation failed (expired session or invalid token). Please refresh and submit again.');
    header('Location: ' . base_url('venue-contact.php#contact'));
    exit;
}

// Honeypot anti-spam field
if (trim($_POST['website_hp'] ?? '') !== '') {
    set_flash('warning', 'Automated submission rejected.');
    header('Location: ' . base_url('venue-contact.php#contact'));
    exit;
}

if (!check_rate_limit('contact_form', 5, 300)) {
    set_flash('warning', 'Too many inquiry attempts in a short time. Please wait a few minutes or email ' . CONF_EMAIL . '.');
    header('Location: ' . base_url('venue-contact.php#contact'));
    exit;
}

$name = sanitize_plain($_POST['name'] ?? '', 100);
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$subject = sanitize_plain($_POST['subject'] ?? 'General Inquiry', 150);
$message = sanitize_plain($_POST['message'] ?? '', 2000);

if ($name === '' || !$email || $message === '') {
    set_flash('warning', 'Please provide your name, a valid email address, and your message.');
    header('Location: ' . base_url('venue-contact.php#contact'));
    exit;
}

try {
    $db = get_db_connection();
    $stmt = $db->prepare('INSERT INTO inquiries (name, email, subject, message, status) VALUES (:name, :email, :subject, :message, :status)');
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':subject' => $subject !== '' ? $subject : 'General Inquiry',
        ':message' => $message,
        ':status' => 'Unread',
    ]);

    set_flash('success', 'Thank you, ' . $name . '. Your inquiry has been recorded by the ACMESGA 2027 Secretariat (' . CONF_EMAIL . ').');
    header('Location: ' . base_url('venue-contact.php#contact'));
    exit;
} catch (Exception $e) {
    error_log('ACMESGA contact inquiry error: ' . $e->getMessage());
    set_flash('warning', 'Unable to save inquiry right now. Please email ' . CONF_EMAIL . ' directly.');
    header('Location: ' . base_url('venue-contact.php#contact'));
    exit;
}
