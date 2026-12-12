<?php
// Accepte ou refuse une demande de création de compte (réservé à l'administrateur)
require_once "../config/connexion.php";
require_once "../includes/auth.php";
require_once "../includes/fonctions.php";
verifier_role('ADMINISTRATEUR');

function retour($msg, $ok = true) {
    header("Location: demandes.php?ok=" . ($ok ? "1" : "0") . "&msg=" . urlencode($msg));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: demandes.php");
    exit;
}
if (!csrf_valide()) {
    retour("Requête invalide, veuillez réessayer.", false);
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$action = $_POST['action'] ?? '';
if (!in_array($action, ['accepter', 'refuser'])) {
    retour("Action inconnue.", false);
}

$pdo->beginTransaction();
try {
    // Verrouille la demande : deux administrateurs ne peuvent pas la traiter en même temps
    $stmt = $pdo->prepare("SELECT * FROM demande_inscription WHERE id = ? AND statut = 'EN_ATTENTE' FOR UPDATE");
    $stmt->execute([$id]);
    $demande = $stmt->fetch();

    if (!$demande) {
        $pdo->rollBack();
        retour("Cette demande n'existe pas ou a déjà été traitée.", false);
    }

    if ($action === 'refuser') {
        $stmt = $pdo->prepare("UPDATE demande_inscription SET statut = 'REFUSEE', date_traitement = NOW(), admin_id = ? WHERE id = ?");
        $stmt->execute([$_SESSION['user_id'], $id]);
        $pdo->commit();
        retour("Demande de " . $demande['prenom'] . " " . $demande['nom'] . " refusée.");
    }

    // Acceptation : l'email ne doit pas avoir été pris entre-temps
    $stmt = $pdo->prepare("SELECT id FROM utilisateur WHERE email = ?");
    $stmt->execute([$demande['email']]);
    if ($stmt->fetch()) {
        $pdo->rollBack();
        retour("Un compte existe déjà avec l'email " . $demande['email'] . ". Refusez la demande.", false);
    }

    // Création du compte employé avec le mot de passe (déjà haché) choisi par le demandeur
    $stmt = $pdo->prepare("INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, telephone, service, poste, role)
                           VALUES (?, ?, ?, ?, ?, ?, ?, 'EMPLOYE')");
    $stmt->execute([$demande['nom'], $demande['prenom'], $demande['email'], $demande['mot_de_passe'],
                    $demande['telephone'], $demande['service'], $demande['poste']]);

    $stmt = $pdo->prepare("UPDATE demande_inscription SET statut = 'ACCEPTEE', date_traitement = NOW(), admin_id = ? WHERE id = ?");
    $stmt->execute([$_SESSION['user_id'], $id]);
    $pdo->commit();
    retour("Demande acceptée : le compte de " . $demande['prenom'] . " " . $demande['nom'] . " a été créé.");
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    retour("Erreur lors du traitement de la demande.", false);
}
