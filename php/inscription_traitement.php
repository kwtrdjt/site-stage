<?php
/**
 * ce fichier Traite le formulaire d'inscription (création de compte)
 *       Reçoit les données de inscr.php via méthode POST
 */

// Démarrer la session et charger la configuration une seule fois
require_once 'config.php'; 

$conn = mysqli_connect("localhost", "root", "", "nexa_db"); 
// Connexion à la base de données (si pas déjà fait dans config.php)
// Tableau pour stocker les erreurs
$erreurs = array(); 


// VÉRIFIER SI LE FORMULAIRE A ÉTÉ SOUMIS
if ($_SERVER["REQUEST_METHOD"] == "POST") { //$_SERVER: Donne des infos sur le serveur et la requête
// HTTP. "REQUEST_METHOD" indique la méthode utilisée (GET, POST, etc.). Ici, on vérifie que le formulaire a été soumis via POST.

    // RÉCUPÉRATION ET NETTOYAGE DES DONNÉES

    $prenom = trim($_POST['prenom']); // trim() pour enlever les espaces inutiles 
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $telephone = trim($_POST['telephone']);
    $wilaya = trim($_POST['wilaya']);
    $niveau = trim($_POST['niveau']);
    $mot_de_passe = $_POST['mot_de_passe'] ;
    $confirme_mdp = $_POST['confirme_mot_de_passe'];
   
    // Validation du prénom (lettres et espaces uniquement)
    if (empty($prenom)) {
        $erreurs['prenom'] = "Le prénom est obligatoire";
    } elseif (!preg_match("/^[a-zA-ZÀ-ÿ ]*$/", $prenom)) { // Fonction qui vérifie si un texte correspond à un modèle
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
    // Vérifier si l'email existe déjà
    $sql_check = "SELECT id FROM utilisateurs WHERE email = '$email'";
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
    } elseif (strlen($mot_de_passe) < 6) { // Vérifie que le mot de passe a au moins 6 caractères
        $erreurs['mot_de_passe'] = "Le mot de passe doit contenir au moins 6 caractères";
    } elseif ($mot_de_passe !== $confirme_mdp) { // Vérifie que le mot de passe et sa confirmation sont identiques
        $erreurs['confirme_mdp'] = "Les mots de passe ne correspondent pas";
    }
    

    //  INSERTION DANS LA BASE DE DONNÉES
    
    if (empty($erreurs)) {
        
        $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

        $sql = "INSERT INTO utilisateurs (prenom, nom, email, telephone, wilaya, niveau, mot_de_passe) 
        VALUES ('$prenom', '$nom', '$email', '$telephone', 
                '$wilaya', '$niveau', '$mot_de_passe_hash')";
                                             
        // Exécuter la requête
        if (mysqli_query($conn, $sql)) {
            
            $utilisateur_id = mysqli_insert_id($conn);
            // Stocker les informations de l'utilisateur dans la session
          $_SESSION['utilisateur_id'] = $utilisateur_id;
          $_SESSION['utilisateur_nom'] = $prenom . " " . $nom;
          $_SESSION['utilisateur_email'] = $email;
          $_SESSION['utilisateur_prenom'] = $prenom;        // ← MANQUAIT!
          $_SESSION['utilisateur_nom_famille'] = $nom;       // ← MANQUAIT!
          $_SESSION['utilisateur_niveau'] = $niveau; 
            
            header("Location: ../index.php?inscription=success");
            exit();
        }
    }
    
    
    
    
}
?>