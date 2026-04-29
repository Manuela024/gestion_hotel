<?php
require_once 'admin_check.php';
include 'connexion.php';

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    
    try {
        $pdo->beginTransaction();
        
        // Récupérer l'id de la chambre avant de supprimer la réservation
        $stmt = $pdo->prepare("SELECT id_chambre FROM reservations WHERE id = ?");
        $stmt->execute([$id]);
        $reservation = $stmt->fetch();
        
        if($reservation) {
            // Libérer la chambre
            $sql2 = "UPDATE chambres SET statut = 'disponible' WHERE id = ?";
            $stmt2 = $pdo->prepare($sql2);
            $stmt2->execute([$reservation['id_chambre']]);
        }
        
        // Supprimer la réservation
        $sql = "DELETE FROM reservations WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        
        $pdo->commit();
        header('Location: reservations.php?success=Réservation supprimée avec succès');
    } catch(Exception $e) {
        $pdo->rollBack();
        header('Location: reservations.php?error=Erreur lors de la suppression');
    }
} else {
    header('Location: reservations.php');
}
?>