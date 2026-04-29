<?php
// Fichier à inclure dans toutes les pages admin
session_start();

// Vérifier si l'admin est connecté
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // Rediriger vers la page de connexion
    header('Location: admin_login.php');
    exit();
}

// Vérifier la session expirée (optionnel - 8 heures par défaut)
$session_lifetime = 28800; // 8 heures en secondes
if(isset($_SESSION['admin_login_time']) && (time() - $_SESSION['admin_login_time'] > $session_lifetime)) {
    session_destroy();
    header('Location: admin_login.php?expired=1');
    exit();
}
?>