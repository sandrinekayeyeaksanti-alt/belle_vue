<?php
session_start();
require_once 'config.php';

// Vérification du rôle Enseignant
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'enseignant') {
    header("Location: login_enseignant.php");
    exit();
}

$prof_id = $_SESSION['user_id'];

// Récupération de la classe dont il est titulaire (si applicable)
$classe_titulaire = null;
if (isset($pdo)) {
    $stmt = $pdo->prepare("SELECT c.* FROM classes c JOIN admins a ON a.classe_id = c.id WHERE a.id = :id");
    $stmt->execute(['id' => $prof_id]);
    $classe_titulaire = $stmt->fetch();
}

// Récupération des cours dispensés par ce prof
$mes_cours = [];
if (isset($pdo)) {
    $stmt = $pdo->prepare("SELECT co.*, cl.nom as classe_nom FROM cours co JOIN classes cl ON co.classe_id = cl.id WHERE co.enseignant_id = :id");
    $stmt->execute(['id' => $prof_id]);
    $mes_cours = $stmt->fetchAll();
}

// Action: Enregistrer les présences (Exemple simplifié)
if (isset($_POST['action']) && $_POST['action'] == 'presence') {
    // Logique d'enregistrement des présences ici
    $success_msg = "Présences enregistrées avec succès.";
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Espace Enseignant | École Belle Vue</title>
    <link rel="stylesheet" href="css/style.css?v=<?= time() ?>">
    <script src="https://unpkg.com/feather-icons"></script>
    <style>
        .dashboard-container { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: #831843; color: white; padding: 20px; }
        .main-content { flex: 1; padding: 40px; background: #fff1f2; }
        .card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); margin-bottom: 25px; }
        .course-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; }
        .course-card { background: white; padding: 20px; border-radius: 12px; border-left: 5px solid #db2777; }
        .btn-prof { background: #db2777; color: white; padding: 8px 15px; border-radius: 8px; text-decoration: none; font-size: 13px; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 12px; background: #fce7f3; color: #831843; }
        td { padding: 12px; border-bottom: 1px solid #fce7f3; }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <h2 style="margin-bottom: 30px;">Belle Vue <span style="font-weight: 300;">Prof</span></h2>
            <nav>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 15px;"><a href="dashboard_enseignant.php" style="color: white; text-decoration: none; display: flex; align-items: center; gap: 10px;"><i data-feather="home"></i> Mon Espace</a></li>
                    <li style="margin-bottom: 15px;"><a href="appel_presences.php" style="color: #fbcfe8; text-decoration: none; display: flex; align-items: center; gap: 10px;"><i data-feather="check-square"></i> Appel / Présences</a></li>
                    <li style="margin-bottom: 15px;"><a href="saisie_notes.php" style="color: #fbcfe8; text-decoration: none; display: flex; align-items: center; gap: 10px;"><i data-feather="edit-3"></i> Saisie des Notes</a></li>
                    <li style="margin-top: 50px;"><a href="logout.php" style="color: #fecaca; text-decoration: none; display: flex; align-items: center; gap: 10px;"><i data-feather="log-out"></i> Déconnexion</a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                <h1>Tableau de bord Enseignant</h1>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <span class="badge" style="background: #fdf2f8; color: #9d174d; padding: 5px 15px; border-radius: 20px;">
                        <?= $classe_titulaire ? "Titulaire : " . htmlspecialchars($classe_titulaire['nom']) : "Enseignant" ?>
                    </span>
                </div>
            </header>

            <div class="card">
                <h3><i data-feather="book"></i> Mes Cours & Classes</h3>
                <div class="course-grid" style="margin-top: 15px;">
                    <?php foreach ($mes_cours as $cours): ?>
                    <div class="course-card">
                        <h4 style="margin: 0; color: #831843;"><?= htmlspecialchars($cours['nom']) ?></h4>
                        <p style="font-size: 14px; color: #64748b; margin: 5px 0 15px;"><?= htmlspecialchars($cours['classe_nom']) ?></p>
                        <div style="display: flex; gap: 10px;">
                            <a href="appel_presences.php?cours_id=<?= $cours['id'] ?>" class="btn-prof">Faire l'appel</a>
                            <a href="saisie_notes.php?cours_id=<?= $cours['id'] ?>" class="btn-prof" style="background: #be185d;">Noter</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php if (empty($mes_cours)): ?>
                    <p style="color: #94a3b8;">Aucun cours ne vous est encore affecté.</p>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($classe_titulaire): ?>
            <div class="card">
                <h3><i data-feather="users"></i> Ma Classe (<?= htmlspecialchars($classe_titulaire['nom']) ?>)</h3>
                <p style="font-size: 14px; color: #64748b; margin-bottom: 20px;">Liste des élèves sous votre responsabilité en tant que titulaire.</p>
                <table>
                    <thead>
                        <tr>
                            <th>Nom de l'élève</th>
                            <th>Sexe</th>
                            <th>Statut Paiement</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $stmt = $pdo->prepare("SELECT * FROM eleves WHERE classe_id = :cid AND statut_inscription = 'Validé'");
                        $stmt->execute(['cid' => $classe_titulaire['id']]);
                        $eleves = $stmt->fetchAll();
                        foreach ($eleves as $eleve):
                        ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($eleve['nom'] . ' ' . $eleve['post_nom_prenom']) ?></strong></td>
                            <td><?= $eleve['sexe'] ?></td>
                            <td><span style="color: <?= $eleve['statut_paiement'] == 'Payé' ? 'green' : 'orange' ?>;"><?= $eleve['statut_paiement'] ?></span></td>
                            <td><a href="#" style="color: #db2777; font-size: 12px; text-decoration: none;">Fiche Profil</a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </main>
    </div>
    <script>feather.replace();</script>
</body>
</html>
