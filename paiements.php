<?php
require_once 'admin_check.php';
require_once 'connexion.php';

$stmt = $pdo->query("
    SELECT p.*, r.id as reservation_id, c.nom, c.prenom, ch.numero_chambre 
    FROM paiements p 
    JOIN reservations r ON p.id_reservation = r.id 
    JOIN clients c ON r.id_client = c.id 
    JOIN chambres ch ON r.id_chambre = ch.id 
    ORDER BY p.id DESC
");
$paiements = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des paiements</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            display: flex;
        }

        .sidebar {
            width: 280px;
            background: #1a1a2e;
            color: #fff;
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
        }

        .sidebar-header {
            padding: 1.5rem;
            text-align: center;
            border-bottom: 1px solid #333;
        }

        .sidebar-header h2 {
            color: #e9a23b;
            margin-bottom: 0.5rem;
        }

        .sidebar-menu {
            padding: 1.5rem 0;
        }

        .sidebar-menu a {
            display: block;
            padding: 0.8rem 1.5rem;
            color: #fff;
            text-decoration: none;
            transition: all 0.3s;
        }

        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: #e9a23b;
            color: #1a1a2e;
            padding-left: 2rem;
        }

        .sidebar-menu a i {
            margin-right: 0.8rem;
            width: 25px;
        }

        hr {
            margin: 1rem 0;
            border-color: #333;
        }

        .main-content {
            margin-left: 280px;
            flex: 1;
            padding: 2rem;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .page-header h1 {
            font-size: 2rem;
            color: #1a1a2e;
        }

        .btn-add {
            background: #e9a23b;
            color: #1a1a2e;
            padding: 0.8rem 1.5rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
        }

        table {
            width: 100%;
            background: #fff;
            border-radius: 15px;
            overflow-x: auto;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-collapse: collapse;
        }

        th, td {
            padding: 0.8rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #1a1a2e;
            color: #fff;
        }

        .badge-paye {
            background: #d4edda;
            color: #155724;
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            display: inline-block;
        }

        .badge-en-attente {
            background: #fff3cd;
            color: #856404;
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            display: inline-block;
        }

        .badge-annule {
            background: #f8d7da;
            color: #721c24;
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>Hôtel Paradise</h2>
            <p>Administration</p>
        </div>
        <div class="sidebar-menu">
            <a href="index.php"><i class="fas fa-tachometer-alt"></i> Tableau de bord</a>
            <a href="chambres.php"><i class="fas fa-bed"></i> Chambres</a>
            <a href="clients.php"><i class="fas fa-users"></i> Clients</a>
            <a href="reservations.php"><i class="fas fa-calendar-check"></i> Réservations</a>
            <a href="paiements.php" class="active"><i class="fas fa-credit-card"></i> Paiements</a>
            <hr>
            <a href="logout.php" style="color: #e9a23b;"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
        </div>
    </div>

    <div class="main-content">
        <div class="page-header">
            <h1>Gestion des paiements</h1>
            <a href="enregistrer_paiement.php" class="btn-add"><i class="fas fa-plus"></i> Nouveau paiement</a>
        </div>

        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Client</th>
                        <th>Chambre</th>
                        <th>Montant (FCFA)</th>
                        <th>Date paiement</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($paiements as $paiement): ?>
                    <tr>
                        <td><?php echo $paiement['id']; ?></td>
                        <td><?php echo htmlspecialchars($paiement['prenom'] . ' ' . $paiement['nom']); ?></td>
                        <td><?php echo $paiement['numero_chambre']; ?></td>
                        <td><?php echo number_format($paiement['montant'], 0, ',', ' '); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($paiement['date_paiement'])); ?></td>
                        <td>
                            <span class="badge-<?php echo $paiement['statut']; ?>">
                                <?php echo $paiement['statut']; ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>