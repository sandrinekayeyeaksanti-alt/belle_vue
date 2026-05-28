<?php
// Paramètres de connexion à la base de données
$host = "localhost";
$dbname = "bellevue_db";
$username = "root"; // Nom d'utilisateur par défaut sous XAMPP
$password = ""; // Mot de passe vide par défaut sous XAMPP

try {
    // Connexion via PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // Configuration des options PDO pour afficher les erreurs
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    // En cas d'erreur de connexion
    // On affiche un message d'erreur uniquement pour le débogage.
    // die("Erreur de connexion à la base de données : " . $e->getMessage());
    $pdo_error = "Impossible de se connecter à la base de données. N'oubliez pas d'importer database.sql dans phpMyAdmin.";
}
?>
