<?php
require_once 'config.php';

if (isset($pdo)) {
    // 1. On remplace les valeurs vides par 'Present'
    $pdo->exec("UPDATE presences SET statut = 'Present' WHERE statut = '' OR statut IS NULL OR statut = 'Présent'");
    
    // 2. On s'assure que 'Absent' est aussi propre
    $pdo->exec("UPDATE presences SET statut = 'Absent' WHERE statut = 'Absence' OR statut = 'absent'");

    echo "Correction terminée ! Toutes les présences sont maintenant marquées comme 'Present' ou 'Absent'.";
}
?>
