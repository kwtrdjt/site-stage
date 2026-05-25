<?php
/**
    * ce fichier sert  Traiter le formulaire de connexion (page d'accueil) 
 *       Vérifie les identifiants et crée une session pour (Ouvrir une session utilisateur
 *        pour garder l'utilisateur connecté après la connexion)
 */

// Inclure la configuration
require_once 'config.php'; 
// Démarrer la session et charger la configuration une seule fois

$conn = mysqli_connect("localhost", "root", "", "nexa_db"); // Connexion à la base de données (si pas déjà fait dans config.php)
// Variable pour stocker l'erreur
$erreur_login ="";


// VÉRIFIER SI LE FORMULAIRE A ÉTÉ SOUMIS

if ($_SERVER["REQUEST_METHOD"] == "POST") { // Comment est-ce que la page a été appelée? Par un formulaire (POST) ou par un lien (GET)?
    //$_SERVER: Donne des infos sur le serveur et la requête
    

    // 1. RÉCUPÉRATION DES DONNÉES
    
    $email = trim($_POST['email'] ?? '');
    $mot_de_passe = $_POST['password'] ?? '';
    // trim() : pour enlever les espaces au début et à la fin de l'email

    // 2. VALIDATION SIMPLE

    if (empty($email)) {
        $erreur_login = "L'email est obligatoire";
    } elseif (empty($mot_de_passe)) {
        $erreur_login = "Le mot de passe est obligatoire";
    } else {
        
        
        // 3. VÉRIFICATION DANS LA BASE DE DONNÉES
        
        // Echappe l'email pour éviter les injections SQL
        $email_echappe = mysqli_real_escape_string($conn, $email);
        // mysqli_real_escape_string() : pour échapper les caractères spéciaux dans une chaîne utilisée dans une requête SQL, afin d'éviter les attaques d'injection SQL.
        
        // Requête SELECT pour trouver l'utilisateur
        $sql = "SELECT id, prenom, nom, email, mot_de_passe FROM utilisateurs WHERE email = '$email_echappe'";
        $resultat = mysqli_query($conn, $sql); 
        // mysqli_query() : pour exécuter la requête SQL sur la base de données et obtenir le résultat
        
        //Vérifier si un utilisateur a été trouvé avec cet email
        // logique : Si on trouve un utilisateur avec cet email, on vérifie le mot de passe. Sinon, on affiche une erreur "Aucun compte trouvé avec cet email"
        if (mysqli_num_rows($resultat) == 1) {
            //Récupère les infos de l'utilisateur trouvé , Comme ouvrir le dossier de l'utilisateur
            $utilisateur = mysqli_fetch_assoc($resultat);
            
            
            // Vérifier le mot de passe avec password_verify() 

            if (password_verify($mot_de_passe, $utilisateur['mot_de_passe'])) {

         //Password_verify() : pour vérifier que le mot de passe saisi correspond au mot de passe haché stocké dans la base de données. C'est une fonction de sécurité pour éviter de stocker les mots de passe en clair.
             
                // 4. CONNEXION RÉUSSIE - CRÉATION DE LA SESSION
               
         // Stocker les informations de l'utilisateur dans la session
                $_SESSION['utilisateur_id'] = $utilisateur['id'];
                $_SESSION['utilisateur_nom'] = $utilisateur['prenom'] . " " . $utilisateur['nom'];
                $_SESSION['utilisateur_email'] = $utilisateur['email'];
                $_SESSION['utilisateur_prenom'] = $utilisateur['prenom'];
                $_SESSION['utilisateur_nom_famille'] = $utilisateur['nom'];
                
                // Redirection vers la page d'accueil
                // header() : pour envoyer une redirection HTTP vers la page d'accueil avec un paramètre de succès dans l'URL (login=success)
                header("Location: ../index.php?login=success");
               // exit() : pour arrêter l'exécution du script après la redirection, afin d'éviter que le code suivant ne soit exécuté.
                exit();

                
            } else {
                $erreur_login = "Mot de passe incorrect";
            }
        } else {
            $erreur_login = "Aucun compte trouvé avec cet email";
        }
    }
    
    
    // 5. EN CAS D'ERREUR, RETOUR À L'ACCUEIL
   
    // Si une erreur a été définie, on la stocke dans la session et on redirige vers l'accueil pour l'afficher
    if (!empty($erreur_login)) {
        $_SESSION['erreur_login'] = $erreur_login;
        header("Location: ../index.php");
        exit();
    }
}
?>