<?php
require 'config.php';
$hash = password_hash('1234', PASSWORD_DEFAULT);
$pdo->exec("UPDATE admins SET password_hash = '$hash' WHERE role = 'enseignant'");
echo "Enseignants passwords reset to 1234";
?>
