<?php
require_once "../config/connexion.php";
require_once "../includes/auth.php";
verifier_role('EMPLOYE');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: catalogue.php");
    exit;
}

$session_id = (int) $_POST['session_id'];
$employe_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT *, (date_fin < CURDATE()) AS terminee FROM session WHERE id = ?");
$stmt->execute([$session_id]);
$session = $stmt->fetch();
if (!$session) {
    die("Session introuvable.");
}

// Nombre de places déjà prises (inscriptions confirmées)
$stmt = $pdo->prepare("SELECT COUNT(*) FROM inscription WHERE session_id = ? AND statut = 'CONFIRMEE'");
$stmt->execute([$session_id]);
$inscrits = $stmt->fetchColumn();

// L'employé a-t-il déjà une inscription (confirmée ou annulée) à cette session ?
$stmt = $pdo->prepare("SELECT * FROM inscription WHERE session_id = ? AND employe_id = ?");
$stmt->execute([$session_id, $employe_id]);
$existante = $stmt->fetch();

if ($session['terminee']) {
    $msg = "Cette session est terminée.";
} elseif ($existante && $existante['statut'] == 'CONFIRMEE') {
    $msg = "Vous êtes déjà inscrit à cette session.";
} elseif ($inscrits >= $session['nombre_places']) {
    $msg = "Session complète : il n'y a plus de places.";
} elseif ($existante) {
    // Réinscription après une annulation : on réactive la même ligne
    $stmt = $pdo->prepare("UPDATE inscription SET statut = 'CONFIRMEE', date_inscription = NOW() WHERE id = ?");
    $stmt->execute([$existante['id']]);
    $msg = "Inscription réussie.";
} else {
    $stmt = $pdo->prepare("INSERT INTO inscription (employe_id, session_id, statut) VALUES (?, ?, 'CONFIRMEE')");
    $stmt->execute([$employe_id, $session_id]);
    $msg = "Inscription réussie.";
}

header("Location: formation_sessions.php?id=" . $session['formation_id'] . "&msg=" . urlencode($msg));
exit;
