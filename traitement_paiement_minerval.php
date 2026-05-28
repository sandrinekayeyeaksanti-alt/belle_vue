<?php
session_start();
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['role'])) {
    $eleve_id = ($_SESSION['role'] === 'parent') ? $_SESSION['parent_id'] : $_SESSION['eleve_id'];
    $type_frais = $_POST['type_frais'];
    $montant = $_POST['montant'];
    $email = "parent_" . $eleve_id . "@bellevue.com"; // Email simulé ou réel de la session
    $reference = "BELLEVUE-" . strtoupper(substr(md5(time()), 0, 10));

    // CONFIGURATION FLUTTERWAVE
    $SECRET_KEY = "VOTRE_SECRET_KEY_ICI"; // À remplacer par votre clé réelle

    $request = [
        'tx_ref' => $reference,
        'amount' => $montant,
        'currency' => 'USD',
        'payment_options' => 'card,mobilemoney_franco', // Cartes et Mobile Money (RDC/Afrique)
        'redirect_url' => 'http://localhost/PROJET_aksanti/validation_paiement.php',
        'customer' => [
            'email' => $email,
            'name' => $_SESSION['eleve_nom']
        ],
        'meta' => [
            'eleve_id' => $eleve_id,
            'type_frais' => $type_frais
        ],
        'customizations' => [
            'title' => 'École Belle Vue - Minerval',
            'description' => 'Paiement ' . $type_frais,
            'logo' => 'http://localhost/PROJET_aksanti/logo.webp'
        ]
    ];

    // Appel API Flutterwave via cURL
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => "https://api.flutterwave.com/v3/payments",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => json_encode($request),
        CURLOPT_HTTPHEADER => array(
            "Authorization: Bearer $SECRET_KEY",
            "Content-Type: application/json"
        ),
    ));

    $response = curl_exec($curl);
    curl_close($curl);
    
    $res = json_decode($response);

    if ($res->status === 'success') {
        // Rediriger le parent vers la page de paiement sécurisée de Flutterwave
        header("Location: " . $res->data->link);
        exit();
    } else {
        echo "Erreur d'initialisation du paiement : " . ($res->message ?? 'Erreur inconnue');
    }
}
 else {
    header("Location: portail.php");
    exit();
}
