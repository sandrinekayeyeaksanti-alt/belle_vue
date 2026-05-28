<?php
require_once 'config.php';

try {
    $pdo->beginTransaction();

    // 1. Récupérer toutes les classes
    $classes = $pdo->query("SELECT id FROM classes")->fetchAll(PDO::FETCH_COLUMN);
    if (empty($classes)) {
        die("Erreur: Aucune classe trouvée. Veuillez d'abord configurer les classes.");
    }

    // 2. Récupérer tous les enseignants
    $profs = $pdo->query("SELECT id FROM admins WHERE role = 'enseignant'")->fetchAll(PDO::FETCH_COLUMN);
    if (empty($profs)) {
        die("Erreur: Aucun enseignant trouvé. Veuillez d'abord créer des comptes enseignants.");
    }

    // 3. Assigner des profs aux cours (s'ils n'en ont pas)
    $stmt_assign_prof = $pdo->prepare("UPDATE cours SET enseignant_id = :prof_id WHERE enseignant_id IS NULL OR enseignant_id = 0");
    foreach ($pdo->query("SELECT id FROM cours")->fetchAll(PDO::FETCH_COLUMN) as $cours_id) {
        $random_prof = $profs[array_rand($profs)];
        $pdo->prepare("UPDATE cours SET enseignant_id = ? WHERE id = ?")->execute([$random_prof, $cours_id]);
    }

    // 4. Assigner des titulaires à quelques classes
    foreach ($classes as $classe_id) {
        if (rand(0, 1) > 0.5) { // 50% de chance d'avoir un titulaire
            $random_prof = $profs[array_rand($profs)];
            $pdo->prepare("UPDATE admins SET classe_id = ? WHERE id = ?")->execute([$classe_id, $random_prof]);
        }
    }

    // 5. Générer 50 élèves
    $noms = ['Musa', 'Kivuvu', 'Lufungula', 'Mutombo', 'Kasongo', 'Tshimanga', 'Ngoy', 'Ilunga', 'Mbuyi', 'Kabange', 'Mwamba', 'Kazadi', 'Banza', 'Kapinga', 'Mukendi'];
    $postnoms = ['Jean', 'Marie', 'Pierre', 'Alphonsine', 'Guillaume', 'Clarisse', 'Baudouin', 'Therese', 'Patrice', 'Emerance', 'Justin', 'Pascaline'];
    $sexes = ['M', 'F'];
    $villes = ['Bukavu', 'Goma', 'Kinshasa', 'Lubumbashi', 'Kisangani'];

    for ($i = 0; $i < 50; $i++) {
        $nom = $noms[array_rand($noms)];
        $postnom = $postnoms[array_rand($postnoms)] . " " . $postnoms[array_rand($postnoms)];
        $sexe = $sexes[array_rand($sexes)];
        $classe_id = $classes[array_rand($classes)];
        $date_naiss = rand(2005, 2018) . "-" . str_pad(rand(1, 12), 2, '0', STR_PAD_LEFT) . "-" . str_pad(rand(1, 28), 2, '0', STR_PAD_LEFT);
        $lieu_naiss = $villes[array_rand($villes)];
        
        $stmt_eleve = $pdo->prepare("INSERT INTO eleves (nom, post_nom_prenom, sexe, lieu_date_naissance, tuteur_nom, tuteur_tel, classe_id, statut_inscription, statut_paiement, date_inscription) 
            VALUES (:nom, :postnom, :sexe, :naiss, :tuteur, :tel, :cid, 'Validé', 'Payé', NOW())");
        
        $stmt_eleve->execute([
            'nom' => strtoupper($nom),
            'postnom' => $postnom,
            'sexe' => $sexe,
            'naiss' => $lieu_naiss . ", le " . $date_naiss,
            'tuteur' => "Parent " . $nom,
            'tel' => "08" . rand(10000000, 99999999),
            'cid' => $classe_id
        ]);

        $eleve_id = $pdo->lastInsertId();

        // 6. Générer quelques bulletins pour cet élève
        $periodes = ['1ère Période', '2ème Période', 'Examen 1er Semestre'];
        foreach ($periodes as $periode) {
            $max = rand(200, 500);
            $obtenu = rand((int)($max * 0.5), $max);
            $pourcentage = ($obtenu / $max) * 100;
            $statut = ($pourcentage >= 50) ? 'Réussite' : 'Échec';

            $stmt_bull = $pdo->prepare("INSERT INTO bulletins (eleve_id, periode, points_obtenus, points_max, pourcentage, statut) 
                VALUES (?, ?, ?, ?, ?, ?)");
            $stmt_bull->execute([$eleve_id, $periode, $obtenu, $max, $pourcentage, $statut]);
        }

        // 7. Générer quelques notes par cours
        $mes_cours = $pdo->prepare("SELECT id FROM cours WHERE classe_id = ? LIMIT 5");
        $mes_cours->execute([$classe_id]);
        foreach ($mes_cours->fetchAll(PDO::FETCH_COLUMN) as $cours_id) {
            $note = rand(10, 20);
            $pdo->prepare("INSERT INTO notes (eleve_id, cours_id, note, note_max, periode) VALUES (?, ?, ?, 20, '1ère Période')")
                ->execute([$eleve_id, $cours_id, $note]);
        }

        // 8. Générer quelques présences
        for ($d = 0; $d < 5; $d++) {
            $date = date('Y-m-d', strtotime("-$d days"));
            $statuts_presence = ['Présent', 'Présent', 'Présent', 'Absent'];
            $statut_p = $statuts_presence[array_rand($statuts_presence)];
            $pdo->prepare("INSERT INTO presences (eleve_id, date_presence, statut) VALUES (?, ?, ?)")
                ->execute([$eleve_id, $date, $statut_p]);
        }
    }

    $pdo->commit();
    echo "✅ 50 élèves, bulletins, notes et présences générés avec succès ! Les professeurs ont été assignés aux cours.";
} catch (Exception $e) {
    $pdo->rollBack();
    echo "❌ Erreur: " . $e->getMessage();
}
?>
