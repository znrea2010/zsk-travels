<?php
// Run once after importing database.sql and configuring config.php.
// Delete this file immediately after creating your administrator.
require_once __DIR__ . '/includes/bootstrap.php';
$message='';
if($_SERVER['REQUEST_METHOD']==='POST' && verify_csrf()){
  $email=trim((string)($_POST['email']??'')); $pass=(string)($_POST['password']??''); $pdo=db();
  if(!$pdo) $message='Database is not connected. Check config.php and import database.sql.';
  elseif(!filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($pass)<12) $message='Enter a valid email and a password of at least 12 characters.';
  else {
    $count=(int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
    if($count>0) $message='An administrator already exists. Delete this setup file.';
    else { $s=$pdo->prepare('INSERT INTO admins(email,password_hash,created_at) VALUES(?,?,NOW())'); $s->execute([$email,password_hash($pass,PASSWORD_DEFAULT)]); $message='Admin created. Delete setup-admin.php now, then sign in at admin/login.php.'; }
  }
}
?><!doctype html><html><head><meta charset="utf-8"><title>Create admin</title><link rel="stylesheet" href="assets/css/style.css"></head><body><main class="section container narrow"><h1>Create first administrator</h1><?php if($message): ?><div class="notice"><?= e($message) ?></div><?php endif; ?><form class="form-card" method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label>Admin email<input required type="email" name="email"></label><label>Password (minimum 12 characters)<input required minlength="12" type="password" name="password"></label><button class="btn btn-coral">Create administrator</button></form><p class="muted small">Use this page once only. Remove this file after setup.</p></main></body></html>
