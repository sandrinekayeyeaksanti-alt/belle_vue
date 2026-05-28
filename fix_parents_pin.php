<?php
require 'config.php';
$pin_hash = password_hash('1234', PASSWORD_DEFAULT);
$pdo->prepare("UPDATE eleves SET code_pin = ? WHERE code_pin IS NULL OR code_pin = ''")->execute([$pin_hash]);
echo "Code PIN des parents mis à jour à 1234 pour tous les élèves.";
?>
