<?php
require_once 'config.php';

try {
    echo "<h2>Réinitialisation forcée du compte de test...</h2>";
    
    $pin_brut = "1234";
    $pin_hash = password_hash($pin_brut, PASSWORD_DEFAULT);
    
    // On met à jour l'élève 'Mutombo' s'il existe, sinon on le crée proprement
    $check = $pdo->prepare("SELECT id FROM eleves WHERE nom = 'Mutombo'");
    $check->execute();
    $eleve = $check->fetch();
    
    if ($eleve) {
        $stmt = $pdo->prepare("UPDATE eleves SET code_pin = :pin, tuteur_tel = '0990000000' WHERE id = :id");
        $stmt->execute([':pin' => $pin_hash, ':id' => $eleve['id']]);
        echo "<p style='color:green;'>Compte 'Mutombo' mis à jour avec le PIN 1234.</p>";
    } else {
        // S'assurer qu'une classe existe
        $classe = $pdo->query("SELECT id FROM classes LIMIT 1")->fetch();
        $classe_id = $classe ? $classe['id'] : 1;
        
        $sql = "INSERT INTO eleves (nom, post_nom_prenom, lieu_date_naissance, sexe, classe_id, tuteur_nom, tuteur_tel, tuteur_adresse, statut_paiement, code_pin) 
                VALUES ('Mutombo', 'Kanda Emmanuel', 'Lubumbashi', 'M', :classe_id, 'Jean Mutombo', '0990000000', 'Lubumbashi', 'Payé', :pin)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':classe_id' => $classe_id, ':pin' => $pin_hash]);
        echo "<p style='color:green;'>Compte 'Mutombo' créé à neuf avec le PIN 1234.</p>";
    }
    
    echo "<h3>Informations de connexion garanties :</h3>";
    echo "<ul>
            <li>Type : <strong>Élève / Étudiant</strong></li>
            <li>Identifiant : <strong style='color:blue;'>Mutombo</strong></li>
            <li>Code PIN : <strong style='color:blue;'>1234</strong></li>
          </ul>";
    echo "<p>Veuillez copier/coller ces informations exactement comme affichées.</p>";
    echo "<br><a href='login.php' style='font-size: 20px; font-weight: bold;'>Cliquer ici pour retourner à la connexion</a>";

} catch (Exception $e) {
    echo "<h1 style='color:red;'>Erreur</h1>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?>
