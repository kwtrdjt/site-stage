<?php
/**
 * Fichier: choix.php
 * Rôle: Page de sélection des formations
 *       Affiche toutes les formations avec leur disponibilité (gestion de stock)
 */

// Charger la configuration
require_once 'php/config.php';

// Récupérer toutes les formations avec leurs informations de stock
$formations = getAllFormationsAvecStock($conn);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NeXa — Choisir votre formation</title>
    <link rel="stylesheet" href="css/style_commun.css">
    <link rel="stylesheet" href="css/choix.css">
    <style>
        /* Styles supplémentaires pour la gestion de stock */
        .stock-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            margin-top: 10px;
        }
        .stock-badge.disponible {
            background: rgba(34, 197, 94, 0.15);
            color: #22c55e;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }
        .stock-badge.dernieres {
            background: rgba(249, 115, 22, 0.15);
            color: #f97316;
            border: 1px solid rgba(249, 115, 22, 0.4);
            animation: pulse 1s infinite;
        }
        .stock-badge.complet {
            background: rgba(239, 68, 68, 0.15);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.6; }
            100% { opacity: 1; }
        }
        .btn-disabled {
            background: #4b5563;
            cursor: not-allowed;
            opacity: 0.6;
        }
        .btn-disabled:hover {
            background: #4b5563;
            transform: none;
        }
        .places-restantes {
            font-size: 12px;
            margin-top: 8px;
            color: rgba(255, 255, 255, 0.5);
        }
    </style>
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
    <div class="user-info" style="display: flex; align-items: center; gap: 15px;">
        <?php if(isset($_SESSION['utilisateur_id'])): ?>
            <span>👋 Bonjour <?php echo htmlspecialchars($_SESSION['utilisateur_prenom']); ?></span>
            <a href="php/logout.php" style="color: #f97316;">Déconnexion</a>
        <?php endif; ?>
    </div>
    
    <ul class="menu">
        <li><a href="index.php" class="link">Accueil</a></li>
        <li><a href="choix.php" class="link active">Formations</a></li>
    </ul>
    
    <div class="nav-step">
        <span class="step active">1-Choisir</span>
        <span class="step-arrow">→</span>
        <span class="step">2-Confirmer</span>
    </div>
</nav>

<!-- ===================================================== -->
<!-- HEADER DE LA PAGE -->
<!-- ===================================================== -->
<div class="header">
    <div class="header-inner">
        <span class="tric">Étape 1 / 2</span>
        <h1 class="title">Choisissez votre <span class="color">Formation</span></h1>
        <p class="text">Sélectionnez la formation qui correspond à vos objectifs. Cliquez sur une carte pour la choisir.</p>
    </div>
</div>

