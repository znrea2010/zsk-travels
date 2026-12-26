<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Enquiry received';
$ref = $_SESSION['last_reference'] ?? '';
require __DIR__ . '/includes/header.php';
?>
<main class="section container narrow center"><div class="success-mark">✓</div><span class="eyebrow">THANK YOU</span><h1>Your enquiry has been received.</h1><p class="muted">Keep this reference number to check the progress of your request with ZSK Travels.</p><div class="reference"><?= e($ref) ?></div><a class="btn btn-dark" href="track.php">Track your enquiry</a></main>
<?php require __DIR__ . '/includes/footer.php'; ?>
