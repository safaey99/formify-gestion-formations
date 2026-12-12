<?php
require_once "../config/connexion.php";
require_once "../includes/auth.php";
require_once "../includes/fonctions.php";
verifier_role('ADMINISTRATEUR');

// Nombre de lignes d'une requête de comptage
function compter($pdo, $sql) {
    return (int) $pdo->query($sql)->fetchColumn();
}

$nb_admins = compter($pdo, "SELECT COUNT(*) FROM utilisateur WHERE role = 'ADMINISTRATEUR'");
$nb_formateurs = compter($pdo, "SELECT COUNT(*) FROM utilisateur WHERE role = 'FORMATEUR'");
$nb_employes = compter($pdo, "SELECT COUNT(*) FROM utilisateur WHERE role = 'EMPLOYE'");
$nb_formations = compter($pdo, "SELECT COUNT(*) FROM formation");
$nb_sessions = compter($pdo, "SELECT COUNT(*) FROM session");
$nb_inscriptions = compter($pdo, "SELECT COUNT(*) FROM inscription WHERE statut = 'CONFIRMEE'");
$nb_presences = compter($pdo, "SELECT COUNT(*) FROM presence");
$nb_presents = compter($pdo, "SELECT COUNT(*) FROM presence WHERE statut = 'PRESENT'");
$nb_demandes = nb_demandes_attente($pdo);

$taux = $nb_presences > 0 ? round($nb_presents * 100 / $nb_presences) : 0;

$titre_page = "Statistiques";
?>
<?php require "../includes/header.php"; ?>
<div class="page-head">
    <div><h2>Statistiques</h2><p>Vue d'ensemble de la plateforme de formation.</p></div>
</div>

<div class="kpi-grid">
    <?= kpi('bi-shield-check', $nb_admins, 'Administrateurs') ?>
    <?= kpi('bi-person-video3', $nb_formateurs, 'Formateurs') ?>
    <?= kpi('bi-people', $nb_employes, 'Employés') ?>
    <?= kpi('bi-person-check', $nb_demandes, 'Demandes en attente', 'demandes.php') ?>
    <?= kpi('bi-journal-bookmark', $nb_formations, 'Formations') ?>
    <?= kpi('bi-calendar-event', $nb_sessions, 'Sessions') ?>
    <?= kpi('bi-clipboard-check', $nb_inscriptions, 'Inscriptions confirmées') ?>
</div>

<div class="card-f p-4">
    <div class="d-flex justify-content-between mb-2">
        <strong>Taux de présence</strong><strong><?= $taux ?> %</strong>
    </div>
    <div class="progress" style="height:12px" role="progressbar" aria-valuenow="<?= $taux ?>" aria-valuemin="0" aria-valuemax="100">
        <div class="progress-bar" style="width:<?= $taux ?>%"></div>
    </div>
    <p class="small text-muted-f mt-2 mb-0"><?= $nb_presents ?> présence<?= $nb_presents > 1 ? 's' : '' ?> sur <?= $nb_presences ?> pointage<?= $nb_presences > 1 ? 's' : '' ?> enregistré<?= $nb_presences > 1 ? 's' : '' ?>.</p>
</div>
<?php require "../includes/footer.php"; ?>
