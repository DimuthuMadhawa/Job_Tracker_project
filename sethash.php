<?php
require_once 'config/db.php';
$hash = password_hash('admin123', PASSWORD_BCRYPT);
$stmt = $pdo->prepare('UPDATE users SET password = ? WHERE id = 5');
$stmt->execute([$hash]);
echo 'Password updated successfully!<br>';
echo 'Your new password is: <strong>admin123</strong><br>';
echo 'Hash: ' . $hash;
?>