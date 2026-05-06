<?php
/**
 * Fichier: index.php
 * Rôle: Page d'accueil de NeXa
 *       Affiche le contenu principal et le formulaire de connexion
 */

// Démarrer la session et charger la configuration
require_once 'php/config.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NeXa — Formation Professionnelle</title>
    <link rel="stylesheet" href="css/style_commun.css">
    <link rel="stylesheet" href="css/index.css">
</head>
<body>

<!-- ===================================================== -->
<!-- BARRE DE NAVIGATION -->
<!-- ===================================================== -->
<nav class="nav">
    <div class="name">
        <a href="index.php"><h2 class="logo"><span class="color">N</span>e<span class="color">X</span>a</h2></a>
    </div>
    
    <!-- Affichage user connecté -->
    <div class="user-info">
        <?php if(isset($_SESSION['utilisateur_id'])): ?>
            <span>👋 Bonjour <?php echo htmlspecialchars($_SESSION['utilisateur_prenom']); ?></span>
            <a href="php/logout.php">Déconnexion</a>
        <?php endif; ?>
    </div>
    
    <ul class="menu">
        <li><a href="#home" class="link active">Accueil</a></li>
        <li><a href="#categories" class="link">Catégories</a></li>
        <li><a href="choix.php" class="link">Formations</a></li>
        <li><a href="#teachers" class="link">Enseignants</a></li>
        <li><a href="#opinions" class="link">Avis</a></li>
        <li><a href="#contact" class="link">Contact</a></li>
    </ul>
</nav>

<!-- ===================================================== -->
<!-- SECTION HOME (BANNIÈRE) -->
<!-- ===================================================== -->
<section class="home" id="home">
    <div class="home-bg">
        <img class="home-bg-img" src="https://images.unsplash.com/photo-1519681393784-d120267933ba?w=1600&q=80" alt="Background">
        <div class="home-bg-overlay"></div>
    </div>
    
    <div class="home-inner">
        <!-- Partie gauche - Texte -->
        <div class="home-left">
            <h1 class="home-title">
                Formations <span class="color">Tech</span><br>
                &amp; <span class="color">Certifiantes</span>
            </h1>
            <p class="home-desc">
                NeXa est votre plateforme de formation professionnelle.<br>
                Online et présentiel. IA, Dev, Cloud, Design — boostez votre carrière.
            </p>
            <a href="choix.php" class="home-btn">Explorer les formations</a>
        </div>
        
        <!-- Partie droite - Formulaire de connexion -->
        <div class="home-right">
            <div class="login-panel">
                <h2 class="login-title">Connexion</h2>
                
                <!-- Affichage des messages -->
                <?php if(isset($_SESSION['erreur_login'])): ?>
                    <div class="error-box" style="margin-bottom: 15px; padding: 8px;">
                        <p style="margin: 0;"><?php echo $_SESSION['erreur_login']; unset($_SESSION['erreur_login']); ?></p>
                    </div>
                <?php endif; ?>
                
                <?php if(isset($_GET['inscription']) && $_GET['inscription'] == 'success'): ?>
                    <div class="success-box" style="margin-bottom: 15px; padding: 8px;">
                        <p style="margin: 0;">✓ Inscription réussie ! Connectez-vous.</p>
                    </div>
                <?php endif; ?>
                
                <?php if(isset($_GET['login']) && $_GET['login'] == 'success'): ?>
                    <div class="success-box" style="margin-bottom: 15px; padding: 8px;">
                        <p style="margin: 0;">✓ Connexion réussie ! Bienvenue.</p>
                    </div>
                <?php endif; ?>
                
                <!-- Formulaire de connexion -->
                <form action="php/login_traitement.php" method="POST">
                    <input type="email" name="email" class="login-input" placeholder="Email" required>
                    <input type="password" name="password" class="login-input" placeholder="Mot de passe" required>
                    <button type="submit" class="login-btn">Se connecter</button>
                    <p class="login-signup">Pas de compte ? <a href="inscr.php" class="login-link">Inscrivez-vous</a></p>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Statistiques -->
    <div class="home-stats">
        <div class="hero-stat">
            <div class="stat-num">2 400+</div>
            <div class="stat-label">Étudiants</div>
        </div>
        <div class="home-stat">
            <div class="stat-num">48</div>
            <div class="stat-label">Formations</div>
        </div>
        <div class="home-stat">
            <div class="stat-num">98%</div>
            <div class="stat-label">Satisfaction</div>
        </div>
        <div class="hero-stat">
            <div class="stat-num">12</div>
            <div class="stat-label">Experts</div>
        </div>
    </div>
