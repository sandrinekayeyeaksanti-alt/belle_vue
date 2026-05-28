<?php
require 'config.php';
$hash = password_hash('1234', PASSWORD_DEFAULT);
$pdo->exec("UPDATE eleves SET code_pin = '$hash' WHERE nom='aksanti'");
echo "PIN reset successful.";
?>
