<?php
require_once 'admin_check.php';
include 'connexion.php';

// Récupérer le client à modifier
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
    $stmt->execute([$id]);
    $client = $stmt->fetch();
    
    if(!$client) {
        header('Location: clients.php?error=Client non trouvé');
        exit();
    }
}

// Traitement du formulaire de modification
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $nom = strtoupper($_POST['nom']);
    $prenom = ucfirst($_POST['prenom']);
    $contact = $_POST['contact'];
    $piece_identite = $_POST['piece_identite'];
    
    $sql = "UPDATE clients SET nom = ?, prenom = ?, contact = ?, piece_identite = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$nom, $prenom, $contact, $piece_identite, $id])) {
        header('Location: clients.php?success=Client modifié avec succès');
    } else {
        header('Location: modifier_client.php?id=' . $id . '&error=Erreur lors de la modification');
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le client</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h2>✏️ Modifier le client</h2>
            
            <?php if(isset($_GET['error'])): ?>
                <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
                    <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <input type="hidden" name="id" value="<?php echo $client['id']; ?>">
                <div class="form-group">
                    <label>Nom</label>
                    <input type="text" name="nom" value="<?php echo htmlspecialchars($client['nom']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Prénom</label>
                    <input type="text" name="prenom" value="<?php echo htmlspecialchars($client['prenom']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Contact</label>
                    <input type="tel" name="contact" value="<?php echo htmlspecialchars($client['contact']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Pièce d'identité</label>
                    <input type="text" name="piece_identite" value="<?php echo htmlspecialchars($client['piece_identite']); ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">💾 Enregistrer</button>
                <a href="clients.php" class="btn">❌ Annuler</a>
            </form>
        </div>
    </div>
</body>
</html>