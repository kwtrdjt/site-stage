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
    <title>NeXa</title>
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
            <span> Bonjour <?php echo htmlspecialchars($_SESSION['utilisateur_prenom']); ?></span>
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
 </header>

<main>
<!-- SECTIONS -->
 <section class="home" id="home">
    <div class="home-inner">
        <!-- Partie gauche - Texte -->
        <div class="home-left">
            <h1 class="home-title">
                Formations <span class="color">Tech</span><br>
                 <span class="color">Certifiantes</span>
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
                        <p style="margin: 0;"> Inscription réussie ! Connectez-vous.</p>
                    </div>
                <?php endif; ?>
                
                <?php if(isset($_GET['login']) && $_GET['login'] == 'success'): ?>
                    <div class="success-box" style="margin-bottom: 15px; padding: 8px;">
                        <p style="margin: 0;"> Connexion réussie ! Bienvenue.</p>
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


<!-- CATÉGORIES -->

 <section class="categories" id="categories">
    <div class="container">
        <div class="section-header">
            <span class="tric">Domaines</span>
            <h2 class="section-title">Explorez nos <span class="color">catégories</span></h2>
            <p class="section-text">Choisissez votre domaine et démarrez votre parcours vers l'excellence.</p>
        </div>
        <div class="categories-grid">
            <div class="cat-card"><div class="cat-icon"></div><div class="cat-name">IA & ML</div><div class="cat-count">8 formations</div></div>
            <div class="cat-card"><div class="cat-icon"></div><div class="cat-name">Web Dev</div><div class="cat-count">10 formations</div></div>
            <div class="cat-card"><div class="cat-icon"></div><div class="cat-name">Mobile</div><div class="cat-count">5 formations</div></div>
            <div class="cat-card"><div class="cat-icon"></div><div class="cat-name">Cloud</div><div class="cat-count">4 formations</div></div>
            <div class="cat-card"><div class="cat-icon"></div><div class="cat-name">Cyber</div><div class="cat-count">4 formations</div></div>
            <div class="cat-card"><div class="cat-icon"></div><div class="cat-name">UI/UX</div><div class="cat-count">4 formations</div></div>
            <div class="cat-card"><div class="cat-icon"></div><div class="cat-name">Data Science</div><div class="cat-count">6 formations</div></div>
        </div>
    </div>
 </section>


