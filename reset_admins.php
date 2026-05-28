<?php
require 'config.php';
$hash = password_hash('123456', PASSWORD_DEFAULT);
$pdo->exec("UPDATE admins SET password_hash = '$hash'");
echo "All admins passwords reset to 123456";
?>
