<?php
session_start();
include 'connexion.php';

if(isset($_POST['connexion'])){
    $login = $_POST['login'];
    $mot_de_passe = MD5($_POST['mot_de_passe']);

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE login=? AND mot_de_passe=?");
    $stmt->execute([$login, $mot_de_passe]);
    $admin = $stmt->fetch();

    if($admin){
        $_SESSION['admin'] = $admin['login'];
        header("Location: admin.php");
        exit();
    } else {
        $erreur = "Login ou mot de passe incorrect !";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hôtel Prestige — Connexion Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-logo">🏨</div>
        <h1>Hôtel Prestige</h1>
        <p>Espace Administrateur</p>

        <?php if(isset($erreur)): ?>
            <div class="alert-danger"><?= $erreur ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <label>Login</label>
                <input type="text" name="login" placeholder="Entrez votre login" required>
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="mot_de_passe" placeholder="Entrez votre mot de passe" required>
            </div>
            <button type="submit" name="connexion" class="btn-login">Se connecter</button>
        </form>
        <a href="index.php" class="retour">← Retour au site</a>
    </div>
</body>
</html>