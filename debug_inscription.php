<?php
require_once 'config.php';

echo "<h2>Diagnostic de l'Inscription</h2>";

if (!isset($pdo)) {
    die("<p style='color:red;'>❌ Erreur : Impossible de se connecter à la base de données. Vérifiez config.php.</p>");
}

echo "<p style='color:green;'>✅ Connexion à la base de données réussie.</p>";

// Tentative d'insertion d'un élève de test
try {
    $sql = "INSERT INTO eleves (nom, post_nom_prenom, lieu_date_naissance, sexe, classe_id, tuteur_nom, tuteur_tel, tuteur_adresse, code_pin, statut_inscription) 
            VALUES ('TEST', 'Jean-Paul Debug', 'Lubumbashi, 01/01/2010', 'M', 1, 'Tuteur Test', '0812345678', 'Adresse Test', '1234', 'En attente')";
    
    $pdo->exec($sql);
    echo "<p style='color:green;'>✅ Succès ! Un élève de test a été ajouté. Allez vérifier votre tableau de bord Secrétariat.</p>";
    echo "<a href='dashboard_secretariat.php' style='padding:10px; background:blue; color:white; text-decoration:none; border-radius:5px;'>Aller au Tableau de Bord</a>";

} catch (PDOException $e) {
    echo "<p style='color:red;'>❌ Erreur lors de l'insertion : " . $e->getMessage() . "</p>";
    echo "<p>Cela arrive souvent si une colonne manque dans la table 'eleves'.</p>";
}
?>
