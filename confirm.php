<?php 
/* Page de confirmation d'inscription */
// Démarrer la session et charger la configuration une seule fois et  pour la connexion à la base de données
require_once 'php/config.php';

// Vérifier l'ID de la formation si il present (?) on convertit id en nombre entiéer avec intval() pour éviter les injections SQL, si non :On met 0 par défaut
$formation_id = isset($_GET['id']) ? intval($_GET['id']) : 0; 
 // Si l'ID de la formation n'est pas valide, rediriger vers la page de choix
if ($formation_id == 0) {
    header("Location: choix.php");
    exit();
}

// Récupérer la formation et stocke son ID car il est unique dans la base de donnee
// Récupérer la formation
//Cette requête récupère toute la ligne de la formation depuis la BDD et la met dans $formation (un tableau).
$sql = "SELECT * FROM formations WHERE id = $formation_id";
$result = mysqli_query($conn, $sql);
// Récupération des données sous forme de tableau associatif (clé => valeur) stocké dans $formation
$formation = mysqli_fetch_assoc($result);

if (!$formation) {  // Si la formation n'existe pas, rediriger vers la page de choix
    header("Location: choix.php");
    exit();
}

// Récupérer les places disponibles
$places_restantes = $formation['places_restantes'];
$places_max = $formation['places_max'];
$pourcentage_dispo = ($places_restantes / $places_max) * 100;

// Déterminer le statut
if ($places_restantes == 0) {
    $statut = "complet";
    $places_texte = "COMPLET - Plus de places disponibles";
    $places_classe = "places-complet";
} elseif ($places_restantes <= 3) {
    $statut = "dernieres";
    $places_texte = "DERNIÈRES PLACES ! Plus que $places_restantes places";
    $places_classe = "places-dernieres";
} else {
    $statut = "disponible";
    $places_texte = "$places_restantes places disponibles sur $places_max";
    $places_classe = "places-dispo";
}

