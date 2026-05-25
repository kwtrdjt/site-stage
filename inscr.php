<?php
/**
 * Cette page affiche le formulaire d'inscription
 * Les données sont envoyées à php/inscription_traitement.php
 */

// Démarrer la session pour afficher les messages d'erreur
session_start(); // Nécessaire pour utiliser $_SESSION pour les erreurs et les données pré-remplies
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NeXa — Inscription</title>

    <link rel="stylesheet" href="css/style_commun.css">
    <link rel="stylesheet" href="css/inscr.css">
</head>
<body>

<header>
  <!--navbar -->

  <nav class="nav">
    <div class="name">
        <a href="index.php"><h2 class="logo"><span class="color">N</span>e<span class="color">X</span>a</h2></a>
    </div>
    <div class="steps">
        <span class="step">Home</span>
        <span class="arrow"></span>
        <span class="step on">Inscription</span>
    </div>
  </nav>
</header>
<div class="page" style="display:flex; justify-content:center; align-items:flex-start; padding-top:600px;">
    <div class="form-side" style="width:600px; max-width:30%; margin:0 auto; "></div>
      <!-- PARTIE DROITE - FORMULAIRE D'INSCRIPTION -->
    
        <div class="form-box">
            <div class="form-head">
                <h1>Créer un <span class="hl">compte</span></h1>
                <p>Entrez vos informations pour commencer</p>
            </div>
            
            <!-- Affichage des erreurs (si il y en a) -->
            <?php if(isset($_SESSION['erreurs_inscription']) && !empty($_SESSION['erreurs_inscription'])): ?>
                <div class="error-box">
                    <?php foreach($_SESSION['erreurs_inscription'] as $erreur): ?>
                        <p> <?php echo htmlspecialchars($erreur); ?></p>
                    <?php endforeach; ?>
                </div>
                <?php unset($_SESSION['erreurs_inscription']); ?>
            <?php endif; ?>
            
            <!-- Récupérer les données du formulaire précédent (pour ne pas tout retaper) -->
            <?php 
            $donnees = isset($_SESSION['donnees_inscription']) ? $_SESSION['donnees_inscription'] : array();
            unset($_SESSION['donnees_inscription']);
            ?>
            
            <!-- FORMULAIRE D'INSCRIPTION -->
            <!-- L'action pointe vers php/inscription_traitement.php -->
            <form action="php/inscription_traitement.php" method="POST" class="form">
                
                <!-- Ligne 2 colonnes : Prénom et Nom -->
                <div class="row2">
                    <div class="field">
                        <label>Prénom *</label>
                        <input type="text" name="prenom" 
                               value="<?php echo htmlspecialchars($donnees['prenom'] ?? ''); ?>" 
                               placeholder="Votre prénom" required>
                    </div>
                    <div class="field">
                        <label>Nom *</label>
                        <input type="text" name="nom" 
                               value="<?php echo htmlspecialchars($donnees['nom'] ?? ''); ?>" 
                               placeholder="Votre nom" required>
                    </div>
                </div>
                
                <!-- Email -->
                <div class="field">
                    <label>Email *</label>
                    <input type="email" name="email" 
                           value="<?php echo htmlspecialchars($donnees['email'] ?? ''); ?>" 
                           placeholder="votre@email.com" required>
                </div>
                
                <!-- Téléphone -->
                <div class="field">
                    <label>Téléphone / WhatsApp *</label>
                    <input type="tel" name="telephone" 
                           value="<?php echo htmlspecialchars($donnees['telephone'] ?? ''); ?>" 
                           placeholder="+213 XX XX XX XX" required>
                </div>
                
                <!-- Ligne 2 colonnes : Wilaya et Niveau -->
                <div class="row2">
                    <div class="field">
                        <label>Wilaya</label>
                        <select name="wilaya">
                            <option value="">Choisir votre wilaya...</option>
                            <option value="Alger" <?php echo ($donnees['wilaya'] ?? '') == 'Alger' ? 'selected' : ''; ?>>Alger</option>
                            <option value="Oran" <?php echo ($donnees['wilaya'] ?? '') == 'Oran' ? 'selected' : ''; ?>>Oran</option>
                            <option value="Constantine" <?php echo ($donnees['wilaya'] ?? '') == 'Constantine' ? 'selected' : ''; ?>>Constantine</option>
                            <option value="Blida" <?php echo ($donnees['wilaya'] ?? '') == 'Blida' ? 'selected' : ''; ?>>Blida</option>
                            <option value="Annaba" <?php echo ($donnees['wilaya'] ?? '') == 'Annaba' ? 'selected' : ''; ?>>Annaba</option>
                            <option value="Tlemcen" <?php echo ($donnees['wilaya'] ?? '') == 'Tlemcen' ? 'selected' : ''; ?>>Tlemcen</option>
                            <option value="Sétif" <?php echo ($donnees['wilaya'] ?? '') == 'Sétif' ? 'selected' : ''; ?>>Sétif</option>
                            <option value="Béjaïa" <?php echo ($donnees['wilaya'] ?? '') == 'Béjaïa' ? 'selected' : ''; ?>>Béjaïa</option>
                            <option value="Tizi Ouzou" <?php echo ($donnees['wilaya'] ?? '') == 'Tizi Ouzou' ? 'selected' : ''; ?>>Tizi Ouzou</option>
                        </select>
                    </div>
                    <div class="field">
                        <label>Niveau</label>
                        <select name="niveau">
                            <option value="">Sélectionner votre niveau...</option>
                            <option value="Débutant" <?php echo ($donnees['niveau'] ?? '') == 'Débutant' ? 'selected' : ''; ?>>Débutant — aucune expérience</option>
                            <option value="Intermédiaire" <?php echo ($donnees['niveau'] ?? '') == 'Intermédiaire' ? 'selected' : ''; ?>>Intermédiaire — quelques bases</option>
                            <option value="Avancé" <?php echo ($donnees['niveau'] ?? '') == 'Avancé' ? 'selected' : ''; ?>>Avancé — déjà en activité</option>
                        </select>
                    </div>
                </div>
                
                <!-- Mot de passe -->
                <div class="field">
                    <label>Mot de passe *</label>
                    <input type="password" name="mot_de_passe" placeholder="Min 6 caractères" required>
                    <div class="pwd-rules">
                        <span>✓ Au moins 6 caractères</span>
                    </div>
                </div>
                
                <!-- Confirmation mot de passe -->
                <div class="field">
                    <label>Confirmer mot de passe *</label>
                    <input type="password" name="confirme_mot_de_passe" required>
                </div>
                
                <!-- Checkbox conditions -->
                <div class="check-wrap">
                    <input type="checkbox" name="conditions" id="conditions" required>
                    <label for="conditions" class="check-txt">J'accepte les <a href="#">conditions d'utilisation</a></label>
                </div>
                
                <!-- Bouton d'envoi -->
                <button type="submit" class="btn-submit">Créer mon compte</button>
                
                <!-- Lien vers connexion -->
                <p class="form-note">Déjà un compte ? <a href="index.php" class="lnk">Connectez-vous</a></p>
            </form>
        </div>
    </div>
</div>

</body>
</html>