<?php
require_once 'config.php';
header('Content-Type: text/plain; charset=utf-8');

if (isset($pdo)) {
    echo "--- RÉSUMÉ DES PRÉSENCES DANS LA BASE ---\n";
    $stats = $pdo->query("SELECT statut, COUNT(*) as nb FROM presences GROUP BY statut")->fetchAll(PDO::FETCH_ASSOC);
    print_r($stats);

    echo "\n--- TEST POUR L'ÉLÈVE ACTUEL (ID 9) ---\n";
    $stmt = $pdo->prepare("SELECT statut, COUNT(*) as nb FROM presences WHERE eleve_id = 9 GROUP BY statut");
    $stmt->execute();
    $res = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    print_r($res);
    
    echo "\nValeur pour 'Présent' : " . ($res['Présent'] ?? 'INTROUVABLE');
}
?>
