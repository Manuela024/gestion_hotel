<?php
require_once 'admin_check.php';
include 'connexion.php';

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    
    try {
        $sql = "DELETE FROM chambres WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        header('Location: chambres.php?success=Chambre supprimée avec succès');
    } catch(Exception $e) {
        header('Location: chambres.php?error=Impossible de supprimer cette chambre car elle a des réservations');
    }
} else {
    header('Location: chambres.php');
}
?>