<?php
require_once 'admin_check.php';
include 'connexion.php';

// Récupérer la chambre à modifier
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM chambres WHERE id = ?");
    $stmt->execute([$id]);
    $chambre = $stmt->fetch();
    
    if(!$chambre) {
        header('Location: chambres.php?error=Chambre non trouvée');
        exit();
    }
}

// Traitement du formulaire de modification
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $numero = $_POST['numero'];
    $type = $_POST['type'];
    $prix = $_POST['prix'];
    $statut = $_POST['statut'];
    
    $sql = "UPDATE chambres SET numero = ?, type = ?, prix = ?, statut = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$numero, $type, $prix, $statut, $id])) {
        header('Location: chambres.php?success=Chambre modifiée avec succès');
    } else {
        header('Location: modifier_chambre.php?id=' . $id . '&error=Erreur lors de la modification');
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier la chambre</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h2>✏️ Modifier la chambre <?php echo htmlspecialchars($chambre['numero']); ?></h2>
            
            <?php if(isset($_GET['error'])): ?>
                <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
                    <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <input type="hidden" name="id" value="<?php echo $chambre['id']; ?>">
                <div class="form-group">
                    <label>Numéro de chambre</label>
                    <input type="text" name="numero" value="<?php echo htmlspecialchars($chambre['numero']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Type de chambre</label>
                    <select name="type" required>
                        <option value="Simple" <?php echo $chambre['type'] == 'Simple' ? 'selected' : ''; ?>>Simple</option>
                        <option value="Double" <?php echo $chambre['type'] == 'Double' ? 'selected' : ''; ?>>Double</option>
                        <option value="Suite" <?php echo $chambre['type'] == 'Suite' ? 'selected' : ''; ?>>Suite</option>
                        <option value="Presidentielle" <?php echo $chambre['type'] == 'Presidentielle' ? 'selected' : ''; ?>>Presidentielle</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Prix par nuit (FCFA)</label>
                    <input type="number" name="prix" value="<?php echo $chambre['prix']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Statut</label>
                    <select name="statut">
                        <option value="disponible" <?php echo $chambre['statut'] == 'disponible' ? 'selected' : ''; ?>>Disponible</option>
                        <option value="occupée" <?php echo $chambre['statut'] == 'occupée' ? 'selected' : ''; ?>>Occupée</option>
                        <option value="maintenance" <?php echo $chambre['statut'] == 'maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">💾 Enregistrer</button>
                <a href="chambres.php" class="btn">❌ Annuler</a>
            </form>
        </div>
    </div>
</body>
</html>