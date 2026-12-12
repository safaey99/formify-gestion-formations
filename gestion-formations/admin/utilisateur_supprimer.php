<?php
require_once "../config/connexion.php";
require_once "../includes/auth.php";
verifier_role('ADMINISTRATEUR');

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id == $_SESSION['user_id']) {
    header("Location: utilisateurs.php?msg=Vous ne pouvez pas supprimer votre propre compte");
    exit;
}

try {
    $stmt = $pdo->prepare("DELETE FROM utilisateur WHERE id = ?");
    $stmt->execute([$id]);
    $msg = "Utilisateur supprimé";
} catch (PDOException $e) {
    // Utilisateur lié à des inscriptions, sessions ou formations
    $msg = "Suppression impossible : cet utilisateur est lié à des données (inscriptions, sessions...)";
}

header("Location: utilisateurs.php?msg=" . urlencode($msg));
exit;
