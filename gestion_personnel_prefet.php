<?php
session_start();
require_once 'config.php';

// Vérification du rôle Préfet
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'prefet') {
    header("Location: login_prefet.php");
    exit();
}

$msg = '';

// Actions de gestion du personnel
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];
    
    // On ne permet pas de modifier ou supprimer le compte Préfet principal via l'interface
    if ($action === 'activer') {
        $pdo->prepare("UPDATE admins SET statut = 'Actif' WHERE id = ?")->execute([$id]);
        $msg = "Compte activé avec succès.";
    } elseif ($action === 'suspendre') {
        $pdo->prepare("UPDATE admins SET statut = 'Suspendu' WHERE id = ?")->execute([$id]);
        $msg = "Compte suspendu.";
    } elseif ($action === 'supprimer') {
        $pdo->prepare("DELETE FROM admins WHERE id = ?")->execute([$id]);
        $msg = "Compte supprimé définitivement.";
    }
    
    header("Location: gestion_personnel_prefet.php?msg=" . urlencode($msg));
    exit();
}

if (isset($_GET['msg'])) {
    $msg = htmlspecialchars($_GET['msg']);
}

// Liste de tout le personnel (sauf le Préfet lui-même)
$personnel = [];
if (isset($pdo)) {
    $personnel = $pdo->query("SELECT * FROM admins WHERE id != " . (int)$_SESSION['user_id'] . " ORDER BY role, nom_complet")->fetchAll();
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Personnel | École Belle Vue</title>
    <link rel="stylesheet" href="css/style.css?v=<?= time() ?>">
    <script src="https://unpkg.com/feather-icons"></script>
    <style>
        .dashboard-container { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: #0f172a; color: white; padding: 20px; }
        .main-content { flex: 1; padding: 40px; background: #f8fafc; }
        .table-container { background: white; border-radius: 15px; padding: 30px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { text-align: left; padding: 15px; background: #f1f5f9; color: #475569; font-weight: 600; font-size: 14px; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
        .badge { padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .badge-actif { background: #dcfce7; color: #166534; }
        .badge-attente { background: #fef3c7; color: #d97706; }
        .badge-suspendu { background: #fee2e2; color: #b91c1c; }
        .btn-action { padding: 6px 12px; border-radius: 8px; font-size: 12px; text-decoration: none; display: inline-block; font-weight: 600; transition: all 0.2s; margin-right: 5px; }
        .btn-primary { background: #3b82f6; color: white; }
        .btn-warning { background: #f59e0b; color: white; }
        .btn-danger { background: #ef4444; color: white; }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div style="text-align: center; margin-bottom: 40px;">
                <img src="logo.webp" alt="Logo" style="height: 50px; filter: brightness(0) invert(1);">
                <p style="font-size: 12px; color: #94a3b8; margin-top: 10px;">DIRECTION GÉNÉRALE</p>
            </div>
            <nav>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 10px;"><a href="dashboard_prefet.php" style="color: #94a3b8; text-decoration: none; display: flex; align-items: center; gap: 12px; padding: 12px;"><i data-feather="shield" style="width: 18px;"></i> Direction</a></li>
                    <li style="margin-bottom: 10px;"><a href="gestion_personnel_prefet.php" class="active" style="background: rgba(255,255,255,0.1); color: white; text-decoration: none; display: flex; align-items: center; gap: 12px; padding: 12px; border-radius: 8px;"><i data-feather="users" style="width: 18px;"></i> Gestion Personnel</a></li>
                    <li style="margin-bottom: 10px;"><a href="archives_ecole_prefet.php" style="color: #94a3b8; text-decoration: none; display: flex; align-items: center; gap: 12px; padding: 12px;"><i data-feather="database" style="width: 18px;"></i> Archives École</a></li>
                    <li style="margin-top: 60px;"><a href="logout.php" style="color: #fca5a5; text-decoration: none; display: flex; align-items: center; gap: 12px; padding: 12px;"><i data-feather="log-out" style="width: 18px;"></i> Déconnexion</a></li>
                </ul>
            </nav>
        </aside>
        
        <main class="main-content">
            <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
                <div>
                    <h1 style="font-size: 28px; color: #0f172a;">Gestion du Personnel</h1>
                    <p style="color: #64748b;">Administration complète des enseignants et secrétaires.</p>
                </div>
                <div style="background: white; padding: 10px 20px; border-radius: 30px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 10px;">
                    <div style="width: 32px; height: 32px; background: #fbbf24; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #020617; font-weight: bold;">P</div>
                    <span style="font-weight: 600; font-size: 14px;"><?= htmlspecialchars($_SESSION['nom_complet']) ?></span>
                </div>
            </header>

            <?php if($msg): ?>
                <div style="background: #dcfce7; border: 1px solid #bbf7d0; color: #166534; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
                    <i data-feather="check-circle" style="width: 18px; vertical-align: middle; margin-right: 5px;"></i> <?= $msg ?>
                </div>
            <?php endif; ?>

            <div class="table-container">
                <h3 style="color: #0f172a; margin-bottom: 20px;"><i data-feather="users"></i> Liste et Statuts du Personnel</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Nom Complet</th>
                            <th>Identifiant (Connexion)</th>
                            <th>Rôle</th>
                            <th>Statut Actuel</th>
                            <th>Actions d'Administration</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($personnel as $p): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($p['nom_complet']) ?></strong></td>
                            <td><?= htmlspecialchars($p['username']) ?></td>
                            <td><span style="background: #eef2ff; color: #4338ca; padding: 4px 8px; border-radius: 6px; font-size: 12px; font-weight: 600;"><?= ucfirst($p['role']) ?></span></td>
                            <td>
                                <?php
                                    $badge = 'badge-attente';
                                    if ($p['statut'] === 'Actif') $badge = 'badge-actif';
                                    if ($p['statut'] === 'Suspendu' || $p['statut'] === 'Refusé') $badge = 'badge-suspendu';
                                ?>
                                <span class="badge <?= $badge ?>"><?= htmlspecialchars($p['statut'] ?? 'Inconnu') ?></span>
                            </td>
                            <td>
                                <?php if ($p['statut'] !== 'Actif'): ?>
                                    <a href="?action=activer&id=<?= $p['id'] ?>" class="btn-action btn-primary">Activer</a>
                                <?php else: ?>
                                    <a href="?action=suspendre&id=<?= $p['id'] ?>" class="btn-action btn-warning">Suspendre</a>
                                <?php endif; ?>
                                <a href="?action=supprimer&id=<?= $p['id'] ?>" class="btn-action btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer définitivement ce compte ?')">Supprimer</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($personnel)): ?>
                            <tr><td colspan="5" style="text-align: center; color: #94a3b8; padding: 20px;">Aucun membre du personnel trouvé.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
    <script>feather.replace();</script>
</body>
</html>
