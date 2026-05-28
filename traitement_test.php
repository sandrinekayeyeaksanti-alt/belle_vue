<?php
session_start();
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['eleve_id'])) {
    $eleve_id = $_SESSION['eleve_id'];
    
    // Réponses correctes
    $answers = [
        'q1' => '32',
        'q2' => 'magnifique',
        'q3' => '50',
        'q4' => 'kinshasa'
    ];

    $score = 0;
    $total = count($answers);

    foreach ($answers as $q => $correct) {
        if (isset($_POST[$q]) && $_POST[$q] === $correct) {
            $score++;
        }
    }

    if (isset($pdo)) {
        try {
            $stmt = $pdo->prepare("UPDATE eleves SET score_test = ?, total_test = ? WHERE id = ?");
            $stmt->execute([$score, $total, $eleve_id]);

            // Redirection vers une page de succès ou le portail
            header("Location: portail.php?test_success=1&score=$score&total=$total");
            exit();
        } catch(PDOException $e) {
            echo "Erreur lors de l'enregistrement du résultat : " . $e->getMessage();
        }
    }
} else {
    header("Location: inscription.php");
    exit();
}
