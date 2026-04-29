<?php
require_once 'admin_check.php';
require_once 'connexion.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numero_chambre = trim($_POST['numero_chambre']);
    $type_chambre = trim($_POST['type_chambre']);
    $prix_par_nuit = floatval($_POST['prix_par_nuit']);
    $statut = $_POST['statut'];
    
    // Validation
    if (empty($numero_chambre) || empty($type_chambre) || empty($prix_par_nuit)) {
        $error = "Tous les champs sont obligatoires !";
    } else {
        try {
            $sql = "INSERT INTO chambres (numero_chambre, type_chambre, prix_par_nuit, statut) 
                    VALUES (:numero_chambre, :type_chambre, :prix_par_nuit, :statut)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':numero_chambre' => $numero_chambre,
                ':type_chambre' => $type_chambre,
                ':prix_par_nuit' => $prix_par_nuit,
                ':statut' => $statut
            ]);
            $message = "Chambre ajoutée avec succès !";
            // Redirection après 2 secondes
            header("refresh:2;url=chambres.php");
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
    <title>Ajouter une chambre</title>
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
            <h1><i class="fas fa-plus-circle"></i> Ajouter une chambre</h1>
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
                    <label><i class="fas fa-hashtag"></i> Numéro de chambre</label>
                    <input type="text" name="numero_chambre" placeholder="Ex: 101, 102, 201..." required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-bed"></i> Type de chambre</label>
                    <select name="type_chambre" required>
                        <option value="">Sélectionner un type</option>
                        <option value="Simple">Simple</option>
                        <option value="Double">Double</option>
                        <option value="Suite">Suite</option>
                        <option value="Présidentielle">Présidentielle</option>
                    </select>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-money-bill"></i> Prix par nuit (FCFA)</label>
                    <input type="number" name="prix_par_nuit" placeholder="Ex: 25000" required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-info-circle"></i> Statut</label>
                    <select name="statut" required>
                        <option value="Disponible">Disponible</option>
                        <option value="Occupée">Occupée</option>
                    </select>
                </div>

                <div>
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-save"></i> Enregistrer
                    </button>
                    <a href="chambres.php" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>