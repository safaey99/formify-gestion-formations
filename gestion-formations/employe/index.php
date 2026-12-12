<?php
require_once "../config/connexion.php";
require_once "../includes/auth.php";
require_once "../includes/fonctions.php";
verifier_role('EMPLOYE');

$id = $_SESSION['user_id'];

function compter_pour($pdo, $sql, $id) {
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetchColumn();
}

$nb_inscriptions = (int) compter_pour($pdo, "SELECT COUNT(*) FROM inscription WHERE employe_id = ? AND statut = 'CONFIRMEE'", $id);
$nb_terminees = (int) compter_pour($pdo, "SELECT COUNT(*) FROM inscription i JOIN session s ON s.id = i.session_id
                                           WHERE i.employe_id = ? AND i.statut = 'CONFIRMEE' AND s.date_fin < CURDATE()", $id);
$moyenne = compter_pour($pdo, "SELECT AVG(e.note) FROM evaluation e JOIN inscription i ON i.id = e.inscription_id WHERE i.employe_id = ?", $id);
$nb_formations = (int) $pdo->query("SELECT COUNT(*) FROM formation")->fetchColumn();

// Mes prochaines sessions (en cours ou à venir)
$stmt = $pdo->prepare("SELECT s.*, f.titre, f.domaine FROM inscription i
                       JOIN session s ON s.id = i.session_id
                       JOIN formation f ON f.id = s.formation_id
                       WHERE i.employe_id = ? AND i.statut = 'CONFIRMEE' AND s.date_fin >= CURDATE()
                       ORDER BY s.date_debut");
$stmt->execute([$id]);
$prochaines = $stmt->fetchAll();

$titre_page = "Tableau de bord";
?>
<?php require "../includes/header.php"; ?>
<div class="welcome">
    <div>
        <h2>Bonjour, <?= e($_SESSION['prenom']) ?> 👋</h2>
        <p>Retrouvez vos formations et inscrivez-vous aux prochaines sessions.</p>
    </div>
    <a href="catalogue.php" class="btn btn-primary"><i class="bi bi-journal-bookmark me-1"></i>Voir les formations</a>
</div>

<div class="kpi-grid">
    <?= kpi('bi-clipboard-check', $nb_inscriptions, 'Inscriptions confirmées', 'historique.php') ?>
    <?= kpi('bi-patch-check', $nb_terminees, 'Formations terminées', 'historique.php') ?>
    <?= kpi('bi-star', $moyenne !== null && $moyenne !== false ? number_format((float) $moyenne, 1, ',', '') . ' / 20' : '—', 'Note moyenne', 'historique.php') ?>
    <?= kpi('bi-journal-bookmark', $nb_formations, 'Formations au catalogue', 'catalogue.php') ?>
</div>

<div class="card-f">
    <div class="card-header-f"><h3>Mes prochaines sessions</h3></div>
    <?php if (count($prochaines) == 0) { ?>
        <div class="empty-state"><i class="bi bi-calendar2-x"></i>Aucune session à venir.
            <div class="mt-3"><a href="catalogue.php" class="btn btn-sm btn-primary">Découvrir les formations</a></div></div>
    <?php } else { ?>
    <div class="card-table">
        <table class="table align-middle">
            <thead><tr><th>Formation</th><th>Dates</th><th>Lieu</th><th>Statut</th></tr></thead>
            <tbody>
            <?php foreach ($prochaines as $s) { ?>
                <tr>
                    <td><strong><?= e($s['titre']) ?></strong><div class="small text-muted-f"><?= e($s['domaine']) ?></div></td>
                    <td><?= fmt_date($s['date_debut']) ?> → <?= fmt_date($s['date_fin']) ?></td>
                    <td><?= e($s['lieu']) ?></td>
                    <td><?= badge_session($s['date_debut'], $s['date_fin']) ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
    <?php } ?>
</div>
<?php require "../includes/footer.php"; ?>
