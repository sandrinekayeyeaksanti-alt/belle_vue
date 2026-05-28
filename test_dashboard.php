<?php
session_start();
$_SESSION['role'] = 'secretariat';
$_SESSION['nom_complet'] = 'Secretaire';
include 'dashboard_secretariat.php';
?>
