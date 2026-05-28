<?php
require_once 'config.php';

if (!isset($pdo)) {
    die("Erreur de connexion");
}

$noms = ['Kabange', 'Ilunga', 'Mwamba', 'Kasongo', 'Ngoie', 'Mulumba', 'Kabuya', 'Tshibanda', 'Musa', 'Banza'];
$prenoms = ['Grace', 'Felix', 'Sarah', 'Justin', 'Arlette', 'Prince', 'Naomie', 'David', 'Kethia', 'Marc'];
$statuts = ['En attente', 'Validé', 'Refusé', 'En attente', 'Validé', 'En attente', 'Validé', 'Refusé', 'En attente', 'Validé'];
$classes = [1, 2, 4, 6, 8, 1, 3, 5, 7, 9]; // IDs de classes probables

echo "<h2>Génération de 10 élèves de test...</h2>";

try {
    for ($i = 0; $i < 10; $i++) {
        $nom = $noms[$i];
        $prenom = $prenoms[$i];
        $statut = $statuts[$i];
        $classe = $classes[$i];
        $tel = "081" . rand(1000000, 9999999);
        
        $sql = "INSERT INTO eleves (nom, post_nom_prenom, lieu_date_naissance, sexe, classe_id, tuteur_nom, tuteur_tel, tuteur_adresse, code_pin, statut_inscription) 
                VALUES (:nom, :prenom, 'Lubumbashi, 10/05/2014', :sexe, :classe, 'Parent Test', :tel, 'Q/Bel Air', '1234', :statut)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':sexe' => ($i % 2 == 0 ? 'M' : 'F'),
            ':classe' => $classe,
            ':tel' => $tel,
            ':statut' => $statut
        ]);
        
        echo "<li>Ajout de $nom $prenom (Statut : $statut) - ✅</li>";
    }
    
    echo "</ul><p style='color:green; font-weight:bold;'>Génération terminée !</p>";
    echo "<a href='dashboard_secretariat.php' style='padding:10px; background:green; color:white; text-decoration:none; border-radius:5px;'>Voir le résultat</a>";

} catch (PDOException $e) {
    echo "<p style='color:red;'>Erreur : " . $e->getMessage() . "</p>";
}
?>
