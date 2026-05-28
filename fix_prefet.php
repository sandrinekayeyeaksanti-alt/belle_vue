<?php
require_once 'config.php';
try {
    $username = 'prefet';
    $new_password = 'admin123';
    $hash = password_hash($new_password, PASSWORD_DEFAULT);
    
    // On s'assure que le compte existe ou on le crée
    $stmt = $pdo->prepare("SELECT id FROM admins WHERE username = :u");
    $stmt->execute([':u' => $username]);
    if ($stmt->fetch()) {
        $update = $pdo->prepare("UPDATE admins SET password_hash = :p, statut = 'Actif', role = 'prefet' WHERE username = :u");
        $update->execute([':p' => $hash, ':u' => $username]);
        echo "<h1>Succès</h1><p>Le mot de passe du Préfet a été mis à jour : <b>admin123</b></p>";
    } else {
        $insert = $pdo->prepare("INSERT INTO admins (username, password_hash, role, nom_complet, statut) VALUES (:u, :p, 'prefet', 'Directeur General', 'Actif')");
        $insert->execute([':u' => $username, ':p' => $hash]);
        echo "<h1>Succès</h1><p>Le compte Préfet a été créé : <b>prefet</b> / <b>admin123</b></p>";
    }
    echo "<br><a href='login_prefet.php'>Aller à la page de connexion</a>";
} catch (Exception $e) {
    echo "Erreur : " . $e->getMessage();
}
?>
