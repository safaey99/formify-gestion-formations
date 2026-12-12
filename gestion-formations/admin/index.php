<?php
require_once "../config/connexion.php";
require_once "../includes/auth.php";
require_once "../includes/fonctions.php";
verifier_role('ADMINISTRATEUR');

function compter($pdo, $sql) {
    return (int) $pdo->query($sql)->fetchColumn();
}

$nb_formations = compter($pdo, "SELECT COUNT(*) FROM formation");
$nb_inscrits = compter($pdo, "SELECT COUNT(DISTINCT employe_id) FROM inscription WHERE statut = 'CONFIRMEE'");
$nb_sessions_a_venir = compter($pdo, "SELECT COUNT(*) FROM session WHERE date_debut >= CURDATE()");
$nb_presences = compter($pdo, "SELECT COUNT(*) FROM presence");
$nb_presents = compter($pdo, "SELECT COUNT(*) FROM presence WHERE statut = 'PRESENT'");
$taux = $nb_presences > 0 ? round($nb_presents * 100 / $nb_presences) : 0;
$nb_demandes = nb_demandes_attente($pdo);

// Sessions en cours ou à venir, avec leur taux de remplissage
$sessions = $pdo->query("SELECT s.*, f.titre, f.domaine, u.nom AS formateur_nom, u.prenom AS formateur_prenom,
        (SELECT COUNT(*) FROM inscription i WHERE i.session_id = s.id AND i.statut = 'CONFIRMEE') AS inscrits
    FROM session s
    JOIN formation f ON f.id = s.formation_id
    JOIN utilisateur u ON u.id = s.formateur_id
    WHERE s.date_fin >= CURDATE()
    ORDER BY s.date_debut
    LIMIT 8")->fetchAll();

$titre_page = "Tableau de bord";
?>
<?php require "../includes/header.php"; ?>
<div class="welcome">
    <div>
        <h2>Bonjour, <?= e($_SESSION['prenom']) ?> 👋</h2>
        <p>Voici l'activité de la formation en entreprise aujourd'hui.</p>
    </div>
    <a href="formation_form.php" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Ajouter une formation</a>
</div>

<?php if ($nb_demandes > 0) { ?>
    <div class="alert alert-warning d-flex align-items-center justify-content-between flex-wrap gap-2">
        <span><i class="bi bi-person-exclamation me-2"></i>
            <strong><?= $nb_demandes ?></strong> demande<?= $nb_demandes > 1 ? 's' : '' ?> de création de compte
            attend<?= $nb_demandes > 1 ? 'ent' : '' ?> votre validation.</span>
        <a href="demandes.php" class="btn btn-sm btn-primary">Traiter les demandes</a>
    </div>
<?php } ?>

<div class="kpi-grid">
    <?= kpi('bi-journal-bookmark', $nb_formations, 'Formations actives', 'formations.php') ?>
    <?= kpi('bi-people', $nb_inscrits, 'Employés inscrits', 'inscriptions.php') ?>
    <?= kpi('bi-check2-circle', $taux . ' %', 'Taux de présence', 'statistiques.php') ?>
    <?= kpi('bi-calendar-event', $nb_sessions_a_venir, 'Sessions à venir', 'sessions.php') ?>
    <?= kpi('bi-person-check', $nb_demandes, 'Demandes de compte en attente', 'demandes.php', $nb_demandes > 0 ? 'kpi-alert' : '') ?>
</div>

<div class="card-f">
    <div class="card-header-f">
        <h3>Formations en cours et à venir</h3>
        <a href="sessions.php" class="btn btn-sm btn-secondary">Toutes les sessions</a>
    </div>
    <?php if (count($sessions) == 0) { ?>
        <div class="empty-state"><i class="bi bi-calendar2-x"></i>Aucune session en cours ou à venir.</div>
    <?php } else { ?>
    <div class="card-table">
        <table class="table align-middle">
            <thead><tr><th>Formation</th><th>Dates</th><th>Lieu</th><th>Formateur</th><th>Statut</th><th style="min-width:170px">Remplissage</th></tr></thead>
            <tbody>
            <?php foreach ($sessions as $s) { ?>
                <tr>
                    <td><strong><?= e($s['titre']) ?></strong><div class="small text-muted-f"><?= e($s['domaine']) ?></div></td>
                    <td><?= fmt_date($s['date_debut']) ?> → <?= fmt_date($s['date_fin']) ?></td>
                    <td><?= e($s['lieu']) ?></td>
                    <td><?= e($s['formateur_prenom'] . " " . $s['formateur_nom']) ?></td>
                    <td><?= badge_session($s['date_debut'], $s['date_fin']) ?></td>
                    <td><?= barre_progression($s['inscrits'], $s['nombre_places']) ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
    <?php } ?>
</div>
<?php require "../includes/footer.php"; ?>
