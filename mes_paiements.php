<?php
session_start();
require_once 'config.php';

// Vérification de la session parent
if (!isset($_SESSION['parent_id'])) {
    header("Location: login.php");
    exit();
}

$parent_id = $_SESSION['parent_id'];
$parent_nom = $_SESSION['parent_nom'];
$eleve_nom = $_SESSION['eleve_nom'];

$eleve_info = null;

if (isset($pdo)) {
    try {
        // Infos élève
        $stmt_eleve = $pdo->prepare("
            SELECT e.*, c.nom as classe_nom, c.niveau, c.option_nom 
            FROM eleves e
            LEFT JOIN classes c ON e.classe_id = c.id
            WHERE e.id = :id
        ");
        $stmt_eleve->execute([':id' => $parent_id]);
        $eleve_info = $stmt_eleve->fetch();
        
    } catch(PDOException $e) {
        $error = "Erreur de récupération des données.";
    }
}

if (!$eleve_info) {
    echo "Dossier introuvable.";
    exit();
}

// Logique des frais
$classe_nom = strtolower($eleve_info['classe_nom'] ?? '');
$ecole_provenance = trim($eleve_info['ecole_provenance'] ?? '');

$frais_annuel = 1455; // Par défaut
$test_admission = 0;
$premiere_tranche = 135;

// Si 6ème des humanités (ou 4ème des humanités dans le nouveau système)
if (strpos($classe_nom, '6ème') !== false || strpos($classe_nom, '6eme') !== false || strpos($classe_nom, '4ème humanites') !== false || strpos($classe_nom, '4eme humanites') !== false) {
    $frais_annuel = 1750;
}

// Si 5ème des humanités (ou 3ème des humanités) et nouveau (ecole de provenance non vide)
if ((strpos($classe_nom, '5ème') !== false || strpos($classe_nom, '5eme') !== false || strpos($classe_nom, '3ème humanites') !== false || strpos($classe_nom, '3eme humanites') !== false) && !empty($ecole_provenance)) {
    $test_admission = 20;
}

$total_a_payer = $frais_annuel + $test_admission;
$reste_a_payer = $total_a_payer - $premiere_tranche;

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Paiements - École Belle Vue</title>
    <link rel="stylesheet" href="css/style.css?v=<?= time() ?>">
    <script src="https://unpkg.com/feather-icons"></script>
    <style>
        .receipt-card {
            background: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            max-width: 800px;
            margin: 0 auto;
            position: relative;
        }
        .receipt-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, var(--primary-blue), var(--secondary-blue));
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
        }
        .receipt-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px dashed #cbd5e1;
            padding-bottom: 25px;
            margin-bottom: 25px;
        }
        .receipt-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .receipt-table th, .receipt-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #f1f5f9;
        }
        .receipt-table th {
            background: #f8fafc;
            color: var(--text-medium);
            font-weight: 500;
            text-transform: uppercase;
            font-size: 13px;
        }
        .receipt-table td.amount {
            text-align: right;
            font-weight: 600;
            font-size: 16px;
        }
        .receipt-table th.amount {
            text-align: right;
        }
        .total-row {
            background: #eff6ff;
            font-weight: bold;
        }
        .total-row td {
            border-bottom: none;
            color: var(--primary-blue);
        }
        .btn-print {
            background: var(--text-dark);
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            transition: all 0.3s;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .btn-print:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }
        @media print {
            body { background: white !important; }
            .sidebar, .navbar, .btn-print, .bg-video-container { display: none !important; }
            .dashboard-layout { display: block; margin: 0; padding: 0; }
            main { padding: 0; }
            .receipt-card { box-shadow: none; border: 1px solid #cbd5e1; padding: 20px; }
            .receipt-card::before { display: none; }
        }
    </style>
</head>
<body style="background: transparent;">

    <!-- Background Video -->
    <div class="bg-video-container">
        <video autoplay muted loop playsinline>
            <source src="video_belle_vue.mp4" type="video/mp4">
        </video>
    </div>

    <!-- Navbar -->
    <nav class="navbar" style="position: fixed; width: 100%; top: 0; z-index: 1000;">
        <div class="container" style="display: flex; justify-content: space-between; align-items: center;">
            <a href="index.php" class="logo"><img src="logo.webp" alt="Logo Belle Vue"></a>
            <div style="display: flex; align-items: center; gap: 20px;">
                <span style="font-weight: 500; font-size: 14px; background: white; padding: 8px 15px; border-radius: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                    <i data-feather="user" style="width: 16px; margin-right: 5px; vertical-align: text-bottom;"></i> 
                    Famille <?= htmlspecialchars($parent_nom) ?>
                </span>
                <a href="logout.php" class="btn btn-outline" style="padding: 8px 15px; font-size: 14px;">Déconnexion</a>
            </div>
        </div>
    </nav>

    <div class="container dashboard-layout" style="margin-top: 100px;">
        <!-- Sidebar -->
        <aside class="sidebar" style="background: white; border-radius: var(--radius-lg); padding: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
            <ul class="sidebar-nav">
                <li><a href="portail.php"><i data-feather="grid"></i> Tableau de bord</a></li>
                <li><a href="suivi_cursus.php"><i data-feather="trending-up"></i> Suivi de Cursus</a></li>
                <li><a href="#"><i data-feather="file-text"></i> Bulletins & Points</a></li>
                <li><a href="mes_paiements.php" class="active" style="background: var(--light-blue); color: var(--primary-blue); font-weight: 500;"><i data-feather="credit-card"></i> Mes Paiements</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; background: white; padding: 20px; border-radius: var(--radius-lg); box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
                <h2 style="font-size: 24px; display: flex; align-items: center; gap: 10px;">
                    <i data-feather="file-text" style="color: var(--primary-blue);"></i>
                    Bordereau des <span style="color: var(--primary-blue);">Frais Scolaires</span>
                </h2>
                <button onclick="window.print()" class="btn-print"><i data-feather="printer" style="width: 16px;"></i> Imprimer le Reçu</button>
            </div>

            <div class="receipt-card">
                <div class="receipt-header">
                    <div>
                        <h3 style="color: var(--primary-blue); font-family: 'Outfit', sans-serif; font-size: 24px; font-weight: 700;">École Belle Vue</h3>
                        <p style="font-size: 14px; color: var(--text-medium); margin-top: 5px;">Lubumbashi, RDC<br>Année Scolaire 2026-2027</p>
                    </div>
                    <div style="text-align: right;">
                        <div style="background: #e0f2fe; color: #0369a1; padding: 8px 15px; border-radius: 20px; font-size: 14px; font-weight: 600; display: inline-block; margin-bottom: 12px; border: 1px solid #bae6fd;">
                            Facture #<?= sprintf('%05d', $parent_id) ?>
                        </div>
                        <p style="font-size: 15px; margin-bottom: 5px;"><strong>Élève :</strong> <?= htmlspecialchars($eleve_nom) ?></p>
                        <p style="font-size: 14px; color: var(--text-medium);"><strong>Classe :</strong> <?= htmlspecialchars($eleve_info['classe_nom']) ?> <?= htmlspecialchars($eleve_info['option_nom']) ?></p>
                    </div>
                </div>

                <div style="margin-bottom: 30px;">
                    <h4 style="font-size: 18px; margin-bottom: 10px; color: var(--text-dark);">Détails de la facturation</h4>
                    <p style="font-size: 14px; color: var(--text-medium); line-height: 1.6;">
                        Ce bordereau présente le résumé des frais scolaires pour l'année en cours. Il tient compte de la classe de l'élève, des frais d'admission éventuels et de la première tranche payée lors de l'inscription.
                    </p>
                </div>

                <table class="receipt-table">
                    <thead>
                        <tr>
                            <th>Description des frais</th>
                            <th class="amount">Montant (USD)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <strong style="font-size: 15px;">Frais scolaires annuels</strong>
                                <br><span style="font-size: 13px; color: var(--text-medium);">Base annuelle pour la classe de <?= htmlspecialchars($eleve_info['classe_nom']) ?></span>
                            </td>
                            <td class="amount"><?= number_format($frais_annuel, 2) ?> $</td>
                        </tr>
                        <?php if($test_admission > 0): ?>
                        <tr>
                            <td>
                                <strong style="font-size: 15px;">Test d'admission</strong>
                                <br><span style="font-size: 13px; color: var(--text-medium);">Frais applicables aux nouveaux élèves</span>
                            </td>
                            <td class="amount"><?= number_format($test_admission, 2) ?> $</td>
                        </tr>
                        <?php endif; ?>
                        
                        <tr class="total-row">
                            <td style="text-align: right; padding-right: 20px;">TOTAL À PAYER POUR L'ANNÉE :</td>
                            <td class="amount" style="font-size: 20px;"><?= number_format($total_a_payer, 2) ?> $</td>
                        </tr>
                    </tbody>
                </table>

                <div style="margin-top: 40px; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
                    <div style="background: #f8fafc; padding: 15px 20px; border-bottom: 1px solid #e2e8f0;">
                        <h4 style="font-size: 16px; color: var(--text-dark); display: flex; align-items: center; gap: 8px;">
                            <i data-feather="pie-chart" style="width: 18px; color: var(--primary-blue);"></i>
                            Situation des Paiements
                        </h4>
                    </div>
                    <table class="receipt-table" style="margin-top: 0;">
                        <tr>
                            <td style="width: 70%; padding: 20px;">
                                <strong style="font-size: 15px;">Première tranche payée à l'inscription</strong> 
                                <span style="background: #dcfce7; color: #166534; padding: 4px 8px; border-radius: 12px; font-size: 12px; margin-left: 10px; font-weight: 600;">Validé <i data-feather="check" style="width: 12px; vertical-align: text-top;"></i></span>
                            </td>
                            <td class="amount" style="color: #166534; padding: 20px;">- <?= number_format($premiere_tranche, 2) ?> $</td>
                        </tr>
                        <tr style="background: #fffbeb;">
                            <td style="text-align: right; padding: 20px;"><strong style="font-size: 16px; color: #92400e;">Reste à payer (réparti sur l'année) :</strong></td>
                            <td class="amount" style="color: #b45309; font-weight: bold; font-size: 22px; padding: 20px;"><?= number_format($reste_a_payer, 2) ?> $</td>
                        </tr>
                    </table>
                </div>

                <div style="margin-top: 40px; text-align: center; font-size: 13px; color: var(--text-medium); border-top: 1px solid #e2e8f0; padding-top: 20px;">
                    <p>Document généré informatiquement par le système de gestion de l'École Belle Vue.</p>
                    <p>Pour tout paiement supplémentaire, veuillez vous référer à la direction financière de l'établissement.</p>
                </div>
            </div>
        </main>
    </div>

    <script src="js/main.js"></script>
    <script>
        feather.replace();
    </script>
</body>
</html>
