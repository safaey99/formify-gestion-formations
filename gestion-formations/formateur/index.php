<?php
require_once "../config/connexion.php";
require_once "../includes/auth.php";
require_once "../includes/fonctions.php";
verifier_role('FORMATEUR');

$id = $_SESSION['user_id'];

function compter_pour($pdo, $sql, $id) {
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    return (int) $stmt->fetchColumn();
}

$nb_sessions = compter_pour($pdo, "SELECT COUNT(*) FROM session WHERE formateur_id = ?", $id);
$nb_a_venir = compter_pour($pdo, "SELECT COUNT(*) FROM session WHERE formateur_id = ? AND date_fin >= CURDATE()", $id);
$nb_participants = compter_pour($pdo, "SELECT COUNT(*) FROM inscription i JOIN session s ON s.id = i.session_id
                                       WHERE s.formateur_id = ? AND i.statut = 'CONFIRMEE'", $id);
$nb_evaluations = compter_pour($pdo, "SELECT COUNT(*) FROM evaluation WHERE formateur_id = ?", $id);

// Mes sessions en cours ou à venir
$stmt = $pdo->prepare("SELECT s.*, f.titre,
        (SELECT COUNT(*) FROM inscription i WHERE i.session_id = s.id AND i.statut = 'CONFIRMEE') AS inscrits
    FROM session s JOIN formation f ON f.id = s.formation_id
    WHERE s.formateur_id = ? AND s.date_fin >= CURDATE()
    ORDER BY s.date_debut");
$stmt->execute([$id]);
$sessions = $stmt->fetchAll();

$titre_page = "Tableau de bord";
?>
<?php require "../includes/header.php"; ?>
<div class="welcome">
    <div>
        <h2>Bonjour, <?= e($_SESSION['prenom']) ?> 👋</h2>
        <p>Gérez vos sessions, les présences et l'évaluation des participants.</p>
    </div>
    <a href="supports.php" class="btn btn-primary"><i class="bi bi-folder2-open me-1"></i>Mes supports</a>
</div>

<div class="kpi-grid">
    <?= kpi('bi-calendar-event', $nb_sessions, 'Sessions animées', 'sessions.php') ?>
    <?= kpi('bi-calendar-check', $nb_a_venir, 'Sessions en cours / à venir', 'sessions.php') ?>
    <?= kpi('bi-people', $nb_participants, 'Participants inscrits') ?>
    <?= kpi('bi-star', $nb_evaluations, 'Évaluations saisies') ?>
</div>

<div class="card-f">
    <div class="card-header-f"><h3>Mes sessions en cours et à venir</h3></div>
    <?php if (count($sessions) == 0) { ?>
        <div class="empty-state"><i class="bi bi-calendar2-x"></i>Aucune session en cours ou à venir.</div>
    <?php } else { ?>
    <div class="card-table">
        <table class="table align-middle">
            <thead><tr><th>Formation</th><th>Dates</th><th>Lieu</th><th>Statut</th><th style="min-width:170px">Remplissage</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($sessions as $s) { ?>
                <tr>
                    <td><strong><?= e($s['titre']) ?></strong></td>
                    <td><?= fmt_date($s['date_debut']) ?> → <?= fmt_date($s['date_fin']) ?></td>
                    <td><?= e($s['lieu']) ?></td>
                    <td><?= badge_session($s['date_debut'], $s['date_fin']) ?></td>
                    <td><?= barre_progression($s['inscrits'], $s['nombre_places']) ?></td>
                    <td><a href="participants.php?session_id=<?= $s['id'] ?>" class="btn btn-sm btn-primary">Participants</a></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
    <?php } ?>
</div>
<?php require "../includes/footer.php"; ?>
