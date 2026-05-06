<?php
/**
 * Fichier: php/config.php
 * Rôle: Configuration de la connexion à la base de données
 *       et fonctions utilitaires pour tout le site
 */

// =====================================================
// 1. CONFIGURATION DE LA CONNEXION À LA BASE DE DONNÉES
// =====================================================

$serveur = "localhost";     // Serveur MySQL (local)
$utilisateur = "root";      // Nom d'utilisateur MySQL (par défaut: root sur XAMPP/WAMP)
$mot_de_passe = "";         // Mot de passe (vide par défaut sur XAMPP/WAMP)
$base_donnees = "nexa_db";  // Nom de la base de données créée

// Connexion à MySQL avec mysqli (style procédural comme dans le cours)
$conn = mysqli_connect($serveur, $utilisateur, $mot_de_passe, $base_donnees);

// Vérification de la connexion
if (!$conn) {
    // En cas d'erreur, on arrête le script avec die()
    die("Erreur de connexion à la base de données: " . mysqli_connect_error());
}

// Définir l'encodage UTF-8 pour éviter les problèmes d'affichage
mysqli_set_charset($conn, "utf8");

// =====================================================
// 2. GESTION DES SESSIONS
// =====================================================

// Démarrer la session si elle n'est pas déjà active
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// =====================================================
// 3. FONCTIONS UTILITAIRES POUR LA GESTION DES STOCKS
// =====================================================

/**
 * Vérifie si un utilisateur est connecté
 * @return bool True si connecté, False sinon
 */
function estConnecte() {
    return isset($_SESSION['utilisateur_id']);
}

/**
 * Récupère les informations d'un utilisateur par son ID
 * @param object $conn Connexion MySQL
 * @param int $id ID de l'utilisateur
 * @return array|false Tableau des infos ou false si non trouvé
 */
function getUtilisateur($conn, $id) {
    $sql = "SELECT * FROM utilisateurs WHERE id = $id";
    $resultat = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($resultat);
}

/**
 * Vérifie s'il reste des places disponibles pour une formation
 * @param object $conn Connexion MySQL
 * @param int $formation_id ID de la formation
 * @return bool True si places disponibles, False sinon
 */
function verifierPlacesDisponibles($conn, $formation_id) {
    $sql = "SELECT places_restantes FROM formations WHERE id = $formation_id";
    $resultat = mysqli_query($conn, $sql);
    
    if ($resultat && mysqli_num_rows($resultat) > 0) {
        $formation = mysqli_fetch_assoc($resultat);
        return $formation['places_restantes'] > 0;
    }
    return false;
}

/**
 * Récupère le nombre de places restantes pour une formation
 * @param object $conn Connexion MySQL
 * @param int $formation_id ID de la formation
 * @return int Nombre de places restantes
 */
function getPlacesRestantes($conn, $formation_id) {
    $sql = "SELECT places_restantes, places_max FROM formations WHERE id = $formation_id";
    $resultat = mysqli_query($conn, $sql);
    
    if ($resultat && mysqli_num_rows($resultat) > 0) {
        $formation = mysqli_fetch_assoc($resultat);
        return $formation['places_restantes'];
    }
    return 0;
}

/**
 * Récupère le statut de disponibilité d'une formation
 * @param object $conn Connexion MySQL
 * @param int $formation_id ID de la formation
 * @return string Statut (disponible, dernieres_places, complet)
 */
function getStatutFormation($conn, $formation_id) {
    $places = getPlacesRestantes($conn, $formation_id);
    
    if ($places == 0) {
        return "complet";
    } elseif ($places <= 3) {
        return "dernieres_places";
    } else {
        return "disponible";
    }
}

/**
 * Décrémente le nombre de places après une inscription
 * @param object $conn Connexion MySQL
 * @param int $formation_id ID de la formation
 * @return bool True si réussi, False sinon
 */
 function decrementerPlaces($conn, $formation_id) {
    // Vérifier d'abord qu'il reste des places
    if (verifierPlacesDisponibles($conn, $formation_id)) {
        $sql = "UPDATE formations SET places_restantes = places_restantes - 1 WHERE id = $formation_id";
        return mysqli_query($conn, $sql);
    }
    return false;
}

/**
 * Incrémente le nombre de places (si annulation)
 * @param object $conn Connexion MySQL
 * @param int $formation_id ID de la formation
 * @return bool True si réussi, False sinon
 */
function incrementerPlaces($conn, $formation_id) {
    $sql = "UPDATE formations SET places_restantes = places_restantes + 1 
            WHERE id = $formation_id AND places_restantes < places_max";
    return mysqli_query($conn, $sql);
}

/**
 * Récupère toutes les formations avec leurs informations de stock
 * @param object $conn Connexion MySQL
 * @return array Tableau des formations avec statut
 */
function getAllFormationsAvecStock($conn) {
    $sql = "SELECT *, 
            (places_max - places_restantes) as places_prises,
            ROUND((places_restantes / places_max) * 100, 0) as pourcentage_dispo
            FROM formations 
            ORDER BY places_restantes ASC";
    
    $resultat = mysqli_query($conn, $sql);
    $formations = array();
    
    while ($row = mysqli_fetch_assoc($resultat)) {
        // Déterminer le statut de disponibilité
        if ($row['places_restantes'] == 0) {
            $row['statut_texte'] = "COMPLET";
            $row['statut_classe'] = "statut-complet";
        } elseif ($row['places_restantes'] <= 3) {
            $row['statut_texte'] = "DERNIÈRES PLACES";
            $row['statut_classe'] = "statut-dernieres";
        } else {
            $row['statut_texte'] = "PLACES DISPONIBLES";
            $row['statut_classe'] = "statut-disponible";
        }
        $formations[] = $row;
    }
    
    return $formations;
}

/**
 * Récupère une formation spécifique par son ID
 * @param object $conn Connexion MySQL
 * @param int $id ID de la formation
 * @return array|false Tableau des infos ou false
 */
function getFormationById($conn, $id) {
    $sql = "SELECT * FROM formations WHERE id = $id";
    $resultat = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($resultat);
}

/**
 * Vérifie si un utilisateur est déjà inscrit à une formation
 * @param object $conn Connexion MySQL
 * @param int $utilisateur_id ID de l'utilisateur
 * @param int $formation_id ID de la formation
 * @return bool True si déjà inscrit, False sinon
 */
function estDejaInscrit($conn, $utilisateur_id, $formation_id) {
    $sql = "SELECT id FROM inscriptions 
            WHERE utilisateur_id = $utilisateur_id AND formation_id = $formation_id";
    $resultat = mysqli_query($conn, $sql);
    return mysqli_num_rows($resultat) > 0;
}

/**
 * Enregistre une inscription
 * @param object $conn Connexion MySQL
 * @param int $utilisateur_id ID de l'utilisateur
 * @param int $formation_id ID de la formation
 * @param string $message Message optionnel
 * @return bool True si réussi, False sinon
 */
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