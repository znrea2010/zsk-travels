<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Track your enquiry';
$result = null; $searched = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
  $searched = true; $ref = strtoupper(trim((string)($_POST['reference'] ?? ''))); $email = trim((string)($_POST['email'] ?? ''));
  $pdo = db();
  if ($pdo && $ref && filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $s = $pdo->prepare('SELECT reference_code,enquiry_type,status,created_at FROM enquiries WHERE reference_code=? AND email=? LIMIT 1');
    $s->execute([$ref,$email]); $result = $s->fetch() ?: null;
  }
}
require __DIR__ . '/includes/header.php';
?>
<main><section class="page-hero"><div class="container"><span class="eyebrow">REQUEST UPDATES</span><h1>Track your enquiry</h1><p>Check the status of an enquiry submitted to ZSK Travels.</p></div></section>
<section class="section container narrow"><form class="form-card" method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label>Reference number<input required name="reference" placeholder="ZSK-XXXXXXXX"></label><label>Email used for the enquiry<input required type="email" name="email"></label><button class="btn btn-coral">Check status</button></form>
<?php if ($searched): ?><div class="result-card"><?php if ($result): ?><h3>Request found</h3><p><strong>Reference:</strong> <?= e($result['reference_code']) ?></p><p><strong>Type:</strong> <?= e(ucfirst($result['enquiry_type'])) ?></p><p><strong>Status:</strong> <span class="status"><?= e($result['status']) ?></span></p><p><strong>Submitted:</strong> <?= e($result['created_at']) ?></p><?php else: ?><p>We couldn't find a matching enquiry. Check the reference number and email address.</p><?php endif; ?></div><?php endif; ?>
<p class="muted small">This tracker shows ZSK Travels' assistance status only. It is not a government visa-status tracker.</p></section></main>
<?php require __DIR__ . '/includes/footer.php'; ?>
