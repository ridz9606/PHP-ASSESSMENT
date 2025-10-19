<?php
session_start();
// Simple sanitation and validation + captcha check
if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

// Check captcha
$captcha = isset($_POST['captcha']) ? trim($_POST['captcha']) : '';
if(!isset($_SESSION['captcha_answer']) || (int)$captcha !== (int)$_SESSION['captcha_answer']) {
    $_SESSION['flash'] = 'Captcha answer incorrect. Please try again.';
    header('Location: index.php');
    exit;
}

// basic input collection and sanitation
$name = trim($_POST['name'] ?? '');
$contact = trim($_POST['contact'] ?? '');
$order_number = trim($_POST['order_number'] ?? '');
$rating = (int)($_POST['rating'] ?? 5);
$comments = trim($_POST['comments'] ?? '');

if($name === '' || $contact === '') {
    $_SESSION['flash'] = 'Name and contact are required.';
    header('Location: index.php');
    exit;
}

// DB configuration
require_once 'db_config.php';

// Use prepared statements to insert safely
$mysqli = db_connect();
$stmt = $mysqli->prepare('INSERT INTO feedback (name, contact, order_number, rating, comments, created_at) VALUES (?, ?, ?, ?, ?, NOW())');
if(!$stmt) {
    error_log('Prepare failed: ' . $mysqli->error);
    $_SESSION['flash'] = 'Server error (prepare).';
    header('Location: index.php');
    exit;
}
$stmt->bind_param('sssds', $name, $contact, $order_number, $rating, $comments);
$ok = $stmt->execute();
if(!$ok) {
    error_log('Execute failed: ' . $stmt->error);
    $_SESSION['flash'] = 'Server error (execute).';
    header('Location: index.php');
    exit;
}
$stmt->close();
$mysqli->close();

$_SESSION['flash'] = 'Thank you — your feedback has been saved.';
header('Location: display_feedback.php');
exit;
