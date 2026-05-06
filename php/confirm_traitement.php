<?php
/**
 * Fichier: php/confirm_traitement.php
 * Rôle: Traite la confirmation d'inscription à une formation
 *       Gère la vérification des places et l'enregistrement
 */

// Inclure la configuration
require_once 'config.php';

// =====================================================
// VÉRIFIER SI L'UTILISATEUR EST CONNECTÉ
// =====================================================
if (!estConnecte()) {
    $_SESSION['erreur_confirm'] = "Veuillez vous connecter avant de confirmer votre inscription";
    header("Location: ../index.php");
    exit();
}

// Tableau pour stocker les erreurs
$erreurs = array();

// =====================================================
// VÉRIFIER SI LE FORMULAIRE A ÉTÉ SOUMIS
// =====================================================
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // =====================================================
    // 1. RÉCUPÉRATION DES DONNÉES
    // =====================================================
    
    // ID de la formation (champ caché dans le formulaire)
    $formation_id = intval($_POST['formation_id'] ?? 0);
    
    // Données personnelles
    $prenom = trim($_POST['prenom'] ?? '');
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['tel'] ?? '');
    $wilaya = $_POST['wilaya'] ?? '';
    $niveau = $_POST['niveau'] ?? '';
    $message = trim($_POST['message'] ?? '');
    
    // =====================================================
    // 2. VALIDATION DES DONNÉES
    // =====================================================
    
    if (empty($prenom)) {
        $erreurs['prenom'] = "Le prénom est obligatoire";
    }
    
    if (empty($nom)) {
        $erreurs['nom'] = "Le nom est obligatoire";
    }
    
    if (empty($email)) {
        $erreurs['email'] = "L'email est obligatoire";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = "Format d'email invalide";
    }
    
    if (empty($telephone)) {
        $erreurs['tel'] = "Le téléphone est obligatoire";
    }
    
    // =====================================================
    // 3. VÉRIFICATION DES PLACES DISPONIBLES (GESTION DE STOCK)
    // =====================================================
    
    // Vérifier s'il reste des places pour cette formation
    if (!verifierPlacesDisponibles($conn, $formation_id)) {
        $erreurs['general'] = "Désolé, il n'y a plus de places disponibles pour cette formation";
    }
    
    // Récupérer les infos de la formation
    $formation = getFormationById($conn, $formation_id);
    if (!$formation) {
        $erreurs['general'] = "Formation introuvable";
    }
    
    // Vérifier si l'utilisateur n'est pas déjà inscrit
    if (estDejaInscrit($conn, $_SESSION['utilisateur_id'], $formation_id)) {
        $erreurs['general'] = "Vous êtes déjà inscrit à cette formation";
    }
    
    // =====================================================
    // 4. ENREGISTREMENT DE L'INSCRIPTION
    // =====================================================
    
    if (empty($erreurs)) {
        
        // Enregistrer l'inscription (fonction qui décrémente automatiquement les places)
        if (enregistrerInscription($conn, $_SESSION['utilisateur_id'], $formation_id, $message)) {
            
            // Stocker les informations de confirmation en session
            $_SESSION['confirmation'] = array(
                'success' => true,
                'formation_nom' => $formation['nom'],
                'formation_categorie' => $formation['categorie'],
                'prix' => $formation['prix'],
                'date_inscription' => date('d/m/Y H:i'),
                'places_restantes' => getPlacesRestantes($conn, $formation_id)
            );
            
            // Redirection vers la page de confirmation avec succès
            header("Location: ../confirm.php?id=" . $formation_id . "&success=1");
            exit();
            
        } else {
            $erreurs['general'] = "Erreur lors de l'inscription. Veuillez réessayer.";
        }
    }
    
    // =====================================================
    // 5. EN CAS D'ERREUR, RETOUR AU FORMULAIRE
    // =====================================================
    
    if (!empty($erreurs)) {
        $_SESSION['erreurs_confirm'] = $erreurs;
        $_SESSION['donnees_confirm'] = $_POST;
        header("Location: ../confirm.php?id=" . $formation_id);
        exit();
    }
}
?>