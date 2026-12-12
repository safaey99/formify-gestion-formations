<?php
// Point d'entrée : redirige vers la connexion ou vers l'espace de l'utilisateur
require_once "includes/auth.php";

if (isset($_SESSION['user_id'])) {
    rediriger_selon_role();
} else {
    header("Location: login.php");
    exit;
}
