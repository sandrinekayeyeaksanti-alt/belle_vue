<?php
session_start();
require_once 'config.php';

// On vérifie que c'est bien un parent ou un élève connecté
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

$eleve_id = ($_SESSION['role'] === 'parent') ? $_SESSION['parent_id'] : $_SESSION['eleve_id'];
$eleve_nom = $_SESSION['eleve_nom'];

// Liste des tranches à payer
$frais_scolaires = [
    "1ère Tranche" => 150,
    "2ème Tranche" => 150,
    "3ème Tranche" => 150,
    "4ème Tranche" => 100,
    "5ème Tranche" => 100,
    "6ème Tranche" => 100,
    "7ème Tranche" => 80,
    "8ème Tranche" => 80,
    "9ème Tranche" => 80,
    "Frais Divers" => 50
];

// On récupère ce qui est déjà payé
$payes = [];
if (isset($pdo)) {
    $stmt = $pdo->prepare("SELECT type_frais FROM paiements WHERE eleve_id = ?");
    $stmt->execute([$eleve_id]);
    $payes = $stmt->fetchAll(PDO::FETCH_COLUMN);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Payer le Minerval | École Belle Vue</title>
    <link rel="stylesheet" href="css/style.css?v=<?= time() ?>">
    <script src="https://unpkg.com/feather-icons"></script>
    <style>
        .payment-container { max-width: 900px; margin: 40px auto; padding: 0 20px; }
        .fee-item { 
            background: white; border-radius: 12px; padding: 20px; margin-bottom: 15px; 
            display: flex; justify-content: space-between; align-items: center;
            border: 1px solid #e2e8f0; transition: all 0.2s;
        }
        .fee-item.paid { border-left: 5px solid #10b981; opacity: 0.8; }
        .fee-item.unpaid { border-left: 5px solid #f59e0b; cursor: pointer; }
        .fee-item.unpaid:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.05); border-color: #f59e0b; }
        
        .method-card { border: 2px solid #f1f5f9; border-radius: 12px; padding: 20px; cursor: pointer; transition: 0.3s; text-align: center; }
        .method-card:hover, .method-card.active { border-color: #0a1931; background: #f0f7ff; }
        .method-card i { margin-bottom: 10px; color: #0a1931; }
    </style>
</head>
<body style="background: #f8fafc;">

    <nav class="navbar">
        <div class="container" style="display: flex; justify-content: space-between; align-items: center;">
            <a href="portail.php" class="logo"><img src="logo.webp" alt="Logo" style="height: 40px;"></a>
            <h2 style="font-size: 18px; color: #0a1931;">Paiement des Frais Scolaires</h2>
            <a href="portail.php" class="btn btn-outline">Retour au Portail</a>
        </div>
    </nav>

    <div class="payment-container">
        <div style="margin-bottom: 30px;">
            <h1 style="font-size: 24px;">Règlement du Minerval</h1>
            <p style="color: #64748b;">Élève : <strong><?= htmlspecialchars($eleve_nom) ?></strong></p>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 350px; gap: 30px;">
            <!-- Liste des tranches -->
            <div>
                <h3 style="margin-bottom: 20px; font-size: 16px; color: #64748b; text-transform: uppercase; letter-spacing: 1px;">Tranches de l'année scolaire</h3>
                <?php foreach ($frais_scolaires as $nom => $montant): 
                    $is_paye = in_array($nom, $payes);
                ?>
                    <div class="fee-item <?= $is_paye ? 'paid' : 'unpaid' ?>" onclick="<?= $is_paye ? '' : "selectFee('$nom', $montant)" ?>">
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <div style="width: 40px; height: 40px; border-radius: 50%; background: <?= $is_paye ? '#dcfce7' : '#fff7ed' ?>; display: flex; align-items: center; justify-content: center; color: <?= $is_paye ? '#10b981' : '#f59e0b' ?>;">
                                <i data-feather="<?= $is_paye ? 'check' : 'clock' ?>"></i>
                            </div>
                            <div>
                                <strong style="display: block; font-size: 16px;"><?= $nom ?></strong>
                                <span style="font-size: 13px; color: #64748b;">Frais de scolarité obligatoires</span>
                            </div>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-size: 18px; font-weight: 800; color: #0a1931;"><?= $montant ?> $ USD</div>
                            <span style="font-size: 11px; font-weight: 700; color: <?= $is_paye ? '#10b981' : '#f59e0b' ?>;"><?= $is_paye ? 'DÉJÀ PAYÉ' : 'À RÉGLER' ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Panier de paiement -->
            <div style="position: sticky; top: 100px; height: fit-content;">
                <div class="card" style="padding: 25px; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
                    <h3 style="margin-bottom: 20px;">Finaliser le paiement</h3>
                    <div id="selected-fee-box" style="padding: 15px; background: #f8fafc; border-radius: 10px; margin-bottom: 20px; border: 1px dashed #cbd5e1; text-align: center;">
                        <p style="color: #64748b; font-size: 14px;">Sélectionnez une tranche à gauche pour payer</p>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 20px;">
                        <div class="method-card active" id="method-card" onclick="selectMethod('card')">
                            <i data-feather="credit-card"></i><br><small>Carte / Visa</small>
                        </div>
                        <div class="method-card" id="method-momo" onclick="selectMethod('momo')">
                            <i data-feather="smartphone"></i><br><small>Mobile Money</small>
                        </div>
                    </div>

                    <form action="traitement_paiement_minerval.php" method="POST" id="paymentForm">
                        <input type="hidden" name="type_frais" id="input-frais">
                        <input type="hidden" name="montant" id="input-montant">
                        <input type="hidden" name="methode" id="input-methode" value="card">

                        <div id="card-fields">
                            <div class="form-group" style="margin-bottom: 15px;">
                                <label style="font-size: 12px; font-weight: 600;">Numéro de Carte</label>
                                <input type="text" class="form-control" placeholder="**** **** **** ****">
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                                <div class="form-group"><label style="font-size: 12px;">Expire</label><input type="text" class="form-control" placeholder="MM/YY"></div>
                                <div class="form-group"><label style="font-size: 12px;">CVC</label><input type="password" class="form-control" placeholder="***"></div>
                            </div>
                        </div>

                        <div id="momo-fields" style="display: none;">
                            <div class="form-group">
                                <label style="font-size: 12px; font-weight: 600;">Numéro de téléphone</label>
                                <input type="tel" class="form-control" placeholder="+243 ...">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary" id="btn-payer" disabled style="width: 100%; margin-top: 25px; padding: 15px; font-weight: bold; background: #0a1931;">
                            CONFIRMER LE PAIEMENT
                        </button>
                    </form>
                    <p style="font-size: 11px; color: #94a3b8; text-align: center; margin-top: 15px;">Paiement sécurisé par cryptage SSL 256 bits.</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        feather.replace();

        function selectFee(nom, montant) {
            document.getElementById('selected-fee-box').innerHTML = `
                <strong style="font-size: 18px; color: #0a1931;">${nom}</strong>
                <div style="font-size: 24px; font-weight: 800; color: #f59e0b; margin-top: 5px;">${montant} $ USD</div>
            `;
            document.getElementById('input-frais').value = nom;
            document.getElementById('input-montant').value = montant;
            document.getElementById('btn-payer').disabled = false;
            document.getElementById('btn-payer').innerText = `PAYER ${montant} $ USD`;
        }

        function selectMethod(method) {
            document.querySelectorAll('.method-card').forEach(c => c.classList.remove('active'));
            if(method === 'card') {
                document.getElementById('method-card').classList.add('active');
                document.getElementById('card-fields').style.display = 'block';
                document.getElementById('momo-fields').style.display = 'none';
            } else {
                document.getElementById('method-momo').classList.add('active');
                document.getElementById('card-fields').style.display = 'none';
                document.getElementById('momo-fields').style.display = 'block';
            }
            document.getElementById('input-methode').value = method;
        }
    </script>
</body>
</html>
