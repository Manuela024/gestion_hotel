<?php
require_once 'admin_check.php';
include 'connexion.php';

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    
    try {
        $sql = "DELETE FROM clients WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        header('Location: clients.php?success=Client supprimé avec succès');
    } catch(Exception $e) {
        header('Location: clients.php?error=Impossible de supprimer ce client car il a des réservations');
    }
} else {
    header('Location: clients.php');
}
?>