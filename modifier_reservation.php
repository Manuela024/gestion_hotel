<?php
require_once 'admin_check.php';
require_once 'connexion.php';

$success = '';
$error = '';

// Vérifier si l'ID est passé dans l'URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: reservations.php");
    exit();
}

$id = $_GET['id'];

// Récupérer les informations de la réservation - REQUÊTE CORRIGÉE
$sql = "SELECT r.*, c.nom, c.prenom, c.contact, c.piece_identite, 
               ch.numero_chambre as chambre_numero, ch.type_chambre, ch.prix_par_nuit
        FROM reservations r
        JOIN clients c ON r.id_client = c.id
        JOIN chambres ch ON r.id_chambre = ch.id
        WHERE r.id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
$reservation = $stmt->fetch(PDO::FETCH_ASSOC);

// Vérifier si la réservation existe
if (!$reservation) {
    header("Location: reservations.php");
    exit();
}

// Récupérer tous les clients
$sql_clients = "SELECT * FROM clients ORDER BY nom ASC";
$stmt_clients = $pdo->query($sql_clients);
$clients = $stmt_clients->fetchAll(PDO::FETCH_ASSOC);

// Récupérer toutes les chambres (pour la modification)
$sql_chambres = "SELECT * FROM chambres ORDER BY numero_chambre ASC";
$stmt_chambres = $pdo->query($sql_chambres);
$chambres = $stmt_chambres->fetchAll(PDO::FETCH_ASSOC);

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_client = $_POST['id_client'];
    $id_chambre = $_POST['id_chambre'];
    $date_arrivee = $_POST['date_arrivee'];
    $date_depart = $_POST['date_depart'];
    $statut = $_POST['statut'];
    
    // Validation
    if (empty($id_client) || empty($id_chambre) || empty($date_arrivee) || empty($date_depart)) {
        $error = "Tous les champs sont obligatoires";
    } elseif (strtotime($date_depart) <= strtotime($date_arrivee)) {
        $error = "La date de départ doit être postérieure à la date d'arrivée";
    } else {
        try {
            // Vérifier si la chambre est déjà réservée sur ces dates (sauf pour cette réservation)
            $sql_check = "SELECT COUNT(*) FROM reservations 
                          WHERE id_chambre = :id_chambre 
                          AND id != :id
                          AND statut = 'en cours'
                          AND ((date_arrivee BETWEEN :arrivee AND :depart) 
                               OR (date_depart BETWEEN :arrivee AND :depart)
                               OR (:arrivee BETWEEN date_arrivee AND date_depart)
                               OR (:depart BETWEEN date_arrivee AND date_depart))";
            $stmt_check = $pdo->prepare($sql_check);
            $stmt_check->execute([
                ':id_chambre' => $id_chambre,
                ':id' => $id,
                ':arrivee' => $date_arrivee,
                ':depart' => $date_depart
            ]);
            
            if ($stmt_check->fetchColumn() > 0) {
                $error = "Cette chambre est déjà réservée sur la période choisie";
            } else {
                // Mettre à jour la réservation
                $sql = "UPDATE reservations 
                        SET id_client = :id_client, 
                            id_chambre = :id_chambre, 
                            date_arrivee = :date_arrivee, 
                            date_depart = :date_depart, 
                            statut = :statut
                        WHERE id = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':id_client' => $id_client,
                    ':id_chambre' => $id_chambre,
                    ':date_arrivee' => $date_arrivee,
                    ':date_depart' => $date_depart,
                    ':statut' => $statut,
                    ':id' => $id
                ]);
                
                // Mettre à jour le statut des chambres
                if ($statut == 'en cours') {
                    $sql_update = "UPDATE chambres SET statut = 'Occupée' WHERE id = :id_chambre";
                    $stmt_update = $pdo->prepare($sql_update);
                    $stmt_update->execute([':id_chambre' => $id_chambre]);
                } elseif ($statut == 'terminée' || $statut == 'annulée') {
                    // Vérifier si la chambre n'est plus utilisée par d'autres réservations en cours
                    $sql_check_other = "SELECT COUNT(*) FROM reservations 
                                        WHERE id_chambre = :id_chambre 
                                        AND id != :id 
                                        AND statut = 'en cours'";
                    $stmt_check_other = $pdo->prepare($sql_check_other);
                    $stmt_check_other->execute([
                        ':id_chambre' => $id_chambre,
                        ':id' => $id
                    ]);
                    
                    if ($stmt_check_other->fetchColumn() == 0) {
                        $sql_update = "UPDATE chambres SET statut = 'Disponible' WHERE id = :id_chambre";
                        $stmt_update = $pdo->prepare($sql_update);
                        $stmt_update->execute([':id_chambre' => $id_chambre]);
                    }
                }
                
                $success = "Réservation modifiée avec succès !";
                header("refresh:2;url=reservations.php");
            }
        } catch(PDOException $e) {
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
    <title>Modifier la réservation - Hôtel Paradis</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: #f0f2f5;
            color: #1a1a2e;
        }

        .app {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 280px;
            background: #ffffff;
            border-right: 1px solid #e9ecef;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }

        .logo {
            padding: 30px 24px;
            border-bottom: 1px solid #e9ecef;
            margin-bottom: 20px;
        }

        .logo h2 {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1a1a2e;
        }

        .logo span {
            color: #2c7da0;
        }

        .logo p {
            font-size: 0.75rem;
            color: #6c757d;
            margin-top: 5px;
        }

        .nav-menu {
            list-style: none;
            padding: 0 16px;
        }

        .nav-item {
            margin-bottom: 4px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            color: #495057;
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.2s;
            font-size: 0.95rem;
        }

        .nav-link i {
            width: 24px;
            margin-right: 12px;
            font-size: 1.1rem;
        }

        .nav-link:hover {
            background: #f8f9fa;
            color: #2c7da0;
        }

        .nav-link.active {
            background: #2c7da0;
            color: white;
        }

        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 30px 40px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e9ecef;
        }

        .page-title h1 {
            font-size: 1.75rem;
            font-weight: 600;
            color: #1a1a2e;
        }

        .page-title p {
            color: #6c757d;
            margin-top: 5px;
            font-size: 0.9rem;
        }

        .btn-back {
            background: #6c757d;
            color: white;
            padding: 10px 20px;
            border-radius: 12px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: background 0.2s;
        }

        .btn-back:hover {
            background: #5a6268;
        }

        .form-card {
            background: white;
            border-radius: 20px;
            border: 1px solid #e9ecef;
            padding: 30px;
            max-width: 600px;
            margin: 0 auto;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 500;
            margin-bottom: 8px;
            color: #1a1a2e;
            font-size: 0.9rem;
        }

        select, input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #e9ecef;
            border-radius: 12px;
            font-size: 0.95rem;
            font-family: inherit;
            transition: all 0.2s;
        }

        select:focus, input:focus {
            outline: none;
            border-color: #2c7da0;
            box-shadow: 0 0 0 3px rgba(44, 125, 160, 0.1);
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: #2c7da0;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-submit:hover {
            background: #1a5a78;
        }

        .alert {
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .info-card {
            background: #e7f3ff;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .info-card p {
            margin: 5px 0;
            font-size: 0.9rem;
        }

        @media (max-width: 1024px) {
            .sidebar {
                width: 80px;
            }
            .logo h2, .logo p, .nav-link span {
                display: none;
            }
            .nav-link i {
                margin-right: 0;
                font-size: 1.3rem;
            }
            .main-content {
                margin-left: 80px;
            }
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="app">
        <aside class="sidebar">
            <div class="logo">
                <h2>🏨 <span>Paradis</span></h2>
                <p>Gestion hôtelière</p>
            </div>
            <ul class="nav-menu">
                <li class="nav-item"><a href="index.php" class="nav-link"><i class="fas fa-chart-line"></i><span>Dashboard</span></a></li>
                <li class="nav-item"><a href="chambres.php" class="nav-link"><i class="fas fa-bed"></i><span>Chambres</span></a></li>
                <li class="nav-item"><a href="clients.php" class="nav-link"><i class="fas fa-users"></i><span>Clients</span></a></li>
                <li class="nav-item"><a href="reservations.php" class="nav-link active"><i class="fas fa-calendar-check"></i><span>Réservations</span></a></li>
                <li class="nav-item"><a href="paiements.php" class="nav-link"><i class="fas fa-credit-card"></i><span>Paiements</span></a></li>
            </ul>
        </aside>

        <main class="main-content">
            <div class="top-bar">
                <div class="page-title">
                    <h1>Modifier la réservation</h1>
                    <p>Modifiez les informations de la réservation</p>
                </div>
                <a href="reservations.php" class="btn-back"><i class="fas fa-arrow-left"></i> Retour</a>
            </div>

            <div class="form-card">
                <?php if($success): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                    </div>
                <?php endif; ?>

                <?php if($error): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <div class="info-card">
                    <p><strong>📋 Réservation actuelle :</strong></p>
                    <p>👤 Client : <?php echo htmlspecialchars($reservation['prenom'] . ' ' . $reservation['nom']); ?></p>
                    <p>🛏️ Chambre : <?php echo htmlspecialchars($reservation['chambre_numero']); ?> - <?php echo htmlspecialchars($reservation['type_chambre']); ?></p>
                    <p>💰 Prix : <?php echo number_format($reservation['prix_par_nuit'], 0, ',', ' '); ?> FCFA / nuit</p>
                </div>

                <form method="POST">
                    <div class="form-group">
                        <label for="id_client"><i class="fas fa-user"></i> Client</label>
                        <select name="id_client" id="id_client" required>
                            <option value="">-- Sélectionnez un client --</option>
                            <?php foreach($clients as $client): ?>
                                <option value="<?php echo $client['id']; ?>" <?php echo ($client['id'] == $reservation['id_client']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($client['prenom'] . ' ' . $client['nom'] . ' - ' . $client['contact']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="id_chambre"><i class="fas fa-bed"></i> Chambre</label>
                        <select name="id_chambre" id="id_chambre" required>
                            <option value="">-- Sélectionnez une chambre --</option>
                            <?php foreach($chambres as $chambre): ?>
                                <option value="<?php echo $chambre['id']; ?>" <?php echo ($chambre['id'] == $reservation['id_chambre']) ? 'selected' : ''; ?>>
                                    Chambre <?php echo htmlspecialchars($chambre['numero_chambre']); ?> - <?php echo htmlspecialchars($chambre['type_chambre']); ?> - <?php echo number_format($chambre['prix_par_nuit'], 0, ',', ' '); ?> FCFA/nuit
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="date_arrivee"><i class="fas fa-calendar-plus"></i> Date d'arrivée</label>
                        <input type="date" name="date_arrivee" id="date_arrivee" required value="<?php echo $reservation['date_arrivee']; ?>">
                    </div>

                    <div class="form-group">
                        <label for="date_depart"><i class="fas fa-calendar-minus"></i> Date de départ</label>
                        <input type="date" name="date_depart" id="date_depart" required value="<?php echo $reservation['date_depart']; ?>">
                    </div>

                    <div class="form-group">
                        <label for="statut"><i class="fas fa-tag"></i> Statut</label>
                        <select name="statut" id="statut" required>
                            <option value="en cours" <?php echo ($reservation['statut'] == 'en cours') ? 'selected' : ''; ?>>En cours</option>
                            <option value="terminée" <?php echo ($reservation['statut'] == 'terminée') ? 'selected' : ''; ?>>Terminée</option>
                            <option value="annulée" <?php echo ($reservation['statut'] == 'annulée') ? 'selected' : ''; ?>>Annulée</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Enregistrer les modifications</button>
                </form>
            </div>
        </main>
    </div>

    <script>
        // Empêcher la sélection de dates antérieures
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('date_arrivee').min = today;
        document.getElementById('date_depart').min = today;

        // Vérifier que la date de départ est après la date d'arrivée
        document.getElementById('date_arrivee').addEventListener('change', function() {
            document.getElementById('date_depart').min = this.value;
            if (document.getElementById('date_depart').value <= this.value) {
                document.getElementById('date_depart').value = '';
            }
        });
    </script>
</body>
</html>