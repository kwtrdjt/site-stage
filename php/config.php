<?php
/**
 * ce fichier contient la configuration de la connexion à la base de données
 *       et les fonctions utilitaires pour tout le site
 */


// CONFIGURATION DE LA CONNEXION À LA BASE DE DONNÉES

 //  PARAMÈTRES DE CONNEXION
$serveur = "localhost";     // Serveur MySQL (local)
$utilisateur = "root";      // Nom d'utilisateur MySQL
$mot_de_passe = "";         // Mot de passe 
$base_donnees = "nexa_db";  // Nom de la base de données créée

// Connexion à MySQL et sélection de la base de données
$conn = mysqli_connect($serveur, $utilisateur, $mot_de_passe, $base_donnees);

// Vérification de la connexion
if (!$conn) {
    
    die("Erreur de connexion à la base de données: " . mysqli_connect_error());
}

// Définir l'encodage UTF-8 pour éviter les problèmes d'affichage
 mysqli_set_charset($conn, "utf8"); 


//  GESTION DES SESSIONS

// Démarrer la session si elle n'est pas déjà active

    session_start();



// 3. FONCTIONS UTILITAIRES POUR LA GESTION DES STOCKS


/**
 * Vérifie si un utilisateur est connecté */
 
function estConnecte() {  // Vérifie si l'ID de l'utilisateur est stocké dans la session
    return isset($_SESSION['utilisateur_id']);
}

function getUtilisateur($conn, $id) {
    $sql = "SELECT * FROM utilisateurs WHERE id = $id";
    $resultat = mysqli_query($conn, $sql); 
    return mysqli_fetch_assoc($resultat); //Récupère les infos de l'utilisateur trouvé , Comme ouvrir le dossier de l'utilisateur
}

/**
 * Vérifie s'il reste des places disponibles pour une formation */

function verifierPlacesDisponibles($conn, $formation_id) { 
    $sql = "SELECT places_restantes FROM formations WHERE id = $formation_id";
    $resultat = mysqli_query($conn, $sql);
    
    // Vérifier que la query a réussi ET qu'une formation a été trouvée 
    if ($resultat && mysqli_num_rows($resultat) > 0) { 
        $formation = mysqli_fetch_assoc($resultat);
        return $formation['places_restantes'] > 0;
    }
    return false;
}

function getPlacesRestantes($conn, $formation_id) {
    $sql = "SELECT places_restantes, places_max FROM formations WHERE id = $formation_id";
    $resultat = mysqli_query($conn, $sql); 
    
    if ($resultat && mysqli_num_rows($resultat) > 0) {
        $formation = mysqli_fetch_assoc($resultat);
        return $formation['places_restantes'];
    }
    return 0;
}

function getStatutFormation($conn, $formation_id) {
    $places = getPlacesRestantes($conn, $formation_id);
    // Logique pour déterminer le statut en fonction du nombre de places restantes
    if ($places == 0) {
        return "complet";
    } elseif ($places < 3) {
        return "dernieres_places";
    } else {
        return "disponible";
    }
}


 function decrementerPlaces($conn, $formation_id) {
    // Vérifier d'abord qu'il reste des places
    if (verifierPlacesDisponibles($conn, $formation_id)) {
        $sql = "UPDATE formations SET places_restantes = places_restantes - 1 WHERE id = $formation_id";
        return mysqli_query($conn, $sql);
    }
    return false;
}

function getAllFormationsAvecStock($conn) { 
  // Récupérer toutes les formations avec le nombre de places restantes et le statut (disponible, dernières places, complet) */
    $sql = "SELECT *, 
            (places_max - places_restantes) as places_prises
            FROM formations 
            ORDER BY places_restantes ASC";
    
    $resultat = mysqli_query($conn, $sql);
    $formations = array();

     //A chaque tour elle prend une formation, quand il n'y en a plus ,elle s'arrête
    
    while ($row = mysqli_fetch_assoc($resultat)) {
        if ($row['places_restantes'] == 0) {
            $row['statut_texte'] = "COMPLET";
            $row['statut_classe'] = "statut-complet";
        } elseif ($row['places_restantes'] < 3) {
            $row['statut_texte'] = "DERNIÈRES PLACES";
            $row['statut_classe'] = "statut-dernieres";
        } else {
            $row['statut_texte'] = "PLACES DISPONIBLES";
            $row['statut_classe'] = "statut-disponible";
        }
        $formations[] = $row;
    }
    
    return $formations; // Retourne un tableau de formations avec les infos de stock et le statut calculé
}
  // Récupérer une formation par son ID (utile pour le fichier config.php) */
function getFormationById($conn, $id) { 
    $sql = "SELECT * FROM formations WHERE id = $id";
    $resultat = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($resultat);
}

function estDejaInscrit($conn, $utilisateur_id, $formation_id) {
    $sql = "SELECT id FROM inscriptions 
            WHERE utilisateur_id = $utilisateur_id AND formation_id = $formation_id";
    $resultat = mysqli_query($conn, $sql);
    return mysqli_num_rows($resultat) > 0;
}

function enregistrerInscription($conn, $utilisateur_id, $formation_id, $message = '') {
    // Vérifier les places
    if (!verifierPlacesDisponibles($conn, $formation_id)) {
        return false;
    }
    
    // Vérifier si déjà inscrit
    if (estDejaInscrit($conn, $utilisateur_id, $formation_id)) {
        return false;
    }
    
    // Échapper le message
    $message_echappe = mysqli_real_escape_string($conn, $message);
    
    // Insérer l'inscription
    $sql = "INSERT INTO inscriptions (utilisateur_id, formation_id, message, statut) 
            VALUES ($utilisateur_id, $formation_id, '$message_echappe', 'confirmée')";
    
    if (mysqli_query($conn, $sql)) {
        // Décrémenter les places
        return decrementerPlaces($conn, $formation_id);
    }
    
    return false;
}
?>