<!--  ENSEIGNANTS -->

 <section class="teachers" id="teachers">
    <div class="container">
        <div class="section-header">
            <span class="tric">Équipe</span>
            <h2 class="section-title">Nos <span class="color">experts</span></h2>
            <p class="section-text">Des professionnels passionnés qui partagent leur expertise.</p>
        </div>
        <div class="teachers-grid">
            <div class="teacher-card">
                <img class="teacher-photo" src="c:\Users\One Tech Dz\OneDrive\Dokumenter\amine.png" alt="Amine">
                <div class="teacher-name">Amine Bensalem</div>
                <div class="teacher-specialty">AI & Machine Learning</div>
                <div class="teacher-exp">8 ans · Ex-Google</div>
            </div>
            <div class="teacher-card">
                <img class="teacher-photo" src="c:\Users\One Tech Dz\OneDrive\Dokumenter\sara.png" alt="Sara">
                <div class="teacher-name">Sara Khattabi</div>
                <div class="teacher-specialty">Full Stack Dev</div>
                <div class="teacher-exp">6 ans · Freelance</div>
            </div>
            <div class="teacher-card">
                <img class="teacher-photo" src="c:\Users\One Tech Dz\OneDrive\Dokumenter\karim.png" alt="Karim">
                <div class="teacher-name">Karim Messaoudi</div>
                <div class="teacher-specialty">Cybersécurité</div>
                <div class="teacher-exp">10 ans · CEH</div>
            </div>
            <div class="teacher-card">
                <img class="teacher-photo" src="c:\Users\One Tech Dz\OneDrive\Dokumenter\nadia.png" alt="Nadia">
                <div class="teacher-name">Nadia Aouali</div>
                <div class="teacher-specialty">UI/UX Design</div>
                <div class="teacher-exp">5 ans · Ex-Uber</div>
            </div>
        </div>
    </div>
 </section>

 <!-- ======== OPINIONS ======== -->
  <section class="opinions" id="opinions">
    <div class="con">
      <div class="section-header">
        <span class="tric">Avis</span>
        <h2 class="section-title">Ce que disent nos <span class="color">étudiants</span></h2>
        <p class="section-text">Plus de 2 400 étudiants ont transformé leur carrière avec NeXa.</p>
      </div>
      <div class="opinions-corirented">
        <div class="opinions-card">
          <p class="opinions-text">"La formation IA de NeXa m'a permis de décrocher un poste de Data Scientist en seulement 3 mois. Le niveau est vraiment exceptionnel."</p>
          <div class="opinions-author">
            <div class="author-profile">YB</div>
            <div class="author-info">
              <div class="author-name">Yacine Bouzid</div>
              <div class="author-course">Bootcamp IA</div>
            </div>
          </div>
        </div>
        <div class="opinions-card">
          <p class="opinions-text">"Meilleure investissement de ma vie. Full Stack m'a donné toutes les compétences pour lancer mon agence web."</p>
          <div class="opinions-author">
            <div class="author-profile">LM</div>
            <div class="author-info">
              <div class="author-name">Lyna Mazouz</div>
              <div class="author-course">Full Stack Web Dev</div>
            </div>
          </div>
        </div>
        <div class="opinions-card">
          <p class="opinions-text">"J'ai obtenu mon certificat CEH grâce au cours de cybersécurité. Les formateurs sont de vrais experts. Je recommande à 100%."</p>
          <div class="opinions-author">
            <div class="author-profile">RD</div>
            <div class="author-info">
              <div class="author-name">Riad Djebbari</div>
              <div class="author-course">Cybersécurité</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ======== CONTACT ======== -->
  <section class="contact" id="contact">
    <div class="con">
      <div class="section-header">
        <span class="tric">Contact</span>
        <h2 class="section-title">Contactez-<span class="color">nous</span></h2>
        <p class="section-text">Une question ? Notre équipe vous répond dans les 24h.</p>
      </div>
      <div class="contact-corirented">
        <div class="contact-info">
          <div class="contact-item">
            <div class="contact-app"> Email</div>
            <div class="contact-value">contactnexa@gmail.com</div>
          </div>
          <div class="contact-item">
            <div class="contact-app"> WhatsApp</div>
            <div class="contact-value">+213 XX XX XX XX</div>
          </div>
          <div class="contact-item">
            <div class="contact-app"> LinkedIn</div>
            <div class="contact-value">linkedin.com/company/nexa-dz</div>
          </div>
          <div class="contact-item">
            <div class="contact-app"> Adresse</div>
            <div class="contact-value">Alger Centre, Algérie</div>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>
  <!-- ======== FOOTER ======== -->
<footer class="footer">
    <div class="con">
      <div class="footer-corirented">
        <div class="footer-nexa">
          <h2 class="logo"><span class="color">N</span>e<span class="grad">X</span>a</h2>
          <p class="footer-desc">Plateforme de formation professionnelle certifiante. Online et présentiel. Boostez votre carrière tech.</p>
        </div>
        <div class="footer-col">
          <h5 class="footer-col-title">Formations</h5>
          <div class="footer-liste">
            <a href="#">Intelligence Artificielle</a>
            <a href="#">Web Development</a>
            <a href="#">Data Science</a>
            <a href="#">Cybersécurité</a>
            <a href="#">Mobile Dev</a>
          </div>
        </div>
        <div class="footer-col">
          <h5 class="footer-col-title">NeXa</h5>
          <div class="footer-liste">
            <a href="#">À propos</a>
            <a href="#">Nos enseignants</a>
            <a href="#">Témoignages</a>
            <a href="#">Blog</a>
            <a href="#">Carrières</a>
          </div>
        </div>
        <div class="footer-col">
          <h5 class="footer-col-title">Support</h5>
          <div class="footer-liste">
            <a href="#">FAQ</a>
            <a href="#">Contact</a>
            <a href="#">WhatsApp</a>
            <a href="#">Confidentialité</a>
          </div>
        </div>
      </div>
      <div class="footer-bottom">
        <p class="footer-copy">© 2026 NeXa. Tous droits réservés DZ</p>
      </div>
    </div>
</footer>

</body>
</html>
