<?php
require_once 'config.php';

try {
    $pdo->exec("SET FOREIGN_KEY_CHECKS=0;");
    $pdo->exec("TRUNCATE TABLE horaires;");
    $pdo->exec("TRUNCATE TABLE cours;");
    $pdo->exec("SET FOREIGN_KEY_CHECKS=1;");

    $classes = $pdo->query("SELECT * FROM classes")->fetchAll();
    
    $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi'];

    // Définition des matières par niveau
    $matieres_maternelle = ['Dessin', 'Langage', 'Psychomotricité', 'Chant & Poésie', 'Éveil', 'Jeux de construction', 'Coloriage'];
    $matieres_primaire = ['Mathématiques', 'Français', 'Sciences Naturelles', 'Histoire & Géographie', 'Religion / Morale', 'Éducation Physique', 'Anglais de base', 'Dessin'];
    $matieres_secondaire_base = ['Mathématiques', 'Français', 'Anglais', 'Physique', 'Chimie', 'Biologie', 'Histoire', 'Géographie', 'Informatique', 'Éducation Civique', 'Éducation Physique'];
    
    // Options
    $matieres_literaire = ['Littérature', 'Latin', 'Français', 'Anglais', 'Histoire', 'Philosophie', 'Mathématiques de base'];
    $matieres_hp = ['Pédagogie', 'Psychologie', 'Méthodologie', 'Français', 'Mathématiques', 'Sciences exactes'];
    $matieres_scientifique = ['Mathématiques Approfondies', 'Physique', 'Chimie', 'Informatique', 'Français', 'Anglais', 'Dessin Scientifique'];
    $matieres_bio_chimie = ['Biologie', 'Chimie Approfondie', 'Anatomie', 'Physique', 'Mathématiques', 'Français', 'Anglais'];
    $matieres_commerciale = ['Comptabilité', 'Droit Commercial', 'Économie', 'Mathématiques Financières', 'Informatique de Gestion', 'Français', 'Anglais'];
    $matieres_technique = ['Mécanique / Électronique', 'Ateliers Pratiques', 'Mathématiques', 'Physique', 'Informatique', 'Français'];
    $matieres_hotellerie = ['Gestion Hôtelière', 'Cuisine et Restauration', 'Hygiène', 'Anglais', 'Français', 'Comptabilité de base'];

    foreach ($classes as $classe) {
        $cid = $classe['id'];
        $niveau = $classe['niveau'];
        $nom = strtolower($classe['nom']);
        $option = $classe['option_nom'];

        // 1. Déterminer les matières
        $mes_matieres = [];
        if ($niveau === 'Maternelle') {
            $mes_matieres = $matieres_maternelle;
        } elseif ($niveau === 'Primaire') {
            $mes_matieres = $matieres_primaire;
        } else {
            // Secondaire
            if (strpos($nom, '7eme') !== false || strpos($nom, '8eme') !== false) {
                $mes_matieres = $matieres_secondaire_base;
            } else {
                switch ($option) {
                    case 'Literaire': $mes_matieres = $matieres_literaire; break;
                    case 'HP': $mes_matieres = $matieres_hp; break;
                    case 'Scientifique': $mes_matieres = $matieres_scientifique; break;
                    case 'Biologie Chimie': $mes_matieres = $matieres_bio_chimie; break;
                    case 'Commercial et Gestion': $mes_matieres = $matieres_commerciale; break;
                    case 'Technique': $mes_matieres = $matieres_technique; break;
                    case 'Hotellerie': $mes_matieres = $matieres_hotellerie; break;
                    default: $mes_matieres = $matieres_secondaire_base; break;
                }
            }
        }

        // Création des cours en BDD
        $cours_ids = [];
        foreach ($mes_matieres as $m) {
            $stmt = $pdo->prepare("INSERT INTO cours (nom, classe_id) VALUES (?, ?)");
            $stmt->execute([$m, $cid]);
            $cours_ids[] = $pdo->lastInsertId();
        }

        // 2. Déterminer l'heure de sortie
        $is_terminale = (strpos($nom, '4eme humanites') !== false || strpos($nom, '6ème') !== false || strpos($nom, '6eme humanites') !== false);
        
        // Slots horaires
        // 6 cours le matin pour tout le monde (7h30 à 13h00)
        $slots = [
            ['07:30:00', '08:20:00'],
            ['08:20:00', '09:10:00'],
            ['09:10:00', '10:00:00'],
            // Pause 10:00 à 10:30
            ['10:30:00', '11:20:00'],
            ['11:20:00', '12:10:00'],
            ['12:10:00', '13:00:00'],
        ];

        // 2 cours l'après-midi pour les terminales
        if ($is_terminale) {
            $slots[] = ['14:00:00', '15:00:00'];
            $slots[] = ['15:00:00', '16:00:00'];
        }

        // 3. Assigner les horaires
        foreach ($jours as $jour) {
            foreach ($slots as $slot) {
                // Choisir un cours au hasard parmi la liste
                $random_cours_id = $cours_ids[array_rand($cours_ids)];
                
                $stmt = $pdo->prepare("INSERT INTO horaires (classe_id, cours_id, jour, heure_debut, heure_fin) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$cid, $random_cours_id, $jour, $slot[0], $slot[1]]);
            }
        }
    }

    echo "✅ Génération terminée avec succès ! Toutes les classes ont maintenant 6 à 8 cours par jour selon leur niveau.";
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>
