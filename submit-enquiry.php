<?php
require_once __DIR__ . '/includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) { http_response_code(400); exit('Invalid request. Please go back and try again.'); }
$type = ($_POST['type'] ?? '') === 'visa' ? 'visa' : 'travel';
$name = trim((string)($_POST['name'] ?? '')); $email = trim((string)($_POST['email'] ?? ''));
$nationality = trim((string)($_POST['nationality'] ?? '')); $purpose = trim((string)($_POST['purpose'] ?? ''));
$destination = trim((string)($_POST['destination'] ?? '')); $travelDate = trim((string)($_POST['travel_date'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));
if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || empty($_POST['consent'])) { flash('Please complete the required fields with a valid email address.', 'error'); header('Location: ' . ($type === 'visa' ? 'visa-assistance.php' : 'contact.php')); exit; }
$ref = make_reference(); $pdo = db();
if ($pdo) {
  $stmt = $pdo->prepare('INSERT INTO enquiries (reference_code, enquiry_type, full_name, email, nationality, purpose, destination, travel_date, message, status, created_at) VALUES (?,?,?,?,?,?,?,?,?,?,NOW())');
  $stmt->execute([$ref,$type,$name,$email,$nationality,$purpose,$destination,$travelDate ?: null,$message,'Received']);
} else {
  // Database is required for persistent enquiries. Never pretend a request was saved.
  flash('The enquiry system is not connected yet. Please contact the site administrator to finish setup, then submit again.', 'error');
  header('Location: ' . ($type === 'visa' ? 'visa-assistance.php' : 'contact.php')); exit;
}
$_SESSION['last_reference'] = $ref;
header('Location: thank-you.php'); exit;
