<?php
require_once 'config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = htmlspecialchars(trim($_POST['username']));
    $password = $_POST['password'];
    
    // Hashage du mot de passe
    $hash = password_hash($password, PASSWORD_DEFAULT);

    if (isset($pdo)) {
        try {
            // Vérifier si un admin existe déjà
            $check = $pdo->query("SELECT COUNT(*) as nb FROM admins");
            $count = $check->fetch()['nb'];

            if ($count == 0) {
                // Créer le compte
                $stmt = $pdo->prepare("INSERT INTO admins (username, password_hash, role) VALUES (:username, :hash, 'superadmin')");
                $stmt->execute([':username' => $username, ':hash' => $hash]);
                $message = "<div style='color: green; padding: 10px; background: #dcfce7; border-radius: 5px;'>Compte administrateur créé avec succès ! <br><a href='login.php'>Aller à la connexion</a></div>";
            } else {
                $message = "<div style='color: red; padding: 10px; background: #fee2e2; border-radius: 5px;'>Erreur : Un administrateur existe déjà dans la base de données. Pour des raisons de sécurité, ce script est bloqué.</div>";
            }
        } catch(PDOException $e) {
            $message = "<div style='color: red;'>Erreur de la base de données : " . $e->getMessage() . "</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuration Admin</title>
    <link rel="stylesheet" href="css/style.css?v=<?= time() ?>">
</head>
<body style="background: #f1f5f9; display: flex; justify-content: center; align-items: center; min-height: 100vh;">
    <div style="background: white; padding: 40px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); max-width: 400px; width: 100%;">
        <h2 style="margin-bottom: 20px;">Configuration Admin Principale</h2>
        <p style="margin-bottom: 20px; color: var(--text-medium); font-size: 14px;">Utilisez cette page une seule fois pour créer le compte sécurisé du secrétariat/préfet.</p>
        
        <?= $message ?>
        
        <?php if(empty($message) || strpos($message, 'Erreur') !== false): ?>
        <form method="POST">
            <div class="form-group">
                <label class="form-label">Nom d'utilisateur</label>
                <input type="text" name="username" class="form-control" required placeholder="Ex: secretariat_bellevue">
            </div>
            <div class="form-group">
                <label class="form-label">Mot de passe fort</label>
                <input type="password" name="password" class="form-control" required placeholder="********">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Créer l'administrateur</button>
        </form>
        <?php endif; ?>
    </div>
</body>
</html>
