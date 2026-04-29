<?php
require_once 'admin_check.php';
require_once 'connexion.php';

$message = '';
$error = '';

// Récupérer les chambres disponibles
$stmt = $pdo->query("SELECT id, numero_chambre, type_chambre, prix_par_nuit FROM chambres WHERE statut = 'Disponible' ORDER BY numero_chambre");
$chambres = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les clients
$stmt = $pdo->query("SELECT id, nom, prenom, contact FROM clients ORDER BY nom");
$clients = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_client = $_POST['id_client'];
    $id_chambre = $_POST['id_chambre'];
    $date_arrivee = $_POST['date_arrivee'];
    $date_depart = $_POST['date_depart'];
    $statut = 'en cours';
    
    // Validation
    if (empty($id_client) || empty($id_chambre) || empty($date_arrivee) || empty($date_depart)) {
        $error = "Tous les champs sont obligatoires !";
    } elseif ($date_arrivee >= $date_depart) {
        $error = "La date de départ doit être postérieure à la date d'arrivée !";
    } else {
        try {
            // Vérifier si la chambre est déjà réservée sur cette période
            $sql_check = "SELECT COUNT(*) FROM reservations 
                          WHERE id_chambre = :id_chambre 
                          AND statut = 'en cours'
                          AND ((date_arrivee BETWEEN :arrivee AND :depart)
                          OR (date_depart BETWEEN :arrivee AND :depart)
                          OR (:arrivee BETWEEN date_arrivee AND date_depart))";
            $stmt_check = $pdo->prepare($sql_check);
            $stmt_check->execute([
                ':id_chambre' => $id_chambre,
                ':arrivee' => $date_arrivee,
                ':depart' => $date_depart
            ]);
            
            if ($stmt_check->fetchColumn() > 0) {
                $error = "Cette chambre est déjà réservée sur cette période !";
            } else {
                // Insérer la réservation
                $sql = "INSERT INTO reservations (id_client, id_chambre, date_arrivee, date_depart, statut) 
                        VALUES (:id_client, :id_chambre, :date_arrivee, :date_depart, :statut)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':id_client' => $id_client,
                    ':id_chambre' => $id_chambre,
                    ':date_arrivee' => $date_arrivee,
                    ':date_depart' => $date_depart,
                    ':statut' => $statut
                ]);
                
                // Changer le statut de la chambre à "Occupée"
                $sql_update = "UPDATE chambres SET statut = 'Occupée' WHERE id = :id_chambre";
                $stmt_update = $pdo->prepare($sql_update);
                $stmt_update->execute([':id_chambre' => $id_chambre]);
                
                $message = "Réservation ajoutée avec succès !";
                header("refresh:2;url=reservations.php");
            }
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
    <title>Ajouter une réservation</title>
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

        .info-note {
            background: #e8f4f8;
            padding: 0.8rem;
            border-radius: 5px;
            margin-top: 1rem;
            font-size: 0.85rem;
            color: #31708f;
            border-left: 4px solid #31708f;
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
            <h1><i class="fas fa-calendar-plus"></i> Nouvelle réservation</h1>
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
                    <label><i class="fas fa-user"></i> Client</label>
                    <select name="id_client" required>
                        <option value="">Sélectionner un client</option>
                        <?php foreach($clients as $client): ?>
                            <option value="<?php echo $client['id']; ?>">
                                <?php echo htmlspecialchars($client['prenom'] . ' ' . $client['nom'] . ' - ' . $client['contact']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-bed"></i> Chambre</label>
                    <select name="id_chambre" required>
                        <option value="">Sélectionner une chambre</option>
                        <?php foreach($chambres as $chambre): ?>
                            <option value="<?php echo $chambre['id']; ?>">
                                Chambre <?php echo $chambre['numero_chambre']; ?> - <?php echo $chambre['type_chambre']; ?> (<?php echo number_format($chambre['prix_par_nuit'], 0, ',', ' '); ?> FCFA/nuit)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-calendar-alt"></i> Date d'arrivée</label>
                    <input type="date" name="date_arrivee" required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-calendar-check"></i> Date de départ</label>
                    <input type="date" name="date_depart" required>
                </div>

                <div>
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-save"></i> Enregistrer la réservation
                    </button>
                    <a href="reservations.php" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Annuler
                    </a>
                </div>

                <div class="info-note">
                    <i class="fas fa-info-circle"></i> Note : La chambre sera automatiquement marquée comme "Occupée" après la réservation.
                </div>
            </form>
        </div>
    </div>
</body>
</html>