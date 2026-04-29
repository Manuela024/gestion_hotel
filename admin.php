<?php
session_start();
include 'connexion.php';

// Protection de la page
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

// Déconnexion
if(isset($_GET['deconnexion'])){
    session_destroy();
    header("Location: login.php");
    exit();
}

// Supprimer une chambre
if(isset($_GET['supprimer_chambre'])){
    $id = $_GET['supprimer_chambre'];
    $pdo->query("DELETE FROM chambres WHERE id=$id");
    $message = "Chambre supprimée !";
}

// Supprimer une réservation
if(isset($_GET['supprimer_reservation'])){
    $id = $_GET['supprimer_reservation'];
    $res = $pdo->query("SELECT id_chambre FROM reservations WHERE id=$id")->fetch();
    $pdo->query("DELETE FROM reservations WHERE id=$id");
    $pdo->query("UPDATE chambres SET statut='Disponible' WHERE id={$res['id_chambre']}");
    $message = "Réservation supprimée !";
}

// Statistiques
$total_chambres      = $pdo->query("SELECT COUNT(*) FROM chambres")->fetchColumn();
$chambres_disponibles = $pdo->query("SELECT COUNT(*) FROM chambres WHERE statut='Disponible'")->fetchColumn();
$chambres_occupees   = $pdo->query("SELECT COUNT(*) FROM chambres WHERE statut='Occupée'")->fetchColumn();
$total_reservations  = $pdo->query("SELECT COUNT(*) FROM reservations")->fetchColumn();

$chambres     = $pdo->query("SELECT * FROM chambres")->fetchAll();
$reservations = $pdo->query("
    SELECT r.*, c.numero_chambre, c.type_chambre, c.prix_par_nuit 
    FROM reservations r 
    JOIN chambres c ON r.id_chambre = c.id
    ORDER BY r.id DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hôtel Prestige — Administration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="sidebar">
    <div class="logo">🏨 Hôtel Prestige</div>
    <ul>
        <li><a href="index.php">🏠 Site Web</a></li>
        <li><a href="admin.php" class="active">📊 Tableau de bord</a></li>
        <li><a href="ajouter_chambre.php">➕ Ajouter Chambre</a></li>
        <li><a href="?deconnexion=1" class="deconnexion">🚪 Déconnexion</a></li>
    </ul>
    <div class="admin-info">👤 <?= $_SESSION['admin'] ?></div>
</nav>

<div class="contenu">
    <h1>Tableau de bord</h1>

    <?php if(isset($message)): ?>
        <div class="alert-success"><?= $message ?></div>
    <?php endif; ?>

    <!-- STATISTIQUES -->
    <div class="stats-grid">
        <div class="stat-card bleu">
            <h2><?= $total_chambres ?></h2>
            <p>Total Chambres</p>
        </div>
        <div class="stat-card vert">
            <h2><?= $chambres_disponibles ?></h2>
            <p>Disponibles</p>
        </div>
        <div class="stat-card rouge">
            <h2><?= $chambres_occupees ?></h2>
            <p>Occupées</p>
        </div>
        <div class="stat-card orange">
            <h2><?= $total_reservations ?></h2>
            <p>Réservations</p>
        </div>
    </div>

    <!-- CHAMBRES -->
    <div class="section-header">
        <h2>🛏️ Chambres</h2>
        <a href="ajouter_chambre.php" class="btn btn-success">➕ Ajouter</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Numéro</th><th>Type</th><th>Prix/Nuit</th><th>Statut</th><th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($chambres as $chambre): ?>
            <tr>
                <td><?= $chambre['id'] ?></td>
                <td><?= $chambre['numero_chambre'] ?></td>
                <td><?= $chambre['type_chambre'] ?></td>
                <td><?= number_format($chambre['prix_par_nuit'], 0, ',', ' ') ?> FCFA</td>
                <td><span class="badge <?= $chambre['statut'] == 'Disponible' ? 'badge-vert' : 'badge-rouge' ?>"><?= $chambre['statut'] ?></span></td>
                <td>
                    <a href="?supprimer_chambre=<?= $chambre['id'] ?>" 
                       class="btn btn-danger"
                       onclick="return confirm('Supprimer ?')">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <br><br>

    <!-- RESERVATIONS -->
    <div class="section-header">
        <h2>📋 Réservations</h2>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Client</th><th>Email</th><th>Chambre</th><th>Arrivée</th><th>Départ</th><th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($reservations as $res): ?>
            <tr>
                <td><?= $res['id'] ?></td>
                <td><?= $res['nom_client'] ?></td>
                <td><?= $res['email_client'] ?></td>
                <td><?= $res['numero_chambre'] ?> — <?= $res['type_chambre'] ?></td>
                <td><?= $res['date_arrivee'] ?></td>
                <td><?= $res['date_depart'] ?></td>
                <td>
                    <a href="?supprimer_reservation=<?= $res['id'] ?>" 
                       class="btn btn-danger"
                       onclick="return confirm('Supprimer ?')">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>