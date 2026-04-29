<?php
require_once 'connexion.php';

// Récupérer les chambres disponibles
$sql = "SELECT * FROM chambres WHERE statut = 'Disponible' ORDER BY id LIMIT 6";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$chambres = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hôtel Paradise - Réservation en ligne</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* (Garde tous les styles que tu avais déjà) */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        nav {
            background: #1a1a2e;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 20px rgba(0,0,0,0.3);
            transition: all 0.3s ease;
        }

        .logo {
            color: #e9a23b;
            font-size: 1.8rem;
            font-weight: bold;
            text-decoration: none;
        }

        .logo span {
            color: #fff;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-links a {
            color: #fff;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: #e9a23b;
        }

        .menu-icon {
            display: none;
            font-size: 1.5rem;
            color: #fff;
            cursor: pointer;
        }

        .hero {
            height: 100vh;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                        url('https://images.unsplash.com/photo-1566073771259-6a8506099945?w=1600');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #fff;
            margin-top: 0;
        }

        .hero-content {
            max-width: 800px;
            padding: 2rem;
            animation: fadeInUp 1s ease;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .hero-content p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }

        .btn-reserver {
            display: inline-block;
            background: #e9a23b;
            color: #1a1a2e;
            padding: 1rem 2.5rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: bold;
            transition: transform 0.3s, background 0.3s;
        }

        .btn-reserver:hover {
            background: #d4912c;
            transform: scale(1.05);
        }

        section {
            padding: 5rem 5%;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            position: relative;
        }

        .section-title::after {
            content: '';
            width: 80px;
            height: 4px;
            background: #e9a23b;
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
        }

        .about {
            background: #f9f9f9;
        }

        .about-container {
            display: flex;
            gap: 3rem;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        .about-text {
            flex: 1;
        }

        .about-text h3 {
            font-size: 1.8rem;
            margin-bottom: 1rem;
            color: #1a1a2e;
        }

        .about-text p {
            margin-bottom: 1rem;
            color: #666;
        }

        .about-image {
            flex: 1;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .about-image img {
            width: 100%;
            height: auto;
            transition: transform 0.5s;
        }

        .about-image:hover img {
            transform: scale(1.05);
        }

        .chambres {
            background: #fff;
        }

        .chambres-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .chambre-card {
            background: #fff;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .chambre-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }

        .chambre-image {
            height: 250px;
            overflow: hidden;
            position: relative;
        }

        .chambre-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .chambre-card:hover .chambre-image img {
            transform: scale(1.1);
        }

        .prix-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: #e9a23b;
            color: #1a1a2e;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-weight: bold;
        }

        .chambre-info {
            padding: 1.5rem;
        }

        .chambre-info h3 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: #1a1a2e;
        }

        .chambre-type {
            color: #e9a23b;
            font-weight: bold;
            margin-bottom: 1rem;
        }

        .chambre-desc {
            color: #666;
            margin-bottom: 1rem;
        }

        .equipements {
            display: flex;
            flex-wrap: wrap;
            gap: 0.8rem;
            margin-bottom: 1.5rem;
        }

        .equipements span {
            background: #f0f0f0;
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            font-size: 0.8rem;
            color: #555;
        }

        .btn-details {
            display: inline-block;
            background: #1a1a2e;
            color: #fff;
            padding: 0.7rem 1.5rem;
            border-radius: 50px;
            text-decoration: none;
            transition: background 0.3s;
        }

        .btn-details:hover {
            background: #e9a23b;
            color: #1a1a2e;
        }

        .services {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: #fff;
        }

        .services .section-title::after {
            background: #e9a23b;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .service-item {
            text-align: center;
            padding: 2rem;
            transition: transform 0.3s;
        }

        .service-item:hover {
            transform: translateY(-10px);
        }

        .service-item i {
            font-size: 3rem;
            color: #e9a23b;
            margin-bottom: 1rem;
        }

        .service-item h3 {
            margin-bottom: 1rem;
        }

        footer {
            background: #0f0f1a;
            color: #fff;
            padding: 3rem 5% 1rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-section h3 {
            margin-bottom: 1rem;
            color: #e9a23b;
        }

        .footer-section p, .footer-section a {
            color: #aaa;
            text-decoration: none;
            line-height: 2;
        }

        .footer-section a:hover {
            color: #e9a23b;
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-links a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: #1a1a2e;
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            transition: background 0.3s;
        }

        .social-links a:hover {
            background: #e9a23b;
            color: #1a1a2e;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            margin-top: 2rem;
            border-top: 1px solid #333;
            color: #aaa;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 768px) {
            .menu-icon {
                display: block;
            }

            .nav-links {
                position: fixed;
                top: 70px;
                left: -100%;
                width: 100%;
                height: calc(100vh - 70px);
                background: #1a1a2e;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                transition: left 0.3s;
            }

            .nav-links.active {
                left: 0;
            }

            .hero-content h1 {
                font-size: 2rem;
            }

            .about-container {
                flex-direction: column;
            }

            .section-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>

<nav>
    <a href="#" class="logo">Hôtel <span>Paradise</span></a>
    <div class="menu-icon" onclick="toggleMenu()">
        <i class="fas fa-bars"></i>
    </div>
    <ul class="nav-links" id="navLinks">
        <li><a href="#home">Accueil</a></li>
        <li><a href="#about">À propos</a></li>
        <li><a href="#chambres">Chambres</a></li>
        <li><a href="#services">Services</a></li>
        <li><a href="#contact">Contact</a></li>
        <li><a href="reserver_public.php" class="btn-reserver" style="padding: 0.5rem 1.5rem;">Réserver</a></li>
    </ul>
</nav>

<section class="hero" id="home">
    <div class="hero-content">
        <h1>Bienvenue à l'Hôtel Paradise</h1>
        <p>Découvrez un luxe inégalé et un service exceptionnel au cœur de la Côte d'Ivoire</p>
        <a href="reserver_public.php" class="btn-reserver">Réservez dès maintenant</a>
    </div>
</section>

<section class="about fade-in" id="about">
    <div class="about-container">
        <div class="about-text">
            <h3>Votre séjour de rêve commence ici</h3>
            <p>L'Hôtel Paradise est un établissement de luxe situé au cœur d'Abidjan, offrant une expérience unique alliant confort moderne et hospitalité africaine.</p>
            <p>Avec nos chambres élégamment décorées, notre restaurant gastronomique et notre personnel attentionné, nous faisons de chaque séjour un moment inoubliable.</p>
            <p>Que vous soyez en voyage d'affaires ou en vacances, notre équipe est dédiée à rendre votre expérience parfaite.</p>
        </div>
        <div class="about-image">
            <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=600" alt="Intérieur hôtel">
        </div>
    </div>
</section>

<section class="chambres fade-in" id="chambres">
    <h2 class="section-title">Nos Chambres</h2>
    <div class="chambres-grid">
        <?php foreach($chambres as $chambre): ?>
        <div class="chambre-card">
            <div class="chambre-image">
                <?php
                $imageMap = [
                    'Simple' => 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=500',
                    'Double' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=500',
                    'Suite' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=500',
                    'Présidentielle' => 'https://images.unsplash.com/photo-1631049552057-403cdb8f0658?w=500'
                ];
                $imageUrl = $imageMap[$chambre['type_chambre']] ?? 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=500';
                ?>
                <img src="<?php echo $imageUrl; ?>" alt="Chambre <?php echo $chambre['type_chambre']; ?>">
                <div class="prix-badge">
                    <?php echo number_format($chambre['prix_par_nuit'], 0, ',', ' '); ?> FCFA <span style="font-size: 0.7rem;">/nuit</span>
                </div>
            </div>
            <div class="chambre-info">
                <h3>Chambre <?php echo $chambre['numero_chambre']; ?></h3>
                <div class="chambre-type"><?php echo $chambre['type_chambre']; ?></div>
                <p class="chambre-desc">
                    <?php
                    $descMap = [
                        'Simple' => 'Chambre confortable avec lit simple, parfaite pour les voyageurs solo.',
                        'Double' => 'Espace spacieux avec lit double, idéal pour les couples.',
                        'Suite' => 'Suite luxueuse avec salon séparé et vue panoramique.',
                        'Présidentielle' => 'Suite présidentielle avec jacuzzi, terrasse et service VIP.'
                    ];
                    echo $descMap[$chambre['type_chambre']] ?? 'Chambre confortable avec tout le nécessaire.';
                    ?>
                </p>
                <div class="equipements">
                    <?php
                    $equipMap = [
                        'Simple' => ['WiFi', 'Clim', 'TV'],
                        'Double' => ['WiFi', 'Clim', 'TV', 'Mini-bar'],
                        'Suite' => ['WiFi', 'Clim', 'TV', 'Mini-bar', 'Jacuzzi'],
                        'Présidentielle' => ['WiFi', 'Clim', 'TV', 'Mini-bar', 'Jacuzzi', 'Terrasse']
                    ];
                    $equips = $equipMap[$chambre['type_chambre']] ?? ['WiFi', 'Clim'];
                    foreach($equips as $equip):
                    ?>
                    <span><i class="fas fa-check-circle" style="color: #e9a23b; font-size: 0.7rem;"></i> <?php echo $equip; ?></span>
                    <?php endforeach; ?>
                </div>
                <a href="reserver_public.php?id=<?php echo $chambre['id']; ?>" class="btn-details">Réserver cette chambre →</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="services fade-in" id="services">
    <h2 class="section-title">Nos Services</h2>
    <div class="services-grid">
        <div class="service-item">
            <i class="fas fa-utensils"></i>
            <h3>Restaurant Gastronomique</h3>
            <p>Cuisine internationale et locale préparée par nos chefs étoilés</p>
        </div>
        <div class="service-item">
            <i class="fas fa-dumbbell"></i>
            <h3>Salle de Sport</h3>
            <p>Équipements modernes pour garder la forme pendant votre séjour</p>
        </div>
        <div class="service-item">
            <i class="fas fa-swimming-pool"></i>
            <h3>Piscine à débordement</h3>
            <p>Piscine chauffée avec vue imprenable sur la ville</p>
        </div>
        <div class="service-item">
            <i class="fas fa-spa"></i>
            <h3>Spa & Bien-être</h3>
            <p>Massages, sauna et soins relaxants</p>
        </div>
        <div class="service-item">
            <i class="fas fa-wifi"></i>
            <h3>WiFi Haut Débit</h3>
            <p>Connexion gratuite dans tout l'établissement</p>
        </div>
        <div class="service-item">
            <i class="fas fa-car"></i>
            <h3>Parking Gratuit</h3>
            <p>Parking sécurisé pour nos clients</p>
        </div>
    </div>
</section>

<footer id="contact">
    <div class="footer-content">
        <div class="footer-section">
            <h3>Hôtel Paradise</h3>
            <p>Le luxe et le confort à la portée de tous.</p>
            <div class="social-links">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>
        <div class="footer-section">
            <h3>Liens Rapides</h3>
            <p><a href="#home">Accueil</a></p>
            <p><a href="#about">À propos</a></p>
            <p><a href="#chambres">Chambres</a></p>
            <p><a href="#services">Services</a></p>
        </div>
        <div class="footer-section">
            <h3>Contact</h3>
            <p><i class="fas fa-map-marker-alt"></i> Abidjan, Côte d'Ivoire</p>
            <p><i class="fas fa-phone"></i> +225 27 22 00 00 00</p>
            <p><i class="fas fa-envelope"></i> contact@hotelparadise.ci</p>
        </div>
        <div class="footer-section">
            <h3>Administration</h3>
            <p><a href="admin_login.php"><i class="fas fa-lock"></i> Espace Administrateur</a></p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; 2026 Hôtel Paradise - Tous droits réservés <br> by Manuel'a</p>
    </div>
</footer>

<script>
    function toggleMenu() {
        const navLinks = document.getElementById('navLinks');
        navLinks.classList.toggle('active');
    }

    document.querySelectorAll('.nav-links a').forEach(link => {
        link.addEventListener('click', () => {
            document.getElementById('navLinks').classList.remove('active');
        });
    });

    const fadeElements = document.querySelectorAll('.fade-in');
    
    function checkFade() {
        fadeElements.forEach(el => {
            const rect = el.getBoundingClientRect();
            const windowHeight = window.innerHeight;
            if (rect.top <= windowHeight - 100) {
                el.classList.add('visible');
            }
        });
    }

    window.addEventListener('scroll', checkFade);
    window.addEventListener('load', checkFade);

    window.addEventListener('scroll', () => {
        const nav = document.querySelector('nav');
        if (window.scrollY > 50) {
            nav.style.background = '#0f0f1a';
            nav.style.padding = '0.7rem 5%';
        } else {
            nav.style.background = '#1a1a2e';
            nav.style.padding = '1rem 5%';
        }
    });
</script>

</body>
</html>