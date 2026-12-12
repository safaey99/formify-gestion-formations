<?php
// Télécharge un support de formation
require_once "config/connexion.php";
require_once "includes/auth.php";
verifier_connexion();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM support_formation WHERE id = ?");
$stmt->execute([$id]);
$support = $stmt->fetch();

if (!$support || !file_exists($support['chemin_fichier'])) {
    die("Fichier introuvable.");
}

$extension = pathinfo($support['chemin_fichier'], PATHINFO_EXTENSION);

header("Content-Type: application/octet-stream");
header('Content-Disposition: attachment; filename="' . $support['titre'] . '.' . $extension . '"');
readfile($support['chemin_fichier']);
exit;
