<?php
require_once 'config.php';

if (isset($pdo)) {
    $hashed_pin = password_hash('1234', PASSWORD_DEFAULT);
    $count = $pdo->prepare("UPDATE eleves SET code_pin = ?")->execute([$hashed_pin]);
    echo "Succès : Les codes PIN de tous les élèves ont été réinitialisés à '1234'.";
}
?>
