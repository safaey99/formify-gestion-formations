<?php
// Gestion de la connexion et des rôles (à inclure en haut de chaque page)
session_start();

// Dossier racine de l'application, détecté automatiquement (fonctionne quel que soit le nom du dossier)
$racine_app = str_replace('\\', '/', realpath(__DIR__ . '/..'));
$racine_web = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));
$base = ($racine_web !== '' && strpos($racine_app, $racine_web) === 0) ? substr($racine_app, strlen($racine_web)) : '/gestion-formations';
define('BASE_URL', rtrim($base, '/'));

// Vérifie qu'un utilisateur est connecté
function verifier_connexion() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: " . BASE_URL . "/login.php");
        exit;
    }
}

// Vérifie que l'utilisateur connecté a le bon rôle
// Exemple : verifier_role('ADMINISTRATEUR');
function verifier_role($role) {
    verifier_connexion();
    if ($_SESSION['role'] !== $role) {
        die("Accès refusé : cette page est réservée au rôle " . $role . ".");
    }
}

// Redirige l'utilisateur vers son espace selon son rôle
function rediriger_selon_role() {
    if ($_SESSION['role'] === 'ADMINISTRATEUR') {
        header("Location: " . BASE_URL . "/admin/index.php");
    } elseif ($_SESSION['role'] === 'FORMATEUR') {
        header("Location: " . BASE_URL . "/formateur/index.php");
    } else {
        header("Location: " . BASE_URL . "/employe/index.php");
    }
    exit;
}
