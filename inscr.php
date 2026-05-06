<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NeXa — Inscription</title>
    <link rel="stylesheet" href="css/inscr.css">
    <style>
        .error-message {
            background: rgba(239,68,68,0.15);
            border: 1px solid #ef4444;
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 20px;
        }
        .error-message p {
            color: #f87171;
            font-size: 13px;
            margin: 3px 0;
        }
        .success-message {
            background: rgba(34,197,94,0.15);
            border: 1px solid #22c55e;
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 20px;
            color: #4ade80;
        }
    </style>
</head>
<body>

    <nav class="nav">
        <div class="name">
            <a href="index.php"><h2 class="logo"><span style="color:#f97316;">N</span>e<span style="color:#f97316;">X</span>a</h2></a>
        </div>
        <div class="steps">
            <span class="step">Home</span>
            <span class="arrow">›</span>
            <span class="step on">Inscription</span>
        </div>
    </nav>

    <div class="page">
        <div class="side">
            <div class="side-inner">
                <h1 class="side-title">Rejoignez <span style="color:#f97316;">NeXa</span></h1>
                <p class="side-desc">Créez votre compte et accédez à nos formations certifiantes.</p>
                <ul class="perks">
                    <li><span class="perk-ico">✓</span> Accès à toutes les formations</li>
                    <li><span class="perk-ico">✓</span> Certificats internationaux</li>
                    <li><span class="perk-ico">✓</span> Support 24h/24</li>
                    <li><span class="perk-ico">✓</span> Communauté d'apprenants</li>
                </ul>
                <div class="side-stats">
                    <div class="sstat"><span class="sn">2 400+</span><span class="sl">Étudiants</span></div>
                    <div class="sstat"><span class="sn">48</span><span class="sl">Formations</span></div>
                    <div class="sstat"><span class="sn">98%</span><span class="sl">Satisfaction</span></div>
                </div>
            </div>
        </div>

        <div class="form-side">
            <div class="form-box">
                <div class="form-head">
                    <h1>Créer un <span style="color:#f97316;">compte</span></h1>
                    <p>Entrez vos informations pour commencer</p>
                </div>

                <!-- Affichage des erreurs -->
                <?php if(isset($_SESSION['erreurs_inscription']) && !empty($_SESSION['erreurs_inscription'])): ?>
                    <div class="error-message">
                        <?php foreach($_SESSION['erreurs_inscription'] as $erreur): ?>
                            <p>• <?php echo htmlspecialchars($erreur); ?></p>
                        <?php endforeach; ?>
                    </div>
                    <?php unset($_SESSION['erreurs_inscription']); ?>
                <?php endif; ?>

                <!-- Affichage des données conservées -->
                <?php 
                $donnees = $_SESSION['donnees_form'] ?? array();
                unset($_SESSION['donnees_form']);
                ?>

                <!-- Formulaire d'inscription -->
                <form action="php/inscription_traitement.php" method="POST" class="form">
                    <div class="row2">
                        <div class="field">
                            <label>Prénom *</label>
                            <input type="text" name="prenom" value="<?php echo htmlspecialchars($donnees['prenom'] ?? ''); ?>" placeholder="Votre prénom" required>
                        </div>
                        <div class="field">
                            <label>Nom *</label>
                            <input type="text" name="nom" value="<?php echo htmlspecialchars($donnees['nom'] ?? ''); ?>" placeholder="Votre nom" required>
                        </div>
                    </div>

                    <div class="field">
                        <label>Email *</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($donnees['email'] ?? ''); ?>" placeholder="votre@email.com" required>
                    </div>

                    <div class="field">
                        <label>Téléphone / WhatsApp *</label>
                        <input type="tel" name="telephone" value="<?php echo htmlspecialchars($donnees['telephone'] ?? ''); ?>" placeholder="+213 XX XX XX XX" required>
                    </div>

                    <div class="row2">
                        <div class="field">
                            <label>Wilaya</label>
                            <select name="wilaya">
                                <option value="">Choisir...</option>
                                <option value="Alger" <?php echo ($donnees['wilaya'] ?? '') == 'Alger' ? 'selected' : ''; ?>>Alger</option>
                                <option value="Oran" <?php echo ($donnees['wilaya'] ?? '') == 'Oran' ? 'selected' : ''; ?>>Oran</option>
                                <option value="Constantine" <?php echo ($donnees['wilaya'] ?? '') == 'Constantine' ? 'selected' : ''; ?>>Constantine</option>
                                <option value="Blida" <?php echo ($donnees['wilaya'] ?? '') == 'Blida' ? 'selected' : ''; ?>>Blida</option>
                                <option value="Annaba" <?php echo ($donnees['wilaya'] ?? '') == 'Annaba' ? 'selected' : ''; ?>>Annaba</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Niveau</label>
                            <select name="niveau">
                                <option value="">Sélectionner...</option>
                                <option value="Débutant" <?php echo ($donnees['niveau'] ?? '') == 'Débutant' ? 'selected' : ''; ?>>Débutant</option>
                                <option value="Intermédiaire" <?php echo ($donnees['niveau'] ?? '') == 'Intermédiaire' ? 'selected' : ''; ?>>Intermédiaire</option>
                                <option value="Avancé" <?php echo ($donnees['niveau'] ?? '') == 'Avancé' ? 'selected' : ''; ?>>Avancé</option>
                            </select>
                        </div>
                    </div>

                    <div class="field">
                        <label>Mot de passe *</label>
                        <input type="password" name="mot_de_passe" placeholder="Min 6 caractères" required>
                    </div>

                    <div class="field">
                        <label>Confirmer mot de passe *</label>
                        <input type="password" name="confirme_mot_de_passe" required>
                    </div>

                    <div class="check-wrap">
                        <input type="checkbox" name="conditions" id="conditions" required>
                        <label for="conditions" class="check-txt">J'accepte les <a href="#">conditions d'utilisation</a></label>
                    </div>

                    <button type="submit" class="btn-submit">Créer mon compte</button>
                    <p class="form-note">Déjà un compte ? <a href="index.php" style="color:#f97316;">Connectez-vous</a></p>
                </form>
            </div>
        </div>
    </div>
</body>
</html>