<?php
require_once __DIR__ . '/../includes/bootstrap.php';
if (empty($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
$pdo=db(); $rows=[]; $count=0;
if($pdo){$count=(int)$pdo->query('SELECT COUNT(*) FROM enquiries')->fetchColumn();$rows=$pdo->query('SELECT reference_code,enquiry_type,full_name,email,status,created_at FROM enquiries ORDER BY created_at DESC LIMIT 50')->fetchAll();}
$pageTitle='Admin dashboard'; require __DIR__ . '/../includes/header.php';
?>
<main class="section container"><div class="admin-top"><div><span class="eyebrow">ZSK MANAGEMENT</span><h1>Admin dashboard</h1><p class="muted">Signed in as <?= e($_SESSION['admin_email']??'') ?></p></div><a class="btn btn-outline-dark" href="logout.php">Log out</a></div><div class="stat-card"><span>Total enquiries</span><strong><?= $count ?></strong></div><h2>Recent enquiries</h2><div class="table-wrap"><table><thead><tr><th>Reference</th><th>Type</th><th>Customer</th><th>Email</th><th>Status</th><th>Submitted</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?= e($r['reference_code']) ?></td><td><?= e($r['enquiry_type']) ?></td><td><?= e($r['full_name']) ?></td><td><?= e($r['email']) ?></td><td><?= e($r['status']) ?></td><td><?= e($r['created_at']) ?></td></tr><?php endforeach; ?><?php if(!$rows): ?><tr><td colspan="6">No enquiries yet, or database is not connected.</td></tr><?php endif; ?></tbody></table></div></main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
