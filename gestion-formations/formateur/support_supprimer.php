<?php
require_once "../config/connexion.php";
require_once "../includes/auth.php";
verifier_role('FORMATEUR');

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM support_formation WHERE id = ?");
$stmt->execute([$id]);
$support = $stmt->fetch();

if ($support) {
    $stmt = $pdo->prepare("DELETE FROM support_formation WHERE id = ?");
    $stmt->execute([$id]);

    // On efface aussi le fichier
    if (file_exists("../" . $support['chemin_fichier'])) {
        unlink("../" . $support['chemin_fichier']);
    }
}

header("Location: supports.php?msg=Support supprimé");
exit;
