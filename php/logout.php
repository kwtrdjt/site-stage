<?php
/**
 * Fichier: php/logout.php
 * Rôle: Déconnecter l'utilisateur
 *       Détruit la session et redirige vers l'accueil
 */

// Démarrer la session
session_start();

// Détruire toutes les variables de session
session_unset();

// Détruire la session elle-même
session_destroy();

// Redirection vers la page d'accueil
header("Location: ../index.php?logout=success");
exit();
?>