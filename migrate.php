<?php
require_once 'config.php';

try {
    echo "<h2>Debut de la mise a jour...</h2>";

    // 1. Desactiver les contraintes et supprimer l'index UNIQUE genant
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
    
    // Essayer de supprimer la contrainte unique sur le nom si elle existe
    try {
        $pdo->exec("ALTER TABLE classes DROP INDEX nom");
    } catch (Exception $e) { /* L'index n'existe peut-etre pas sous ce nom ou deja supprime */ }

    $pdo->exec("DELETE FROM classes;");
    $pdo->exec("ALTER TABLE classes AUTO_INCREMENT = 1;");
    echo "<p>Table 'classes' videe avec succes et contraintes ajustees.</p>";

    // 2. Ajouter la colonne si manquante
    try {
        $pdo->exec("ALTER TABLE classes ADD option_nom VARCHAR(100) DEFAULT 'Generale'");
        echo "<p>Colonne 'option_nom' verifiee.</p>";
    } catch (Exception $e) { /* Existe deja probablement */ }

    // 3. Insertion directe des donnees demandees
    $sql_insert = "INSERT INTO classes (nom, niveau, option_nom) VALUES 
        ('1ere Maternelle', 'Maternelle', 'Generale'),
        ('2eme Maternelle', 'Maternelle', 'Generale'),
        ('3eme Maternelle', 'Maternelle', 'Generale'),
        ('1ere Primaire', 'Primaire', 'Generale'),
        ('2eme Primaire', 'Primaire', 'Generale'),
        ('3eme Primaire', 'Primaire', 'Generale'),
        ('4eme Primaire', 'Primaire', 'Generale'),
        ('5eme Primaire', 'Primaire', 'Generale'),
        ('6eme Primaire', 'Primaire', 'Generale'),
        ('7eme', 'Secondaire', 'Generale'),
        ('8eme', 'Secondaire', 'Generale'),
        ('1ere Humanites', 'Secondaire', 'Literaire'),
        ('2eme Humanites', 'Secondaire', 'Literaire'),
        ('3eme Humanites', 'Secondaire', 'Literaire'),
        ('4eme Humanites', 'Secondaire', 'Literaire'),
        ('1ere Humanites', 'Secondaire', 'HP'),
        ('2eme Humanites', 'Secondaire', 'HP'),
        ('3eme Humanites', 'Secondaire', 'HP'),
        ('4eme Humanites', 'Secondaire', 'HP'),
        ('1ere Humanites', 'Secondaire', 'Scientifique'),
        ('2eme Humanites', 'Secondaire', 'Scientifique'),
        ('3eme Humanites', 'Secondaire', 'Scientifique'),
        ('4eme Humanites', 'Secondaire', 'Scientifique'),
        ('1ere Humanites', 'Secondaire', 'Biologie Chimie'),
        ('2eme Humanites', 'Secondaire', 'Biologie Chimie'),
        ('3eme Humanites', 'Secondaire', 'Biologie Chimie'),
        ('4eme Humanites', 'Secondaire', 'Biologie Chimie'),
        ('1ere Humanites', 'Secondaire', 'Commercial et Gestion'),
        ('2eme Humanites', 'Secondaire', 'Commercial et Gestion'),
        ('3eme Humanites', 'Secondaire', 'Commercial et Gestion'),
        ('4eme Humanites', 'Secondaire', 'Commercial et Gestion'),
        ('1ere Humanites', 'Secondaire', 'Technique'),
        ('2eme Humanites', 'Secondaire', 'Technique'),
        ('3eme Humanites', 'Secondaire', 'Technique'),
        ('4eme Humanites', 'Secondaire', 'Technique'),
        ('1ere Humanites', 'Secondaire', 'Hotellerie'),
        ('2eme Humanites', 'Secondaire', 'Hotellerie'),
        ('3eme Humanites', 'Secondaire', 'Hotellerie'),
        ('4eme Humanites', 'Secondaire', 'Hotellerie')";
    
    $pdo->exec($sql_insert);
    echo "<p>Nouvelles classes inserees avec succes.</p>";

    // 4. Reactiver les contraintes
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");
    
    echo "<h1 style='color:green;'>MISE A JOUR REUSSIE !</h1>";
    echo "<p>Les anciennes classes avec les '?' ont ete supprimees.</p>";
    echo "<a href='inscription.php'>Aller voir le formulaire d'inscription</a>";

} catch (PDOException $e) {
    echo "<h1 style='color:red;'>Erreur Critique</h1>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?>
