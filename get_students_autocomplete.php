<?php
require_once 'config.php';
header('Content-Type: application/json');

$q = trim($_GET['q'] ?? '');

if (strlen($q) < 2) {
    echo json_encode([]);
    exit();
}

$results = [];
if (isset($pdo)) {
    // Recherche insensible à la casse dans les différents champs de l'élève et du tuteur
    $search = '%' . $q . '%';
    $stmt = $pdo->prepare("SELECT id, nom, post_nom_prenom, tuteur_nom, tuteur_tel FROM eleves 
        WHERE nom LIKE :s 
        OR post_nom_prenom LIKE :s 
        OR tuteur_nom LIKE :s 
        OR tuteur_tel LIKE :s
        LIMIT 5");
    $stmt->execute([':s' => $search]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$formatted = [];
foreach ($results as $r) {
    $formatted[] = [
        'nom_complet' => trim($r['nom'] . ' ' . $r['post_nom_prenom']),
        'tuteur_nom' => $r['tuteur_nom'],
        'tuteur_tel' => $r['tuteur_tel']
    ];
}

echo json_encode($formatted);
exit();
