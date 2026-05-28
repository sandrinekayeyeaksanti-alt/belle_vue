<?php
require_once 'config.php';
try {
    echo "<h1>Mise à jour de la base de données</h1>";
    
    // 1. Ajout de la colonne 'statut' dans la table admins si elle n'existe pas
    $check = $pdo->query("SHOW COLUMNS FROM admins LIKE 'statut'")->fetch();
    if (!$check) {
        $pdo->exec("ALTER TABLE admins ADD COLUMN statut VARCHAR(20) DEFAULT 'En attente'");
        echo "<p style='color:green;'>Colonne 'statut' ajoutée à la table admins.</p>";
    } else {
        echo "<p>Colonne 'statut' déjà présente.</p>";
    }
    
    // 2. Création/Mise à jour des comptes Staff
    $staff_accounts = [
        ['u' => 'prefet', 'r' => 'prefet', 'n' => 'Directeur General'],
        ['u' => 'secretaire', 'r' => 'secretariat', 'n' => 'Secretaire de l Ecole'],
        ['u' => 'enseignant', 'r' => 'enseignant', 'n' => 'Professeur Test']
    ];
    
    $password = 'admin123';
    $hash = password_hash($password, PASSWORD_DEFAULT);
    
    foreach ($staff_accounts as $acc) {
        $stmt = $pdo->prepare("SELECT id FROM admins WHERE username = :u");
        $stmt->execute([':u' => $acc['u']]);
        if ($stmt->fetch()) {
            $update = $pdo->prepare("UPDATE admins SET password_hash = :p, statut = 'Actif', role = :r, nom_complet = :n WHERE username = :u");
            $update->execute([':p' => $hash, ':u' => $acc['u'], ':r' => $acc['r'], ':n' => $acc['n']]);
            echo "<p style='color:blue;'>Compte <b>{$acc['u']}</b> mis à jour.</p>";
        } else {
            $insert = $pdo->prepare("INSERT INTO admins (username, password_hash, role, nom_complet, statut) VALUES (:u, :p, :r, :n, 'Actif')");
            $insert->execute([':u' => $acc['u'], ':p' => $hash, ':r' => $acc['r'], ':n' => $acc['n']]);
            echo "<p style='color:blue;'>Compte <b>{$acc['u']}</b> créé.</p>";
        }
    }

    echo "<br><br><a href='login_prefet.php' style='padding:10px 20px; background:blue; color:white; text-decoration:none; border-radius:5px;'>Aller à la connexion Préfet</a>";

} catch (Exception $e) {
    echo "<p style='color:red;'>Erreur : " . $e->getMessage() . "</p>";
}
?>
