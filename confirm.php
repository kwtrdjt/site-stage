<?php
/**
 * Fichier: confirm.php
 * Page de confirmation d'inscription
 */

require_once 'php/config.php';

// Vérifier l'ID de la formation
$formation_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($formation_id == 0) {
    header("Location: choix.php");
    exit();
}

// Récupérer la formation
$sql = "SELECT * FROM formations WHERE id = $formation_id";
$result = mysqli_query($conn, $sql);
$formation = mysqli_fetch_assoc($result);

if (!$formation) {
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
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        a { text-decoration: none; color: inherit; }
        .color { color: #f97316; }
        body { background: #0a0a0f; color: #fff; }
        
        .nav {
            position: fixed; top: 0; left: 0; width: 100%; z-index: 1000;
            background: rgba(5,5,15,0.92); backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 40px; height: 60px;
        }
        .logo { font-size: 22px; font-weight: 900; }
        .menu { display: flex; gap: 40px; list-style: none; }
        .link { font-size: 13px; color: rgba(255,255,255,0.7); text-transform: uppercase; }
        .link:hover, .link.active { color: #f97316; }
        .nav-step { display: flex; align-items: center; gap: 8px; font-size: 13px; }
        .step { padding: 4px 14px; border-radius: 20px; background: rgba(255,255,255,0.06); color: rgba(255,255,255,0.35); }
        .step.active { background: rgba(249,115,22,0.18); color: #f97316; }
        .step.done { background: rgba(34,197,94,0.15); color: #4ade80; }
        .step-arrow { color: rgba(255,255,255,0.25); }
        .tric { display: inline-block; background: rgba(249,115,22,0.15); color: #f97316;
                 font-size: 12px; padding: 5px 16px; border-radius: 20px; margin-bottom: 12px; }
        
        .main { min-height: 100vh; padding: 90px 40px 60px; display: flex; justify-content: center; }
        .confirm-wrapper { display: grid; grid-template-columns: 380px 1fr; gap: 30px; max-width: 1100px; width: 100%; }
        
        .summary-card { background: rgba(255,255,255,0.04); border: 1px solid rgba(249,115,22,0.25);
                        border-radius: 18px; padding: 30px 26px; position: sticky; top: 80px; }
        .summary-title { font-size: 22px; font-weight: 800; margin-bottom: 22px; }
        .summary-formation { border-radius: 12px; overflow: hidden; border: 1px solid rgba(255,255,255,0.08); margin-bottom: 22px; }
        .summary-img { height: 160px; overflow: hidden; }
        .summary-img img { width: 100%; height: 100%; object-fit: cover; }
        .summary-info { padding: 16px; }
        .summary-cat { font-size: 11px; color: #f97316; font-weight: 700; text-transform: uppercase; margin-bottom: 6px; }
        .summary-name { font-size: 16px; font-weight: 700; margin-bottom: 12px; }
        .summary-meta-row { display: flex; gap: 10px; flex-wrap: wrap; }
        .summary-mode { background: rgba(14,165,233,0.15); color: #38bdf8; border-radius: 20px; padding: 3px 10px; font-size: 12px; }
        .summary-price { font-size: 20px; font-weight: 800; color: #f97316; }
        .summary-details { border-top: 1px solid rgba(255,255,255,0.08); padding-top: 18px; margin-bottom: 22px; }
        .detail-row { display: flex; justify-content: space-between; margin-bottom: 12px; }
        .detail-label { font-size: 13px; color: rgba(255,255,255,0.45); }
        .detail-val { font-size: 13px; color: #fff; font-weight: 600; }
        .places-dispo { color: #22c55e; }
        .places-dernieres { color: #f97316; }
        .places-complet { color: #ef4444; }
        .btn-change { display: block; text-align: center; padding: 11px; border: 1px solid rgba(255,255,255,0.15);
                      border-radius: 8px; font-size: 13px; color: rgba(255,255,255,0.5); transition: all 0.2s; }
        .btn-change:hover { border-color: #f97316; color: #f97316; }
        
        .form-card { background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);
                     border-radius: 18px; padding: 36px 32px; }
        .form-title { font-size: 28px; font-weight: 800; margin-bottom: 8px; }
        .form-sub { font-size: 14px; color: rgba(255,255,255,0.45); margin-bottom: 28px; }
        .form-row { margin-bottom: 18px; }
        .form-row.two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-group { margin-bottom: 18px; }
        .form-label { display: block; font-size: 12px; color: rgba(255,255,255,0.5);
                      font-weight: 700; text-transform: uppercase; margin-bottom: 8px; }
        .form-input, .form-select, .form-textarea { width: 100%; background: rgba(255,255,255,0.06);
                      border: 1px solid rgba(255,255,255,0.12); border-radius: 9px; padding: 12px 16px;
                      color: #fff; font-size: 14px; outline: none; }
        .form-input:focus, .form-select:focus, .form-textarea:focus { border-color: #f97316; }
        .form-select { cursor: pointer; }
        .form-select option { background: #1a1a2e; }
        .form-textarea { resize: vertical; min-height: 90px; }
        .form-check { display: flex; align-items: flex-start; gap: 10px; margin-bottom: 22px; }
        .check-input { width: 16px; height: 16px; accent-color: #f97316; margin-top: 2px; }
        .check-label { font-size: 13px; color: rgba(255,255,255,0.45); }
        .btn-submit { width: 100%; background: #f97316; border: none; border-radius: 10px; color: #fff;
                      padding: 16px; font-size: 16px; font-weight: 800; cursor: pointer; transition: all 0.2s; }
        .btn-submit:hover { background: #ea6c0a; transform: translateY(-2px); }
        .btn-home { display: inline-block; padding: 13px 30px; background: #f97316; border-radius: 10px; color: #fff; }
        .error-box { background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.3);
                     border-radius: 8px; padding: 12px; margin-bottom: 20px; }
        .error-box p { color: #f87171; font-size: 13px; margin: 5px 0; }
        .success-box { background: rgba(34,197,94,0.1); border: 1px solid rgba(34,197,94,0.3);
                       border-radius: 8px; padding: 30px; margin: 90px auto 0; max-width: 1100px; text-align: center; }
        .user-info { display: flex; align-items: center; gap: 15px; color: white; font-size: 14px; }
        .user-info a { color: #f97316; }
    </style>
</head>
<body>

<nav class="nav">
    <div class="name">
        <a href="index.php"><h2 class="logo"><span class="color">N</span>e<span class="color">X</span>a</h2></a>
    </div>
    
    <div class="user-info">
        <?php if(isset($_SESSION['utilisateur_id'])): ?>
            <span>👋 Bonjour <?php echo htmlspecialchars($_SESSION['utilisateur_prenom'] ?? $_SESSION['utilisateur_nom']); ?></span>
            <a href="php/logout.php">Déconnexion</a>
        <?php endif; ?>
    </div>
    
    <div class="nav-step">
        <span class="step done">1-Choisir</span>
        <span class="step-arrow">→</span>
        <span class="step active">2-Confirmer</span>
    </div>
</nav>

<?php if(isset($_GET['success']) && isset($_SESSION['confirmation'])): ?>
<div class="success-box">
    <h3 style="color: #4ade80;">✅ Inscription confirmée !</h3>
    <p>Vous êtes inscrit à la formation <strong><?php echo $_SESSION['confirmation']['formation_nom']; ?></strong></p>
    <p>Prix: <?php echo number_format($_SESSION['confirmation']['prix'], 0, ',', ' '); ?> DZD</p>
    <a href="index.php" class="btn-home" style="display: inline-block; margin-top: 20px;">Retour à l'accueil</a>
</div>
<?php 
    unset($_SESSION['confirmation']);
else: 
?>

<main class="main">
    <div class="confirm-wrapper">
        <!-- Colonne gauche - Récapitulatif -->
        <div class="summary-card">
            <div class="summary-header">
                <span class="tric">Récapitulatif</span>
                <h2 class="summary-title">Votre sélection</h2>
            </div>

            <div class="summary-formation">
                <div class="summary-img">
                    <img src="<?php echo $formation['image_url']; ?>" alt="<?php echo htmlspecialchars($formation['nom']); ?>">
                </div>
                <div class="summary-info">
                    <div class="summary-cat"><?php echo htmlspecialchars($formation['categorie']); ?></div>
                    <div class="summary-name"><?php echo htmlspecialchars($formation['nom']); ?></div>
                    <div class="summary-meta-row">
                        <span class="summary-mode">📍 <?php echo $formation['modalite']; ?></span>
                        <span class="summary-mode">📅 <?php echo $formation['duree']; ?></span>
                    </div>
                </div>
            </div>

            <div class="summary-details">
                <div class="detail-row">
                    <span class="detail-label">Certificat</span>
                    <span class="detail-val"><?php echo isset($formation['certificat']) ? $formation['certificat'] : 'Certificat international'; ?></span>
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

            <a href="choix.php" class="btn-change">⟳ Changer de formation</a>
        </div>

        <!-- Colonne droite - Formulaire -->
        <div class="form-card">
            <div class="form-header">
                <span class="tric">Étape 2 / 2</span>
                <h2 class="form-title">Complétez votre <span class="color">inscription</span></h2>
                <p class="form-sub">Remplissez vos informations. Notre équipe vous contactera dans les 24h.</p>
            </div>
            
            <?php if(isset($_SESSION['erreurs_confirm']) && !empty($_SESSION['erreurs_confirm'])): ?>
            <div class="error-box">
                <?php foreach($_SESSION['erreurs_confirm'] as $erreur): ?>
                    <p>⚠️ <?php echo htmlspecialchars($erreur); ?></p>
                <?php endforeach; ?>
            </div>
            <?php unset($_SESSION['erreurs_confirm']); endif; ?>
            
            <?php if($places_restantes == 0): ?>
            <div class="error-box">
                <p>❌ Désolé, cette formation est complète.</p>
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
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Niveau actuel</label>
                        <select class="form-select" name="niveau">
                            <option value="">Sélectionner...</option>
                            <option value="Débutant">Débutant — aucune expérience</option>
                            <option value="Intermédiaire">Intermédiaire — quelques bases</option>
                            <option value="Avancé">Avancé — déjà en activité</option>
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

                <button type="submit" class="btn-submit">📝 Envoyer ma demande d'inscription</button>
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