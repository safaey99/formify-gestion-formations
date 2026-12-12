<?php
require_once "../config/connexion.php";
require_once "../includes/auth.php";
verifier_role('ADMINISTRATEUR');

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

try {
    $stmt = $pdo->prepare("DELETE FROM session WHERE id = ?");
    $stmt->execute([$id]);
    $msg = "Session supprimée";
} catch (PDOException $e) {
    // La session a déjà des inscriptions
    $msg = "Suppression impossible : cette session a des inscriptions.";
}

header("Location: sessions.php?msg=" . urlencode($msg));
exit;
