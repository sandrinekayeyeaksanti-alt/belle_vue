<?php
require 'config.php';
$pdo->exec("UPDATE admins SET statut = 'Actif'");
echo "All admins set to Actif";
?>
