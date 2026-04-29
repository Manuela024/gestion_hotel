<?php
require_once 'admin_check.php';
require_once 'connexion.php';

$message = '';
$error = '';

// Récupérer les réservations en cours
$stmt = $pdo->query("
    SELECT r.id, r.date_arrivee, r.date_depart, 
           c.nom, c.prenom, ch.numero_chambre, ch.type_chambre, ch.prix_par_nuit
    FROM reservations r 
    JOIN clients c ON r.id_client = c.id 
    JOIN chambres ch ON r.id_chambre = ch.id 
    WHERE r.statut = 'en cours'
    ORDER BY r.id DESC
");
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_reservation = $_POST['id_reservation'];
    $montant = floatval($_POST['montant']);
    $date_paiement = $_POST['date_paiement'];
    $statut = 'payé';
    
    // Validation
    if (empty($id_reservation) || empty($montant) || empty($date_paiement)) {
        $error = "Tous les champs sont obligatoires !";
    } elseif ($montant <= 0) {
        $error = "Le montant doit être supérieur à 0 !";
    } else {
        try {
            $sql = "INSERT INTO paiements (id_reservation, montant, date_paiement, statut) 
                    VALUES (:id_reservation, :montant, :date_paiement, :statut)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':id_reservation' => $id_reservation,
                ':montant' => $montant,
                ':date_paiement' => $date_paiement,
                ':statut' => $statut
            ]);
            
            $message = "Paiement enregistré avec succès !";
            header("refresh:2;url=paiements.php");
        } catch (PDOException $e) {
            $error = "Erreur : " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enregistrer un paiement</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f4f4;
            display: flex;
        }

        .sidebar {
            width: 280px;
            background: #2c3e50;
            color: #fff;
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
        }

        .sidebar-header {
            padding: 1.5rem;
            text-align: center;
            border-bottom: 1px solid #34495e;
        }

        .sidebar-header h2 {
            color: #e67e22;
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
        }

        .sidebar-menu a:hover {
            background: #e67e22;
            padding-left: 2rem;
        }

        .sidebar-menu a i {
            margin-right: 0.8rem;
            width: 25px;
        }

        hr {
            margin: 1rem 0;
            border-color: #34495e;
        }

        .main-content {
            margin-left: 280px;
            flex: 1;
            padding: 2rem;
        }

        .page-header {
            margin-bottom: 2rem;
        }

        .page-header h1 {
            font-size: 2rem;
            color: #2c3e50;
        }

        .card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 2rem;
            max-width: 600px;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
            color: #333;
        }

        .form-group label i {
            color: #e67e22;
            margin-right: 0.5rem;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }

        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: #e67e22;
        }

        .btn-submit {
            background: #e67e22;
            color: #fff;
            padding: 0.8rem 2rem;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-submit:hover {
            background: #d35400;
        }

        .btn-back {
            background: #7f8c8d;
            color: #fff;
            padding: 0.8rem 2rem;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            margin-left: 1rem;
        }

        .btn-back:hover {
            background: #95a5a6;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
            border-left: 4px solid #28a745;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
            border-left: 4px solid #dc3545;
        }

        .info-box {
            background: #e8f4f8;
            padding: 1rem;
            border-radius: 5px;
            margin-top: 1rem;
        }

        .info-box p {
            margin: 5px 0;
            font-size: 0.85rem;
            color: #31708f;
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
            <a href="paiements.php"><i class="fas fa-credit-card"></i> Paiements</a>
            <hr>
            <a href="logout.php" style="color: #e67e22;"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
        </div>
    </div>

    <div class="main-content">
        <div class="page-header">
            <h1><i class="fas fa-money-bill-wave"></i> Enregistrer un paiement</h1>
        </div>

        <div class="card">
            <?php if($message): ?>
                <div class="alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <?php if($error): ?>
                <div class="alert-error">
                    <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label><i class="fas fa-calendar-check"></i> Réservation</label>
                    <select name="id_reservation" required>
                        <option value="">Sélectionner une réservation</option>
                        <?php foreach($reservations as $reservation): ?>
                            <option value="<?php echo $reservation['id']; ?>">
                                #<?php echo $reservation['id']; ?> - <?php echo htmlspecialchars($reservation['prenom'] . ' ' . $reservation['nom']); ?> 
                                - Chambre <?php echo $reservation['numero_chambre']; ?>
                                (<?php echo date('d/m/Y', strtotime($reservation['date_arrivee'])); ?> → <?php echo date('d/m/Y', strtotime($reservation['date_depart'])); ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-money-bill"></i> Montant (FCFA)</label>
                    <input type="number" name="montant" placeholder="Ex: 50000" min="1000" step="1000" required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-calendar-day"></i> Date du paiement</label>
                    <input type="date" name="date_paiement" value="<?php echo date('Y-m-d'); ?>" required>
                </div>

                <div>
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-save"></i> Enregistrer le paiement
                    </button>
                    <a href="paiements.php" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Annuler
                    </a>
                </div>

                <div class="info-box">
                    <i class="fas fa-info-circle"></i> Informations :
                    <p>✓ Le paiement sera automatiquement marqué comme "payé"</p>
                    <p>✓ Vous pouvez enregistrer plusieurs paiements pour une même réservation</p>
                    <p>✓ Une fois le paiement total effectué, vous pouvez changer le statut de la réservation</p>
                </div>
            </form>
        </div>
    </div>
</body>
</html>