<?php
/**
 * Fichier: php/inscription_traitement.php
 * Rôle: Traite le formulaire d'inscription (création de compte)
 *       Reçoit les données de inscr.php via méthode POST
 */

// Inclure la configuration
require_once 'config.php';
$conn = mysqli_connect("localhost", "root", "", "formation_db");
// Tableau pour stocker les erreurs
$erreurs = array();

// =====================================================
// VÉRIFIER SI LE FORMULAIRE A ÉTÉ SOUMIS
// =====================================================
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // =====================================================
    // 1. RÉCUPÉRATION ET NETTOYAGE DES DONNÉES
    // =====================================================
    
    $prenom = trim($_POST['prenom'] ?? '');
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $wilaya = trim($_POST['wilaya'] ?? '');
    $niveau = trim($_POST['niveau'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';
    $confirme_mdp = $_POST['confirme_mot_de_passe'] ?? '';
    
    // =====================================================
    // 2. VALIDATION DES DONNÉES (COMME DANS LE COURS)
    // =====================================================
    
    // Validation du prénom (lettres et espaces uniquement)
    if (empty($prenom)) {
        $erreurs['prenom'] = "Le prénom est obligatoire";
    } elseif (!preg_match("/^[a-zA-ZÀ-ÿ ]*$/", $prenom)) {
        $erreurs['prenom'] = "Seulement les lettres sont autorisées";
    }
    
    // Validation du nom
    if (empty($nom)) {
        $erreurs['nom'] = "Le nom est obligatoire";
    } elseif (!preg_match("/^[a-zA-ZÀ-ÿ ]*$/", $nom)) {
        $erreurs['nom'] = "Seulement les lettres sont autorisées";
    }
    
    // Validation de l'email (utilisation de filter_var comme dans le cours)
    if (empty($email)) {
        $erreurs['email'] = "L'email est obligatoire";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = "Format d'email invalide";
    } else {
        // Vérifier si l'email existe déjà (UNIQUE dans la base)
        $email_echappe = mysqli_real_escape_string($conn, $email);
        $sql_check = "SELECT id FROM utilisateurs WHERE email = '$email_echappe'";
        $result_check = mysqli_query($conn, $sql_check);
        
        if ($result_check && mysqli_num_rows($result_check) > 0) {
            $erreurs['email'] = "Cet email est déjà utilisé";
        }
    }
    
    // Validation du téléphone
    if (empty($telephone)) {
        $erreurs['telephone'] = "Le numéro de téléphone est obligatoire";
    }
    
    // Validation du mot de passe
    if (empty($mot_de_passe)) {
        $erreurs['mot_de_passe'] = "Le mot de passe est obligatoire";
    } elseif (strlen($mot_de_passe) < 6) {
        $erreurs['mot_de_passe'] = "Le mot de passe doit contenir au moins 6 caractères";
    } elseif ($mot_de_passe !== $confirme_mdp) {
        $erreurs['confirme_mdp'] = "Les mots de passe ne correspondent pas";
    }
    
    // Validation des conditions générales
    if (!isset($_POST['conditions'])) {
        $erreurs['conditions'] = "Vous devez accepter les conditions d'utilisation";
    }
    
    // =====================================================
    // 3. INSERTION DANS LA BASE DE DONNÉES
    // =====================================================
    
    if (empty($erreurs)) {
        
        // Hasher le mot de passe pour la sécurité (fonction PHP native)
        $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
        
        // Échapper les valeurs pour éviter les injections SQL
        $prenom_echappe = mysqli_real_escape_string($conn, $prenom);
        $nom_echappe = mysqli_real_escape_string($conn, $nom);
        $email_echappe = mysqli_real_escape_string($conn, $email);
        $telephone_echappe = mysqli_real_escape_string($conn, $telephone);
        $wilaya_echappe = mysqli_real_escape_string($conn, $wilaya);
        $niveau_echappe = mysqli_real_escape_string($conn, $niveau);
        
        // Requête INSERT (comme dans le cours chapitre 3 - page 79)
        $sql = "INSERT INTO utilisateurs (prenom, nom, email, telephone, wilaya, niveau, mot_de_passe) 
                VALUES ('$prenom_echappe', '$nom_echappe', '$email_echappe', '$telephone_echappe', 
                        '$wilaya_echappe', '$niveau_echappe', '$mot_de_passe_hash')";
        
        // Exécuter la requête
        if (mysqli_query($conn, $sql)) {
            
            // Récupérer l'ID de l'utilisateur inséré
            $utilisateur_id = mysqli_insert_id($conn);
            
            // Créer la session utilisateur
            $_SESSION['utilisateur_id'] = $utilisateur_id;
            $_SESSION['utilisateur_nom'] = $prenom . " " . $nom;
            $_SESSION['utilisateur_email'] = $email;
            $_SESSION['utilisateur_prenom'] = $prenom;
            $_SESSION['utilisateur_nom_famille'] = $nom;
            
            // Redirection vers la page d'accueil (header() comme dans le cours)
            header("Location: ../index.php?inscription=success");
            exit();
            
        } else {
            $erreurs['general'] = "Erreur lors de l'inscription: " . mysqli_error($conn);
        }
    }
    
    // =====================================================
    // 4. EN CAS D'ERREUR, RETOUR AU FORMULAIRE
    // =====================================================
    
    if (!empty($erreurs)) {
        $_SESSION['erreurs_inscription'] = $erreurs;
        $_SESSION['donnees_inscription'] = $_POST;
        header("Location: ../inscr.php");
        exit();
    }
}
?>