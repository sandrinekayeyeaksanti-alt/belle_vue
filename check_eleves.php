<?php
require_once 'config.php';
header('Content-Type: text/plain; charset=utf-8');

if (isset($pdo)) {
    echo "--- LISTE DES 15 PREMIERS ÉLÈVES ---\n\n";
    $eleves = $pdo->query("SELECT id, nom, post_nom_prenom, code_pin FROM eleves ORDER BY id ASC LIMIT 15")->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($eleves as $e) {
        $pin_status = (empty($e['code_pin'])) ? "[VIDE]" : (strlen($e['code_pin']) > 20 ? "[HASHÉ]" : "[TEXTE CLAIR: " . $e['code_pin'] . "]");
        echo "ID: " . $e['id'] . " | Nom: " . $e['nom'] . " " . $e['post_nom_prenom'] . " | PIN: " . $pin_status . "\n";
    }
}
?>
