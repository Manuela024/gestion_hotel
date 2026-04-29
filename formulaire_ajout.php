<?php 
include 'connexion.php';

// Ajouter une chambre
if(isset($_POST['ajouter'])){
    $numero = $_POST['numero'];
    $type = $_POST['type'];
    $prix = $_POST['prix'];
    $statut = $_POST['statut'];

    $sql = "INSERT INTO chambres (numero, type, prix, statut) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$numero, $type, $prix, $statut]);
    $message = "Chambre ajoutée avec succès !";
}

// Supprimer une chambre
if(isset($_GET['supprimer'])){
    $id = $_GET['supprimer'];
    $pdo->query("DELETE FROM chambres WHERE id=$id");
    $message = "Chambre supprimée avec succès !";
}

// Récupérer toutes les chambres
$chambres = $pdo->query("SELECT * FROM chambres")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hôtel — Chambres</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- MENU -->
    <nav>
        <div class="logo">🏨 Hôtel Manager</div>
        <ul>
            <li><a href="index.php">Tableau de bord</a></li>
            <li><a href="chambres.php" class="active">Chambres</a></li>
            <li><a href="clients.php">Clients</a></li>
            <li><a href="reservations.php">Réservations</a></li>
            <li><a href="paiements.php">Paiements</a></li>
        </ul>
    </nav>

    <!-- CONTENU -->
    <div class="contenu">
        <h1>Gestion des Chambres</h1>

        <?php if(isset($message)): ?>
            <div class="alert alert-success"><?= $message ?></div>
        <?php endif; ?>

        <!-- FORMULAIRE AJOUT -->
        <div class="form-container">
            <h2>➕ Ajouter une chambre</h2>
            <form method="post">
                <div class="form-group">
                    <label>Numéro de chambre</label>
                    <input type="text" name="numero" placeholder="Ex: 101" required>
                </div>
                <div class="form-group">
                    <label>Type</label>
                    <select name="type" required>
                        <option value="">-- Choisir un type --</option>
                        <option value="Simple">Simple</option>
                        <option value="Double">Double</option>
                        <option value="Suite">Suite</option>
                        <option value="VIP">VIP</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Prix par nuit (FCFA)</label>
                    <input type="number" name="prix" placeholder="Ex: 25000" required>
                </div>
                <div class="form-group">
                    <label>Statut</label>
                    <select name="statut" required>
                        <option value="disponible">Disponible</option>
                        <option value="occupée">Occupée</option>
                        <option value="maintenance">Maintenance</option>
                    </select>
                </div>
                <button type="submit" name="ajouter" class="btn btn-primary">Ajouter la chambre</button>
            </form>
        </div>

        <!-- TABLEAU DES CHAMBRES -->
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Numéro</th>
                    <th>Type</th>
                    <th>Prix/Nuit</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($chambres as $chambre): ?>
                <tr>
                    <td><?= $chambre['id'] ?></td>
                    <td><?= $chambre['numero'] ?></td>
                    <td><?= $chambre['type'] ?></td>
                    <td><?= number_format($chambre['prix'], 0, ',', ' ') ?> FCFA</td>
                    <td>
                        <span class="statut statut-<?= $chambre['statut'] ?>">
                            <?= $chambre['statut'] ?>
                        </span>
                    </td>
                    <td>
                        <a href="?supprimer=<?= $chambre['id'] ?>" 
                           class="btn btn-danger"
                           onclick="return confirm('Supprimer cette chambre ?')">
                           Supprimer
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</body>
</html>