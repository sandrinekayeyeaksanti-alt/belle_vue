<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['eleve_id'])) {
    header("Location: inscription.php");
    exit();
}

$eleve_id = $_SESSION['eleve_id'];
$eleve_nom = $_SESSION['eleve_nom'] ?? 'Candidat';

// On vérifie si l'élève a déjà passé le test
$stmt = $pdo->prepare("SELECT score_test FROM eleves WHERE id = ?");
$stmt->execute([$eleve_id]);
$res = $stmt->fetch();
if ($res && $res['score_test'] !== null) {
    header("Location: portail.php?test_done=1");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test d'Admission | École Belle Vue</title>
    <link rel="stylesheet" href="css/style.css?v=<?= time() ?>">
    <script src="https://unpkg.com/feather-icons"></script>
    <style>
        body { background: #f0f4f8; font-family: 'Inter', sans-serif; }
        .test-header { background: #0a1931; color: white; padding: 20px 0; position: sticky; top: 0; z-index: 100; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .test-container { max-width: 800px; margin: 40px auto; padding: 0 20px; }
        .question-card { background: white; border-radius: 16px; padding: 30px; margin-bottom: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; }
        .question-text { font-size: 18px; font-weight: 700; color: #0a1931; margin-bottom: 20px; display: flex; gap: 10px; }
        .options-grid { display: grid; grid-template-columns: 1fr; gap: 12px; }
        .option-item { 
            border: 2px solid #f1f5f9; border-radius: 10px; padding: 15px; cursor: pointer; transition: all 0.2s; 
            display: flex; align-items: center; gap: 12px; font-weight: 500; color: #475569;
        }
        .option-item:hover { border-color: #f59e0b; background: #fffbeb; }
        .option-item input { width: 20px; height: 20px; cursor: pointer; accent-color: #f59e0b; }
        .option-item.selected { border-color: #f59e0b; background: #fffbeb; color: #92400e; }
        
        .timer-box { background: #f59e0b; color: #0a1931; padding: 10px 20px; border-radius: 50px; font-weight: 800; display: flex; align-items: center; gap: 8px; }
    </style>
</head>
<body>

    <header class="test-header">
        <div class="container" style="display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 15px;">
                <img src="logo.webp" alt="Logo" style="height: 40px;">
                <div>
                    <h2 style="font-size: 18px; margin: 0;">Test d'Admission en Ligne</h2>
                    <p style="font-size: 12px; opacity: 0.8; margin: 0;">Candidat : <?= htmlspecialchars($eleve_nom) ?></p>
                </div>
            </div>
            <div class="timer-box">
                <i data-feather="clock"></i>
                <span id="timer">15:00</span>
            </div>
        </div>
    </header>

    <div class="test-container">
        <form id="testForm" action="traitement_test.php" method="POST">
            
            <!-- Question 1: Logique -->
            <div class="question-card">
                <div class="question-text">
                    <span style="color: #f59e0b;">01.</span>
                    Complétez la suite : 2, 4, 8, 16, ... ?
                </div>
                <div class="options-grid">
                    <label class="option-item"><input type="radio" name="q1" value="20" required> 20</label>
                    <label class="option-item"><input type="radio" name="q1" value="24"> 24</label>
                    <label class="option-item"><input type="radio" name="q1" value="32"> 32</label>
                    <label class="option-item"><input type="radio" name="q1" value="64"> 64</label>
                </div>
            </div>

            <!-- Question 2: Français -->
            <div class="question-card">
                <div class="question-text">
                    <span style="color: #f59e0b;">02.</span>
                    Quel est le synonyme de "Sublime" ?
                </div>
                <div class="options-grid">
                    <label class="option-item"><input type="radio" name="q2" value="moyen" required> Moyen</label>
                    <label class="option-item"><input type="radio" name="q2" value="magnifique"> Magnifique</label>
                    <label class="option-item"><input type="radio" name="q2" value="sombre"> Sombre</label>
                    <label class="option-item"><input type="radio" name="q2" value="petit"> Petit</label>
                </div>
            </div>

            <!-- Question 3: Math -->
            <div class="question-card">
                <div class="question-text">
                    <span style="color: #f59e0b;">03.</span>
                    Combien font (15 x 3) + 5 ?
                </div>
                <div class="options-grid">
                    <label class="option-item"><input type="radio" name="q3" value="45" required> 45</label>
                    <label class="option-item"><input type="radio" name="q3" value="50"> 50</label>
                    <label class="option-item"><input type="radio" name="q3" value="55"> 55</label>
                    <label class="option-item"><input type="radio" name="q3" value="60"> 60</label>
                </div>
            </div>

            <!-- Question 4: Culture Générale -->
            <div class="question-card">
                <div class="question-text">
                    <span style="color: #f59e0b;">04.</span>
                    Quelle est la capitale de la RD Congo ?
                </div>
                <div class="options-grid">
                    <label class="option-item"><input type="radio" name="q4" value="lubumbashi" required> Lubumbashi</label>
                    <label class="option-item"><input type="radio" name="q4" value="goma"> Goma</label>
                    <label class="option-item"><input type="radio" name="q4" value="kinshasa"> Kinshasa</label>
                    <label class="option-item"><input type="radio" name="q4" value="kisangani"> Kisangani</label>
                </div>
            </div>

            <div style="text-align: center; padding-bottom: 50px;">
                <button type="submit" class="btn btn-primary" style="background: #0a1931; padding: 20px 60px; font-size: 18px; border: 2px solid #f59e0b;">
                    Terminer et Soumettre l'Examen
                </button>
            </div>

        </form>
    </div>

    <script>
        feather.replace();

        // Timer Logic
        let timeLeft = 15 * 60; // 15 minutes
        const timerElement = document.getElementById('timer');

        const countdown = setInterval(() => {
            let minutes = Math.floor(timeLeft / 60);
            let seconds = timeLeft % 60;
            timerElement.innerText = `${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;
            
            if (timeLeft <= 0) {
                clearInterval(countdown);
                alert("Temps écoulé ! Votre test va être soumis automatiquement.");
                document.getElementById('testForm').submit();
            }
            timeLeft--;
        }, 1000);

        // Styling selection
        document.querySelectorAll('.option-item').forEach(item => {
            item.addEventListener('click', () => {
                const name = item.querySelector('input').name;
                document.querySelectorAll(`input[name="${name}"]`).forEach(input => {
                    input.parentElement.classList.remove('selected');
                });
                item.classList.add('selected');
            });
        });
    </script>
</body>
</html>
