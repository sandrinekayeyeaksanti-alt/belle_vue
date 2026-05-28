<?php
require_once 'config.php';

try {
    echo "<h2>Verification des comptes Eleves...</h2>";
    
    // 1. Lister les eleves existants
    $stmt = $pdo->query("SELECT id, nom, tuteur_tel FROM eleves LIMIT 5");
    $eleves = $stmt->fetchAll();
    
    if (empty($eleves)) {
        echo "<p style='color:orange;'>Aucun eleve trouve. Creation d'un compte de test...</p>";
        
        $pin_hash = password_hash("1234", PASSWORD_DEFAULT);
        
        // S'assurer qu'une classe existe
        $classe = $pdo->query("SELECT id FROM classes LIMIT 1")->fetch();
        $classe_id = $classe ? $classe['id'] : 1;
        
        $sql = "INSERT INTO eleves (nom, post_nom_prenom, lieu_date_naissance, sexe, classe_id, tuteur_nom, tuteur_tel, tuteur_adresse, statut_paiement, code_pin) 
                VALUES ('Mutombo', 'Kanda Emmanuel', 'Lubumbashi', 'M', :classe_id, 'Jean Mutombo', '0990000000', 'Lubumbashi', 'Payé', :pin)";
        
        $stmt_ins = $pdo->prepare($sql);
        $stmt_ins->execute([':classe_id' => $classe_id, ':pin' => $pin_hash]);
        
        echo "<p style='color:green;'>Compte de test cree avec succes !</p>";
        echo "<ul><li>Nom : <strong>Mutombo</strong></li><li>Tel : <strong>0990000000</strong></li><li>PIN : <strong>1234</strong></li></ul>";
    } else {
        echo "<p>Comptes disponibles pour connexion :</p><ul>";
        foreach ($eleves as $e) {
            echo "<li>Nom: <strong>" . $e['nom'] . "</strong> ou Tel: <strong>" . $e['tuteur_tel'] . "</strong> (PIN: celui defini a l'inscription)</li>";
        }
        echo "</ul>";
    }
    
    echo "<br><a href='login.php'>Retourner a la connexion</a>";

} catch (Exception $e) {
    echo "<h1 style='color:red;'>Erreur</h1>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?>