// Récupérer les données utilisateur si connecté
$user_data = array();
if (isset($_SESSION['utilisateur_id'])) {
    $sql_user = "SELECT * FROM utilisateurs WHERE id = " . $_SESSION['utilisateur_id'];
    $result_user = mysqli_query($conn, $sql_user);
    $user_data = mysqli_fetch_assoc($result_user);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NeXa — Confirmation</title>
    <link rel="stylesheet" href="css/style_commun.css">
    <link rel="stylesheet" href="css/confirm.css">
</head>
<body>

<nav class="nav">
    <div class="name">
        <a href="index.php"><h2 class="logo"><span class="color">N</span>e<span class="color">X</span>a</h2></a>
    </div>
    <!-- Si l'utilisateur est connecté , htmlspecialchars() c'est juste de la sécurité -->
    <div class="user-info">
        <?php if(isset($_SESSION['utilisateur_id'])): ?>
            <!--C'est pour ça qu'on utilise isset plutôt que juste != null, parce que si la variable n'existe pas du tout -->
            <span> Bonjour <?php echo htmlspecialchars($_SESSION['utilisateur_prenom'] ?? $_SESSION['utilisateur_nom']); ?></span>
            <a href="php/logout.php">Déconnexion</a>
        <?php endif; ?>
    </div>
    
    <div class="nav-step">
        <span class="step done">1-Choisir</span>
        <span class="step active">2-Confirmer</span>
    </div>
</nav>

<?php if(isset($_GET['success']) && isset($_SESSION['confirmation'])): ?>
<div class="success-box">
    <h3 style="color: #4ade80;"> Inscription confirmée !</h3>
    <!--Affiche le nom de la formation stocké dans la session-->
    <p>Vous êtes inscrit à la formation <strong><?php echo $_SESSION['confirmation']['formation_nom']; ?></strong></p>
    <p>Prix: <?php echo number_format($_SESSION['confirmation']['prix'], 0, ',', ' '); ?> DZD</p>
    <a href="index.php" class="btn-home" style="display: inline-block; margin-top: 20px;">Retour à l'accueil</a>
</div>
<?php /*Supprime les données de confirmation de la session une fois affichées*/
    unset($_SESSION['confirmation']);
else: 
?>

<main class="main">
    <div class="confirm-wrapper"><!-- grille 2 colonnes : gauche=résumé, droite=formulaire -->
        <!-- Colonne gauche - Récapitulatif -->
        <div class="summary-card">
            <div class="summary-header">
                <span class="tric">Récapitulatif</span>
                <h2 class="summary-title">Votre sélection</h2>
            </div>

            <div class="summary-formation">
                <div class="summary-img">
                    <img src="<?php echo $formation['image_url']; ?>" alt="<?php echo htmlspecialchars($formation['nom']); ?>">
                  <!-- src = lien image récupéré depuis la BDD -->
                </div>
                <div class="summary-info"> <!-- infos texte sous l'image -->
                    <div class="summary-cat"><?php echo htmlspecialchars($formation['categorie']); ?></div>
                    <div class="summary-name"><?php echo htmlspecialchars($formation['nom']); ?></div>
                    <div class="summary-meta-row">
                        <span class="summary-mode"> <?php echo $formation['modalite']; ?></span>
                             <!-- modalite = "Présentiel" ou "Distanciel" -->
                        <span class="summary-mode"> <?php echo $formation['duree']; ?></span>
                    </div>
                </div>
            </div>

            <div class="summary-details">
                <div class="detail-row">
                    <span class="detail-label">Certificat</span>
                    <span class="detail-val"><?php echo isset($formation['certificat']) ? $formation['certificat']/* si existe en BDD → affiche la valeur*/ : 'Certificat international';/*si n'existe pas → valeur par défaut Certificat international*/ ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Prix</span>
                    <span class="detail-val" style="color: #f97316; font-size: 18px;"><?php echo number_format($formation['prix'], 0, ',', ' '); ?> DZD</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Places disponibles</span>
                    <span class="detail-val <?php echo $places_classe; ?>"><?php echo $places_texte; ?></span>
                </div>
            </div>
            <!-- lien retour vers choix.php si l'utilisateur veut changer -->
            <a href="choix.php" class="btn-change"> Changer de formation</a>
        </div>

        <!-- Colonne droite - Formulaire -->
        <div class="form-card">
            <div class="form-header">
                <span class="tric">Étape 2 / 2</span>
                <h2 class="form-title">Complétez votre <span class="color">inscription</span></h2>
                <p class="form-sub">Remplissez vos informations. Notre équipe vous contactera dans les 24h.</p>
            </div>
            
               <!-- si la session contient des erreurs ET qu'elle n'est pas vide -->
            <?php if(isset($_SESSION['erreurs_confirm']) && !empty($_SESSION['erreurs_confirm'])): ?>
            <div class="error-box">
                <?php foreach($_SESSION['erreurs_confirm'] as $erreur): ?>
                    <p> <?php echo htmlspecialchars($erreur); ?></p>
                <?php endforeach; ?>
            </div>
            <!-- unset = supprime les erreurs de la session après affichage -->
            <?php unset($_SESSION['erreurs_confirm']); endif; ?>
            
            <?php if($places_restantes == 0): ?>
            <div class="error-box">
                <p>Désolé, cette formation est complète.</p>
                <a href="choix.php" class="btn-home" style="margin-top: 15px; display: inline-block;">Voir les formations</a>
            </div>
            <?php else: ?>
            
            <form action="php/confirm_traitement.php" method="POST">
                <input type="hidden" name="formation_id" value="<?php echo $formation_id; ?>">
                
                <div class="form-row two-col">
                    <div class="form-group">
                        <label class="form-label">Prénom *</label>
                        <input type="text" class="form-input" name="prenom" 
                               value="<?php echo htmlspecialchars($_SESSION['donnees_confirm']['prenom'] ?? ($user_data['prenom'] ?? '')); ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nom *</label>
                        <input type="text" class="form-input" name="nom" 
                               value="<?php echo htmlspecialchars($_SESSION['donnees_confirm']['nom'] ?? ($user_data['nom'] ?? '')); ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Email *</label>
                    <input type="email" class="form-input" name="email" 
                           value="<?php echo htmlspecialchars($_SESSION['donnees_confirm']['email'] ?? ($user_data['email'] ?? '')); ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Téléphone / WhatsApp *</label>
                    <input type="tel" class="form-input" name="tel" 
                           value="<?php echo htmlspecialchars($_SESSION['donnees_confirm']['tel'] ?? ($user_data['telephone'] ?? '')); ?>" 
                           placeholder="+213 XX XX XX XX" required>
                </div>

                <div class="form-row two-col">
                    <div class="form-group">
                        <label class="form-label">Wilaya</label>
                        <select class="form-select" name="wilaya">
                            <option value="">Choisir votre wilaya...</option>
                            <option value="Alger">Alger</option>
                            <option value="Oran">Oran</option>
                            <option value="Constantine">Constantine</option>
                            <option value="Blida">Blida</option>
                            <option value="Annaba">Annaba</option>
                            <option value="Tlemcen">Tlemcen</option>
                            <option value="Sétif">Sétif</option>
                          <!-- value = ce qui est envoyé au PHP, texte = ce que voit l'utilisateur -->
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Niveau actuel</label>
                        <select class="form-select" name="niveau">
                            <option value="">Sélectionner...</option>
                            <option value="Débutant">Débutant - aucune expérience</option>
                            <option value="Intermédiaire">Intermédiaire - quelques bases</option>
                            <option value="Avancé">Avancé - déjà en activité</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Message (optionnel)</label>
                    <textarea class="form-textarea" name="message" rows="3" placeholder="Questions, disponibilités..."></textarea>
                </div>

                <div class="form-check">
                    <input type="checkbox" id="checkTerms" class="check-input" required>
                    <label for="checkTerms" class="check-label">J'accepte que NeXa me contacte par email et WhatsApp.</label>
                </div>

                <button type="submit" class="btn-submit"> Envoyer ma demande d'inscription</button>
            </form>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php 
    unset($_SESSION['donnees_confirm']);
    endif; 
?>
</body>
</html>