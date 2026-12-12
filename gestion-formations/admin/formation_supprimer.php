<?php
require_once "../config/connexion.php";
require_once "../includes/auth.php";
verifier_role('ADMINISTRATEUR');

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Une formation qui a des sessions ne peut pas être supprimée
$stmt = $pdo->prepare("SELECT COUNT(*) FROM session WHERE formation_id = ?");
$stmt->execute([$id]);

if ($stmt->fetchColumn() > 0) {
    $msg = "Suppression impossible : cette formation a des sessions.";
} else {
    $stmt = $pdo->prepare("DELETE FROM formation WHERE id = ?");
    $stmt->execute([$id]);
    $msg = "Formation supprimée";
}

header("Location: formations.php?msg=" . urlencode($msg));
exit;
