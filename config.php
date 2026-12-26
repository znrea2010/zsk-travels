<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
define('DB_HOST', getenv('ZSK_DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('ZSK_DB_NAME') ?: 'zsk_travels');
define('DB_USER', getenv('ZSK_DB_USER') ?: 'root');
define('DB_PASS', getenv('ZSK_DB_PASS') ?: '');
define('SITE_NAME', 'ZSK Travels');
function db(): ?PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    try {
        $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);
        return $pdo;
    } catch (PDOException $e) { return null; }
}
function e(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8'); }
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): bool {
    return isset($_POST['csrf']) && hash_equals($_SESSION['csrf'] ?? '', (string)$_POST['csrf']);
}
function save_enquiry(string $type, array $data): string {
    $reference = 'ZSK-' . strtoupper(bin2hex(random_bytes(4)));
    $pdo = db();
    if (!$pdo) throw new RuntimeException('Database is not connected yet. Import database.sql and check includes/config.php.');
    $stmt = $pdo->prepare('INSERT INTO enquiries (reference_code, enquiry_type, full_name, email, country, travel_date, details, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$reference, $type, $data['full_name'], $data['email'], $data['country'], $data['travel_date'] ?: null, $data['details'], 'Received']);
    return $reference;
}
