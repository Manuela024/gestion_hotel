<?php
require_once 'connexion.php';

$message = '';
$error = '';
$chambre_info = null;
$chambre_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($chambre_id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM chambres WHERE id = :id AND statut = 'Disponible'");
    $stmt->execute([':id' => $chambre_id]);
    $chambre_info = $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $contact = trim($_POST['contact']);
    $piece_identite = trim($_POST['piece_identite']);
    $id_chambre = intval($_POST['id_chambre']);
    $date_arrivee = $_POST['date_arrivee'];
    $date_depart = $_POST['date_depart'];
    
    if (empty($nom) || empty($prenom) || empty($contact) || empty($piece_identite) || empty($id_chambre) || empty($date_arrivee) || empty($date_depart)) {
        $error = "Tous les champs sont obligatoires. On a besoin de savoir qui tu es !";
    } elseif ($date_arrivee >= $date_depart) {
        $error = "La date de départ doit être après la date d'arrivée. Logique, non ?";
    } else {
        try {
            $pdo->beginTransaction();
            
            // Vérifier si la chambre est libre
            $check = $pdo->prepare("SELECT COUNT(*) FROM reservations 
                WHERE id_chambre = :id_chambre AND statut = 'en cours'
                AND ((date_arrivee BETWEEN :arrivee AND :depart)
                OR (date_depart BETWEEN :arrivee AND :depart)
                OR (:arrivee BETWEEN date_arrivee AND date_depart))");
            $check->execute([
                ':id_chambre' => $id_chambre,
                ':arrivee' => $date_arrivee,
                ':depart' => $date_depart
            ]);
            
            if ($check->fetchColumn() > 0) {
                $error = "Désolé, cette chambre est déjà prise pour ces dates. Une autre peut-être ?";
                $pdo->rollBack();
            } else {
                // Insérer le client
                $client = $pdo->prepare("INSERT INTO clients (nom, prenom, contact, piece_identite) VALUES (:nom, :prenom, :contact, :piece_identite)");
                $client->execute([
                    ':nom' => $nom,
                    ':prenom' => $prenom,
                    ':contact' => $contact,
                    ':piece_identite' => $piece_identite
                ]);
                $id_client = $pdo->lastInsertId();
                
                // Insérer la réservation
                $reservation = $pdo->prepare("INSERT INTO reservations (id_client, id_chambre, date_arrivee, date_depart, statut) VALUES (:id_client, :id_chambre, :date_arrivee, :date_depart, 'en cours')");
                $reservation->execute([
                    ':id_client' => $id_client,
                    ':id_chambre' => $id_chambre,
                    ':date_arrivee' => $date_arrivee,
                    ':date_depart' => $date_depart
                ]);
                
                // Changer statut chambre
                $pdo->prepare("UPDATE chambres SET statut = 'Occupée' WHERE id = :id")->execute([':id' => $id_chambre]);
                
                $pdo->commit();
                
                // Calcul du nombre de nuits
                $arrivee = new DateTime($date_arrivee);
                $depart = new DateTime($date_depart);
                $nuits = $arrivee->diff($depart)->days;
                
                $message = "✅ C'est bon ! Ta chambre est réservée. On t'attend le " . date('d/m/Y', strtotime($date_arrivee)) . ".";
            }
        } catch (PDOException $e) {
            $pdo->rollBack();
            $error = "Une erreur technique. Réessaie ou appelle-nous au +225 27 22 48 12 34.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réserver - Hôtel Paradise</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #fffaf5;
            line-height: 1.6;
            color: #2c2c2c;
        }

        nav {
            background: #111111;
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .logo {
            color: #d4a056;
            font-size: 1.6rem;
            font-weight: bold;
            text-decoration: none;
        }

        .logo span {
            color: #fff;
            font-weight: normal;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 1.5rem;
        }

        .nav-links a {
            color: #fff;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .nav-links a:hover {
            color: #d4a056;
        }

        .container {
            max-width: 700px;
            margin: 3rem auto;
            padding: 0 1.5rem;
        }

        .card {
            background: #fff;
            border: 1px solid #eee;
            padding: 2rem;
        }

        .card h1 {
            font-size: 1.8rem;
            font-weight: 400;
            margin-bottom: 0.5rem;
            color: #1a1a1a;
        }

        .card h1 i {
            color: #d4a056;
            margin-right: 0.5rem;
        }

        .sous-titre {
            color: #777;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            border-left: 3px solid #d4a056;
            padding-left: 1rem;
        }

        .chambre-recap {
            background: #fafaf5;
            padding: 1rem;
            margin-bottom: 1.5rem;
            border: 1px solid #eee;
        }

        .chambre-recap h3 {
            font-size: 1.2rem;
            margin-bottom: 0.3rem;
        }

        .prix {
            color: #d4a056;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .form-group {
            margin-bottom: 1.2rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.4rem;
            font-weight: 500;
            font-size: 0.85rem;
            color: #333;
        }

        .form-group label i {
            color: #d4a056;
            width: 20px;
        }

        .form-group input {
            width: 100%;
            padding: 0.7rem;
            border: 1px solid #ddd;
            background: #fff;
            font-size: 0.9rem;
        }

        .form-group input:focus {
            outline: none;
            border-color: #d4a056;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .btn-submit {
            background: #1a1a1a;
            color: #fff;
            border: none;
            padding: 0.8rem 1.5rem;
            font-size: 1rem;
            cursor: pointer;
            width: 100%;
            transition: background 0.3s;
        }

        .btn-submit:hover {
            background: #d4a056;
            color: #111;
        }

        .alert-success {
            background: #e8f5e9;
            border-left: 4px solid #4caf50;
            padding: 1rem;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }

        .alert-error {
            background: #ffebee;
            border-left: 4px solid #e53935;
            padding: 1rem;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }

        .btn-retour {
            display: inline-block;
            margin-top: 1rem;
            color: #777;
            text-decoration: none;
            font-size: 0.85rem;
        }

        .btn-retour:hover {
            color: #d4a056;
        }

        footer {
            background: #111;
            color: #aaa;
            text-align: center;
            padding: 1.5rem;
            margin-top: 3rem;
            font-size: 0.8rem;
        }

        @media (max-width: 600px) {
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
            .card {
                padding: 1.5rem;
            }
            .nav-links {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>

<nav>
    <a href="index_public.php" class="logo">Hôtel <span>Le Détour</span></a>
    <ul class="nav-links">
        <li><a href="index_public.php">Accueil</a></li>
        <li><a href="index_public.php#chambres">Chambres</a></li>
        <li><a href="index_public.php#contact">Contact</a></li>
    </ul>
</nav>

<div class="container">
    <div class="card">
        <?php if($message): ?>
            <div class="alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $message; ?>
                <div style="margin-top: 0.8rem;">
                    <a href="index_public.php" class="btn-retour"><i class="fas fa-arrow-left"></i> Retour à l'accueil</a>
                </div>
            </div>
        <?php else: ?>
            <h1><i class="fas fa-calendar-check"></i> Réserver</h1>
            <div class="sous-titre">Remplis le formulaire, on s'occupe du reste.</div>

            <?php if($error): ?>
                <div class="alert-error">
                    <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if($chambre_info): ?>
                <div class="chambre-recap">
                    <h3>Chambre <?php echo $chambre_info['numero_chambre']; ?> — <?php echo $chambre_info['type_chambre']; ?></h3>
                    <div class="prix"><?php echo number_format($chambre_info['prix_par_nuit'], 0, ',', ' '); ?> FCFA la nuit</div>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Prénom</label>
                        <input type="text" name="prenom" required placeholder="Ton prénom">
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Nom</label>
                        <input type="text" name="nom" required placeholder="Ton nom">
                    </div>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-phone"></i> Téléphone</label>
                    <input type="tel" name="contact" required placeholder="Ex: 07 07 07 07 07">
                </div>

                <div class="form-group">
                    <label><i class="fas fa-id-card"></i> Pièce d'identité (CNI, passeport...)</label>
                    <input type="text" name="piece_identite" required placeholder="Numéro CNI / passeport">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-calendar-alt"></i> Arrivée</label>
                        <input type="date" name="date_arrivee" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-calendar-check"></i> Départ</label>
                        <input type="date" name="date_depart" required min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
                    </div>
                </div>

                <input type="hidden" name="id_chambre" value="<?php echo $chambre_id; ?>">

                <button type="submit" class="btn-submit"><i class="fas fa-check"></i> Je réserve</button>
            </form>

            <div style="margin-top: 1.5rem; font-size: 0.8rem; color: #888; text-align: center;">
                <i class="fas fa-info-circle"></i> On te confirmera par téléphone. Paiement sur place.
            </div>
        <?php endif; ?>
    </div>
</div>

<footer>
    <p>Hôtel Paradise — Abidjan, Treichville — Appelle-nous : +225 27 22 48 12 34</p>
</footer>

<script>
    // Empêcher la date de départ d'être avant la date d'arrivée
    const dateArrivee = document.querySelector('input[name="date_arrivee"]');
    const dateDepart = document.querySelector('input[name="date_depart"]');
    
    if(dateArrivee && dateDepart) {
        dateArrivee.addEventListener('change', function() {
            dateDepart.min = this.value;
            if(dateDepart.value < this.value) {
                dateDepart.value = this.value;
            }
        });
    }
</script>

</body>
</html>