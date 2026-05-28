<?php
session_start();
require_once 'config.php';

// CONFIGURATION FLUTTERWAVE
$SECRET_KEY = "VOTRE_SECRET_KEY_ICI"; // La même clé que précédemment

if (isset($_GET['status']) && $_GET['status'] === 'successful') {
    $transaction_id = $_GET['transaction_id'];
    $tx_ref = $_GET['tx_ref'];

    // 1. Vérification de la transaction auprès de Flutterwave
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => "https://api.flutterwave.com/v3/transactions/$transaction_id/verify",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => array(
            "Authorization: Bearer $SECRET_KEY",
            "Content-Type: application/json"
        ),
    ));
    $response = curl_exec($curl);
    curl_close($curl);
    $res = json_decode($response);

    if ($res->status === 'success' && $res->data->status === 'successful') {
        $amount = $res->data->amount;
        $currency = $res->data->currency;
        $eleve_id = $res->data->meta->eleve_id;
        $type_frais = $res->data->meta->type_frais;

        if (isset($pdo)) {
            // 2. Enregistrement en base de données
            $stmt = $pdo->prepare("INSERT INTO paiements (eleve_id, montant, date_paiement, type_frais, methode_paiement, reference_transaction) VALUES (?, ?, NOW(), ?, ?, ?)");
            $stmt->execute([$eleve_id, $amount, $type_frais, 'Flutterwave', $tx_ref]);

            // 3. Redirection vers le portail avec succès
            header("Location: portail.php?payment_success=1&frais=" . urlencode($type_frais));
            exit();
        }
    }
}

// Si on arrive ici, c'est qu'il y a eu un problème
header("Location: portail.php?payment_error=1");
exit();
