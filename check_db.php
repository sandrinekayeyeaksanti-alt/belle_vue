<?php
require_once 'config.php';
try {
    $s = $pdo->query("SELECT id, username, role, statut FROM admins");
    $admins = $s->fetchAll(PDO::FETCH_ASSOC);
    echo "<h1>Liste des Admins</h1><pre>";
    print_r($admins);
    echo "</pre>";
} catch (Exception $e) {
    echo $e->getMessage();
}
?>
