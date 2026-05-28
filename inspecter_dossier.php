<?php
session_start();
require_once 'config.php';

// Vérification du rôle Secrétariat
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'secretariat') {
    header("Location: login_secretariat.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$eleve = null;

if ($id && isset($pdo)) {
    $stmt = $pdo->prepare("SELECT e.*, c.nom as classe_nom FROM eleves e LEFT JOIN classes c ON e.classe_id = c.id WHERE e.id = ?");
    $stmt->execute([$id]);
    $eleve = $stmt->fetch();
}

if (!$eleve) {
    die("Dossier introuvable.");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inspection Dossier | Belle Vue</title>
    <link rel="stylesheet" href="css/style.css?v=<?= time() ?>">
    <script src="https://unpkg.com/feather-icons"></script>
    <style>
        .inspection-container { max-width: 1000px; margin: 40px auto; display: grid; grid-template-columns: 400px 1fr; gap: 30px; }
        .info-card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .document-viewer { background: #1e293b; border-radius: 15px; padding: 20px; color: white; display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 500px; }
        .bulletin-img { max-width: 100%; border-radius: 8px; box-shadow: 0 10px 25px rgba(0,0,0,0.5); }
        .label { color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; font-weight: bold; margin-bottom: 5px; display: block; }
        .value { font-size: 16px; color: #1e293b; font-weight: 600; margin-bottom: 20px; display: block; }
    </style>
</head>
<body style="background: #f1f5f9;">
    
    <div class="container" style="margin-top: 30px;">
        <a href="dashboard_secretariat.php" style="text-decoration: none; color: #1e3a8a; font-weight: bold; display: flex; align-items: center; gap: 8px;">
            <i data-feather="arrow-left"></i> Retour au tableau de bord
        </a>
    </div>

    <div class="inspection-container">
        <!-- Infos Élève -->
        <div class="info-card">
            <h2 style="margin-bottom: 25px; color: #1e3a8a; border-bottom: 2px solid #f1f5f9; padding-bottom: 15px;">Détails du Candidat</h2>
            
            <span class="label">Nom Complet</span>
            <span class="value"><?= htmlspecialchars($eleve['nom'] . ' ' . $eleve['post_nom_prenom']) ?></span>

            <span class="label">Classe Sollicitée</span>
            <span class="value"><?= htmlspecialchars($eleve['classe_nom']) ?></span>

            <span class="label">École de provenance</span>
            <span class="value"><?= htmlspecialchars($eleve['ecole_provenance'] ?: 'Non renseigné') ?></span>

            <hr style="border: none; border-top: 1px solid #f1f5f9; margin: 20px 0;">

            <span class="label">Tuteur</span>
            <span class="value"><?= htmlspecialchars($eleve['tuteur_nom']) ?></span>

            <span class="label">Téléphone</span>
            <span class="value"><?= htmlspecialchars($eleve['tuteur_tel']) ?></span>

            <div style="margin-top: 40px; display: flex; flex-direction: column; gap: 10px;">
                <a href="dashboard_secretariat.php?action=valider&id=<?= $eleve['id'] ?>" class="btn btn-primary" style="background: #10b981; text-align: center; padding: 15px;">
                    ✓ APPROUVER (Dossier Conforme)
                </a>
                <a href="dashboard_secretariat.php?action=refuser&id=<?= $eleve['id'] ?>" class="btn btn-danger" style="text-align: center; padding: 12px;">
                    ✕ REJETER LE DOSSIER
                </a>
            </div>
        </div>

        <!-- Visionneuse de document -->
        <div class="document-viewer">
            <h3 style="margin-bottom: 20px;"><i data-feather="file-text"></i> Preuve de réussite (Bulletin)</h3>
            <?php if ($eleve['bulletin_path'] && file_exists($eleve['bulletin_path'])): ?>
                <?php 
                $ext = strtolower(pathinfo($eleve['bulletin_path'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])): ?>
                    <img src="<?= $eleve['bulletin_path'] ?>" class="bulletin-img" alt="Bulletin">
                <?php else: ?>
                    <div style="text-align: center;">
                        <i data-feather="file" style="width: 64px; height: 64px; margin-bottom: 20px; opacity: 0.5;"></i>
                        <p>Document PDF détecté</p>
                        <a href="<?= $eleve['bulletin_path'] ?>" target="_blank" class="btn btn-primary" style="margin-top: 15px;">Ouvrir le PDF dans un nouvel onglet</a>
                    </div>
                <?php endif; ?>
                <div style="margin-top: 20px;">
                    <a href="<?= $eleve['bulletin_path'] ?>" download style="color: #94a3b8; text-decoration: none; font-size: 13px;">
                        <i data-feather="download" style="width: 14px;"></i> Télécharger le document original
                    </a>
                </div>
            <?php else: ?>
                <div style="text-align: center; opacity: 0.5;">
                    <i data-feather="slash" style="width: 48px; height: 48px; margin-bottom: 15px;"></i>
                    <p>Aucun bulletin n'a été soumis avec cette demande.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>feather.replace();</script>
</body>
</html>