</section>

<!-- ===================================================== -->
<!-- SECTION CATÉGORIES -->
<!-- ===================================================== -->
<section class="categories" id="categories">
    <div class="container">
        <div class="section-header">
            <span class="tric">Domaines</span>
            <h2 class="section-title">Explorez nos <span class="color">catégories</span></h2>
            <p class="section-text">Choisissez votre domaine et démarrez votre parcours vers l'excellence.</p>
        </div>
        <div class="categories-grid">
            <div class="cat-card"><div class="cat-icon">🤖</div><div class="cat-name">IA & ML</div><div class="cat-count">8 formations</div></div>
            <div class="cat-card"><div class="cat-icon">💻</div><div class="cat-name">Web Dev</div><div class="cat-count">10 formations</div></div>
            <div class="cat-card"><div class="cat-icon">📱</div><div class="cat-name">Mobile</div><div class="cat-count">5 formations</div></div>
            <div class="cat-card"><div class="cat-icon">☁️</div><div class="cat-name">Cloud</div><div class="cat-count">4 formations</div></div>
            <div class="cat-card"><div class="cat-icon">🔒</div><div class="cat-name">Cyber</div><div class="cat-count">4 formations</div></div>
            <div class="cat-card"><div class="cat-icon">🎨</div><div class="cat-name">UI/UX</div><div class="cat-count">4 formations</div></div>
            <div class="cat-card"><div class="cat-icon">📊</div><div class="cat-name">Data Science</div><div class="cat-count">6 formations</div></div>
        </div>
    </div>
</section>

<!-- ===================================================== -->
<!-- SECTION ENSEIGNANTS -->
<!-- ===================================================== -->
<section class="teachers" id="teachers">
    <div class="container">
        <div class="section-header">
            <span class="tric">Équipe</span>
            <h2 class="section-title">Nos <span class="color">experts</span></h2>
            <p class="section-text">Des professionnels passionnés qui partagent leur expertise.</p>
        </div>
        <div class="teachers-grid">
            <div class="teacher-card">
                <img class="teacher-photo" src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200&q=80" alt="Amine">
                <div class="teacher-name">Amine Bensalem</div>
                <div class="teacher-specialty">AI & Machine Learning</div>
                <div class="teacher-exp">8 ans · Ex-Google</div>
            </div>
            <div class="teacher-card">
                <img class="teacher-photo" src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?w=200&q=80" alt="Sara">
                <div class="teacher-name">Sara Khattabi</div>
                <div class="teacher-specialty">Full Stack Dev</div>
                <div class="teacher-exp">6 ans · Freelance</div>
            </div>
            <div class="teacher-card">
                <img class="teacher-photo" src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=200&q=80" alt="Karim">
                <div class="teacher-name">Karim Messaoudi</div>
                <div class="teacher-specialty">Cybersécurité</div>
                <div class="teacher-exp">10 ans · CEH</div>
            </div>
            <div class="teacher-card">
                <img class="teacher-photo" src="https://images.unsplash.com/photo-1580489944761-15a19d654956?w=200&q=80" alt="Nadia">
                <div class="teacher-name">Nadia Aouali</div>
                <div class="teacher-specialty">UI/UX Design</div>
                <div class="teacher-exp">5 ans · Ex-Uber</div>
            </div>
        </div>
    </div>
</section>

<!-- ===================================================== -->
<!-- SECTION AVIS -->
<!-- ===================================================== -->
<section class="opinions" id="opinions">
    <div class="container">
        <div class="section-header">
            <span class="tric">Avis</span>
            <h2 class="section-title">Ce que disent nos <span class="color">étudiants</span></h2>
            <p class="section-text">Plus de 2 400 étudiants ont