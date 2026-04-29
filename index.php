<?php
require_once 'admin_check.php';
require_once 'connexion.php';

// Statistiques
$stats = [];

// Nombre de chambres
$stmt = $pdo->query("SELECT COUNT(*) as total FROM chambres");
$stats['chambres'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Nombre de clients
$stmt = $pdo->query("SELECT COUNT(*) as total FROM clients");
$stats['clients'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Nombre de réservations en cours
$stmt = $pdo->query("SELECT COUNT(*) as total FROM reservations WHERE statut = 'en cours'");
$stats['reservations'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Chiffre d'affaires (paiements payés)
$stmt = $pdo->query("SELECT SUM(montant) as total FROM paiements WHERE statut = 'payé'");
$stats['ca'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Taux d'occupation
$stmt = $pdo->query("SELECT COUNT(*) as occupees FROM chambres WHERE statut = 'Occupée'");
$occupees = $stmt->fetch(PDO::FETCH_ASSOC)['occupees'];
$stats['taux_occupation'] = $stats['chambres'] > 0 ? round(($occupees / $stats['chambres']) * 100) : 0;

// Dernières réservations
$stmt = $pdo->query("
    SELECT r.*, c.nom, c.prenom, ch.numero_chambre, ch.type_chambre 
    FROM reservations r 
    JOIN clients c ON r.id_client = c.id 
    JOIN chambres ch ON r.id_chambre = ch.id 
    ORDER BY r.id DESC LIMIT 5
");
$dernieres_reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Administration Hôtel</title>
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

        /* SIDEBAR */
        .sidebar {
            width: 280px;
            background: #1a1a2e;
            color: #fff;
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            transition: all 0.3s;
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

        .sidebar-header p {
            font-size: 0.8rem;
            color: #aaa;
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
            margin: 0.2rem 0;
        }

        .sidebar-menu a:hover {
            background: #e9a23b;
            color: #1a1a2e;
            padding-left: 2rem;
        }

        .sidebar-menu a i {
            margin-right: 0.8rem;
            width: 25px;
        }

        .sidebar-menu a.active {
            background: #e9a23b;
            color: #1a1a2e;
            border-left: 4px solid #fff;
        }

        hr {
            margin: 1rem 0;
            border-color: #333;
        }

        /* MAIN CONTENT */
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

        /* STATS CARDS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: #fff;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-info h3 {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 0.5rem;
        }

        .stat-info .number {
            font-size: 2rem;
            font-weight: bold;
            color: #1a1a2e;
        }

        .stat-icon i {
            font-size: 3rem;
            color: #e9a23b;
        }

        /* TABLE SECTION */
        .recent-section {
            background: #fff;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .recent-section h2 {
            margin-bottom: 1rem;
            color: #1a1a2e;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #f5f5f5;
            color: #666;
            font-weight: 600;
        }

        .badge {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            font-size: 0.8rem;
        }

        .badge-en-cours {
            background: #fff3cd;
            color: #856404;
        }

        .badge-terminee {
            background: #d4edda;
            color: #155724;
        }

        .badge-annulee {
            background: #f8d7da;
            color: #721c24;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .main-content {
                margin-left: 0;
            }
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
            <a href="index.php" class="active">
                <i class="fas fa-tachometer-alt"></i> Tableau de bord
            </a>
            <a href="chambres.php">
                <i class="fas fa-bed"></i> Chambres
            </a>
            <a href="clients.php">
                <i class="fas fa-users"></i> Clients
            </a>
            <a href="reservations.php">
                <i class="fas fa-calendar-check"></i> Réservations
            </a>
            <a href="paiements.php">
                <i class="fas fa-credit-card"></i> Paiements
            </a>
            <hr>
            <a href="logout.php" style="color: #e9a23b;">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </a>
        </div>
    </div>

    <div class="main-content">
        <div class="page-header">
            <h1>Tableau de bord</h1>
            <div>Bienvenue, <strong><?php echo $_SESSION['admin_username']; ?></strong></div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Chambres</h3>
                    <div class="number"><?php echo $stats['chambres']; ?></div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-bed"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Clients</h3>
                    <div class="number"><?php echo $stats['clients']; ?></div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Réservations en cours</h3>
                    <div class="number"><?php echo $stats['reservations']; ?></div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Chiffre d'affaires</h3>
                    <div class="number"><?php echo number_format($stats['ca'], 0, ',', ' '); ?> FCFA</div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Taux d'occupation</h3>
                    <div class="number"><?php echo $stats['taux_occupation']; ?>%</div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-percent"></i>
                </div>
            </div>
        </div>

        <div class="recent-section">
            <h2>Dernières réservations</h2>
            <table>
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Chambre</th>
                        <th>Arrivée</th>
                        <th>Départ</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($dernieres_reservations as $reservation): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($reservation['prenom'] . ' ' . $reservation['nom']); ?></td>
                        <td><?php echo $reservation['numero_chambre'] . ' - ' . $reservation['type_chambre']; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($reservation['date_arrivee'])); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($reservation['date_depart'])); ?></td>
                        <td>
                            <span class="badge badge-<?php echo $reservation['statut']; ?>">
                                <?php echo $reservation['statut']; ?>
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