<?php
require 'config.php';

$eleves = $pdo->query("SELECT id, statut_paiement FROM eleves")->fetchAll();

foreach ($eleves as $e) {
    $id = $e['id'];
    $statut = $e['statut_paiement'];

    if (strpos($statut, "Test d'admission") !== false) {
        $pdo->prepare("INSERT INTO paiements (eleve_id, type_frais) VALUES (?, 'Test d\'admission')")->execute([$id]);
    }
    
    if (strpos($statut, "1ère Tranche") !== false) {
        // Si 1ere Tranche payée, on suppose que le test l'est aussi
        $pdo->prepare("INSERT INTO paiements (eleve_id, type_frais) VALUES (?, 'Test d\'admission')")->execute([$id]);
        $pdo->prepare("INSERT INTO paiements (eleve_id, type_frais) VALUES (?, '1ère Tranche')")->execute([$id]);
    }
}
echo "Migration des paiements terminée.";
?>