<!-- ===================================================== -->
<!-- GRILLE DES FORMATIONS -->
<!-- ===================================================== -->
<section class="formations-section">
    <div class="formations-grid">
        
        <?php foreach($formations as $formation): ?>
        <?php
            // Déterminer la classe CSS en fonction du statut
            $btn_class = $formation['statut_texte'] == "COMPLET" ? "btn-disabled" : "";
            $btn_link = $formation['statut_texte'] == "COMPLET" ? "#" : "confirm.php?id=" . $formation['id'];
            
            // Déterminer la classe du badge de stock
            $stock_badge_class = "";
            if ($formation['statut_texte'] == "COMPLET") {
                $stock_badge_class = "complet";
            } elseif ($formation['statut_texte'] == "DERNIÈRES PLACES") {
                $stock_badge_class = "dernieres";
            } else {
                $stock_badge_class = "disponible";
            }
        ?>
        
        <!-- Carte de formation -->
        <div class="formation-card">
            <!-- Image de la formation -->
            <div class="formation-img">
                <img src="<?php echo $formation['image_url']; ?>" alt="<?php echo htmlspecialchars($formation['nom']); ?>">
            </div>
            
            <!-- Corps de la carte -->
            <div class="formation-body">
                <div class="formation-category"><?php echo htmlspecialchars($formation['categorie']); ?></div>
                <h3 class="formation-title"><?php echo htmlspecialchars($formation['nom']); ?></h3>
                <p class="formation-desc"><?php echo htmlspecialchars($formation['description']); ?></p>
                <div class="cert-tric"><?php echo htmlspecialchars($formation['certificat']); ?></div>
                
                <!-- Métadonnées -->
                <div class="formation-meta">
                    <span class="meta-tag">📅 <?php echo $formation['duree']; ?></span>
                    <span class="meta-tag">📍 <?php echo $formation['modalite']; ?></span>
                </div>
                
                <!-- INDICATEUR DE STOCK (Gestion des places) -->
                <div class="stock-badge <?php echo $stock_badge_class; ?>">
                    <?php 
                        if ($formation['statut_texte'] == "COMPLET") {
                            echo "❌ COMPLET";
                        } elseif ($formation['statut_texte'] == "DERNIÈRES PLACES") {
                            echo "⚠️ " . $formation['statut_texte'] . " (" . $formation['places_restantes'] . " restantes)";
                        } else {
                            echo "✅ " . $formation['statut_texte'] . " (" . $formation['places_restantes'] . " places)";
                        }
                    ?>
                </div>
                
                <!-- Barre de progression des places -->
                <div class="places-progress" style="margin-top: 10px;">
                    <div class="progress-bar" style="height: 4px; background: rgba(255,255,255,0.1); border-radius: 2px;">
                        <div class="progress-fill" style="width: <?php echo $formation['pourcentage_dispo']; ?>%; height: 100%; background: <?php echo ($formation['statut_texte'] == 'COMPLET') ? '#ef4444' : (($formation['statut_texte'] == 'DERNIÈRES PLACES') ? '#f97316' : '#22c55e'); ?>; border-radius: 2px;"></div>
                    </div>
                </div>
                
                <!-- Prix et bouton -->
                <div class="formation-footer">
                    <div class="formation-price"><?php echo number_format($formation['prix'], 0, ',', ' '); ?> <span>DZD</span></div>
                    
                    <?php if($formation['statut_texte'] == "COMPLET"): ?>
                        <button class="link active btn-disabled" disabled style="cursor: not-allowed;">Complet</button>
                    <?php else: ?>
                        <a href="<?php echo $btn_link; ?>" class="link active">Choisir</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        
    </div>
</section>

<!-- ===================================================== -->
<!-- BARRE COLLANTE (AFFICHAGE DE LA FORMATION SÉLECTIONNÉE) -->
<!-- ===================================================== -->
<div class="sticky-bar" id="stickyBar" style="display: none;">
    <div class="sticky-bar-inner">
        <div class="sticky-info">
            <span class="sticky-label">Formation choisie :</span>
            <span class="sticky-name" id="stickyName">—</span>
            <span class="sticky-price" id="stickyPrice"></span>
        </div>
    </div>
</div>

<script>
// Script pour la barre collante (optionnel)
// Stocke la formation sélectionnée dans localStorage
document.querySelectorAll('.formation-card a').forEach(link => {
    link.addEventListener('click', function(e) {
        const card = this.closest('.formation-card');
        const title = card.querySelector('.formation-title').innerText;
        const price = card.querySelector('.formation-price').innerText;
        
        localStorage.setItem('selected_formation', JSON.stringify({
            name: title,
            price: price
        }));
    });
});

// Afficher la barre si une formation a été sélectionnée
const selected = localStorage.getItem('selected_formation');
if (selected) {
    const data = JSON.parse(selected);
    document.getElementById('stickyName').innerText = data.name;
    document.getElementById('stickyPrice').innerText = data.price;
    document.getElementById('stickyBar').style.display = 'block';
}
</script>

</body>
</html>