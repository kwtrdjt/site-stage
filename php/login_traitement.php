<?php
/**
 * Fichier: php/login_traitement.php
 * Rôle: Traite le formulaire de connexion (page d'accueil)
 *       Vérifie les identifiants et crée une session
 */

// Inclure la configuration
require_once 'config.php';

// Variable pour stocker l'erreur
$erreur_login = "";

// =====================================================
// VÉRIFIER SI LE FORMULAIRE A ÉTÉ SOUMIS
// =====================================================
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // =====================================================
    // 1. RÉCUPÉRATION DES DONNÉES
    // =====================================================
    
    $email = trim($_POST['email'] ?? '');
    $mot_de_passe = $_POST['password'] ?? '';
    
    // =====================================================
    // 2. VALIDATION SIMPLE
    // =====================================================
    
    if (empty($email)) {
        $erreur_login = "L'email est obligatoire";
    } elseif (empty($mot_de_passe)) {
        $erreur_login = "Le mot de passe est obligatoire";
    } else {
        
        // =====================================================
        // 3. VÉRIFICATION DANS LA BASE DE DONNÉES
        // =====================================================
        
        // Échapper l'email pour éviter les injections SQL
        $email_echappe = mysqli_real_escape_string($conn, $email);
        
        // Requête SELECT pour trouver l'utilisateur
        $sql = "SELECT id, prenom, nom, email, mot_de_passe FROM utilisateurs WHERE email = '$email_echappe'";
        $resultat = mysqli_query($conn, $sql);
        
        // Vérifier si un utilisateur a été trouvé
        if (mysqli_num_rows($resultat) == 1) {
            $utilisateur = mysqli_fetch_assoc($resultat);
            
            // Vérifier le mot de passe avec password_verify()
            if (password_verify($mot_de_passe, $utilisateur['mot_de_passe'])) {
                
                // =====================================================
                // 4. CONNEXION RÉUSSIE - CRÉATION DE LA SESSION
                // =====================================================
                
                $_SESSION['utilisateur_id'] = $utilisateur['id'];
                $_SESSION['utilisateur_nom'] = $utilisateur['prenom'] . " " . $utilisateur['nom'];
                $_SESSION['utilisateur_email'] = $utilisateur['email'];
                $_SESSION['utilisateur_prenom'] = $utilisateur['prenom'];
                $_SESSION['utilisateur_nom_famille'] = $utilisateur['nom'];
                
                // Redirection vers la page d'accueil
                header("Location: ../index.php?login=success");
                exit();
                
            } else {
                $erreur_login = "Mot de passe incorrect";
            }
        } else {
            $erreur_login = "Aucun compte trouvé avec cet email";
        }
    }
    
    // =====================================================
    // 5. EN CAS D'ERREUR, RETOUR À L'ACCUEIL
    // =====================================================
    
    if (!empty($erreur_login)) {
        $_SESSION['erreur_login'] = $erreur_login;
        header("Location: ../index.php");
        exit();
    }
}
?>