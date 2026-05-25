<?php

// Démarrer la session et charger la configuration une seule fois et  pour la connexion à la base de données
require_once 'php/config.php';

// Récupérer toutes les formations avec leurs informations de stock
$formations = getAllFormationsAvecStock($conn); 
// Fonction définie dans config.php pour récupérer les formations avec le nombre de places restantes et le statut (disponible, dernières places, complet)
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NeXa — Choisir votre formation</title>
    <link rel="stylesheet" href="css/style_commun.css">
    <link rel="stylesheet" href="css/choix.css">
</head>
<body>
<header>
<!-- navbar -->
 <nav class="nav">
    <div class="name">
        <a href="index.php"><h2 class="logo"><span class="color">N</span>e<span class="color">X</span>a</h2></a>
    </div>
    
 <!-- Si l'utilisateur est connecté, afficher son prénom et un lien de déconnexion -->
    <div class="user-info" style="display: flex; align-items: center; gap: 15px;">
        <?php if(isset($_SESSION['utilisateur_id'])): ?>
            <span> Bonjour <?php echo htmlspecialchars($_SESSION['utilisateur_prenom']); ?></span>
            <a href="php/logout.php" style="color: #f97316;">Déconnexion</a>
        <?php endif; ?>
    </div>
    
    <ul class="menu">
        <li><a href="index.php" class="link">Accueil</a></li>
        <li><a href="choix.php" class="link active">Formations</a></li>
    </ul>
    
    <div class="nav-step">
        <span class="step active">1-Choisir</span>
        <span class="step">2-Confirmer</span>
    </div>
</nav>
<!-- HEADER DE LA PAGE -->
<div class="header">
    <div class="header-inner">
        <span class="tric">Étape 1 / 2</span>
        <h1 class="title">Choisissez votre <span class="color">Formation</span></h1> 
        <p class="text">Sélectionnez la formation qui correspond à vos objectifs. Cliquez sur une carte pour la choisir.</p>
    </div>
</div>
</header>
<main>
<!-- LES FORMATIONS -->
<section class="formations-section">
    <div class="formations-grid">
        
        <?php foreach($formations as $formation): ?>
            
            <!-- Parcourir toutes les formations et créer une carte pour chacune -->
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
                
                
                <!-- Métadonnées -->
                <div class="formation-meta">
                    <span class="meta-tag"> <?php echo $formation['duree']; ?></span>
                    <span class="meta-tag"><?php echo $formation['modalite']; ?></span>
                </div>
                
                <!-- INDICATEUR DE STOCK (Gestion des places) -->
                 <!-- Au lieu de vérifier places_restantes partout dans le code,
                  on calcule une seule fois le statut et on le stocke dans statut_texte
                 comme ça on l'utilise partout sans répéter le même if-->
                <div class="stock-badge <?php echo $stock_badge_class; ?>">
                    <?php 
                        if ($formation['statut_texte'] == "COMPLET") {
                            echo " COMPLET";
                        } elseif ($formation['statut_texte'] == "DERNIÈRES PLACES") {
                            echo $formation['statut_texte'] . " (" . $formation['places_restantes'] . " restantes)";
                        } else {
                            echo $formation['statut_texte'] . " (" . $formation['places_restantes'] . " places)";
                        }
                    ?>
                </div>
                
                
                <!-- Prix et bouton -->
                <div class="formation-footer">
                    <div class="formation-price"><?php echo number_format($formation['prix']); ?> <span>DZD</span></div>
                    
                   <?php 
                      if($formation['statut_texte'] == "COMPLET") {
                       echo '<button class="link active btn-disabled" disabled style="cursor: not-allowed;">Complet</button>';
                       // Le bouton est désactivé et indique "Complet" au lieu de "Choisir"
                          } else {
                     echo '<a href="' . $btn_link . '" class="link active">Choisir</a>';
                      }
                   ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        
    </div>
</section>
</main>
</body>
</html>

