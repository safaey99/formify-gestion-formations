<?php
require_once "../config/connexion.php";
require_once "../includes/auth.php";
verifier_role('EMPLOYE');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: catalogue.php");
    exit;
}

$inscription_id = (int) $_POST['inscription_id'];

// L'inscription doit appartenir à l'employé connecté
$stmt = $pdo->prepare("SELECT i.*, s.formation_id, (s.date_debut <= CURDATE()) AS commencee
                       FROM inscription i JOIN session s ON s.id = i.session_id
                       WHERE i.id = ? AND i.employe_id = ?");
$stmt->execute([$inscription_id, $_SESSION['user_id']]);
$inscription = $stmt->fetch();

if (!$inscription) {
    die("Inscription introuvable.");
}

if ($inscription['statut'] != 'CONFIRMEE') {
    $msg = "Cette inscription est déjà annulée.";
} elseif ($inscription['commencee']) {
    $msg = "Annulation impossible : la session a déjà commencé.";
} else {
    $stmt = $pdo->prepare("UPDATE inscription SET statut = 'ANNULEE' WHERE id = ?");
    $stmt->execute([$inscription_id]);
    $msg = "Inscription annulée.";
}

header("Location: formation_sessions.php?id=" . $inscription['formation_id'] . "&msg=" . urlencode($msg));
exit;
