<?php
require_once "../config/connexion.php";
require_once "../includes/auth.php";
verifier_role('EMPLOYE');

$formation_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM formation WHERE id = ?");
$stmt->execute([$formation_id]);
$formation = $stmt->fetch();
if (!$formation) {
    die("Formation introuvable.");
}

// Sessions pas encore terminées, avec le nombre d'inscrits et la situation de l'employé
$stmt = $pdo->prepare("SELECT s.*, u.nom, u.prenom,
        (s.date_debut > CURDATE()) AS pas_commencee,
        (SELECT COUNT(*) FROM inscription i WHERE i.session_id = s.id AND i.statut = 'CONFIRMEE') AS inscrits,
        (SELECT i.statut FROM inscription i WHERE i.session_id = s.id AND i.employe_id = ?) AS mon_statut,
        (SELECT i.id FROM inscription i WHERE i.session_id = s.id AND i.employe_id = ?) AS mon_inscription_id
    FROM session s
    JOIN utilisateur u ON u.id = s.formateur_id
    WHERE s.formation_id = ? AND s.date_fin >= CURDATE()
    ORDER BY s.date_debut");
$stmt->execute([$_SESSION['user_id'], $_SESSION['user_id'], $formation_id]);
$sessions = $stmt->fetchAll();
?>
<?php $titre_page = $formation['titre']; ?>
<?php require_once "../includes/fonctions.php"; ?>
<?php require "../includes/header.php"; ?>
<h2><?= htmlspecialchars($formation['titre']) ?></h2>
<p><?= htmlspecialchars($formation['description']) ?></p>

<?php if (isset($_GET['msg'])) { ?>
    <div class="alert alert-info"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php } ?>

<a href="catalogue.php" class="btn btn-secondary mb-3">Retour au catalogue</a>

<h4>Sessions disponibles</h4>
<?php if (count($sessions) == 0) { ?>
    <p>Aucune session à venir pour cette formation.</p>
<?php } else { ?>
<div class="card-table">
<table class="table align-middle">
    <thead><tr>
        <th>Début</th><th>Fin</th><th>Lieu</th><th>Formateur</th><th>Places restantes</th><th>Action</th>
    </tr></thead>
    <tbody>
    <?php foreach ($sessions as $s) {
        $restantes = $s['nombre_places'] - $s['inscrits'];
    ?>
    <tr>
        <td><?= fmt_date($s['date_debut']) ?></td>
        <td><?= fmt_date($s['date_fin']) ?></td>
        <td><?= htmlspecialchars($s['lieu']) ?></td>
        <td><?= htmlspecialchars($s['prenom'] . " " . $s['nom']) ?></td>
        <td><?= $restantes ?> / <?= $s['nombre_places'] ?></td>
        <td>
            <?php if ($s['mon_statut'] == 'CONFIRMEE') { ?>
                <?= badge('Inscrit', 'success') ?>
                <?php if ($s['pas_commencee']) { ?>
                <form method="post" action="annuler.php" class="d-inline">
                    <input type="hidden" name="inscription_id" value="<?= $s['mon_inscription_id'] ?>">
                    <button type="submit" class="btn btn-sm btn-danger"
                            onclick="return confirm('Annuler cette inscription ?');">Annuler</button>
                </form>
                <?php } ?>
            <?php } elseif ($restantes <= 0) { ?>
                <?= badge('Complet', 'neutral') ?>
            <?php } else { ?>
                <form method="post" action="sinscrire.php" class="d-inline">
                    <input type="hidden" name="session_id" value="<?= $s['id'] ?>">
                    <button type="submit" class="btn btn-sm btn-primary">S'inscrire</button>
                </form>
            <?php } ?>
        </td>
    </tr>
    <?php } ?>
    </tbody>
</table>
</div>
<?php } ?>
<?php require "../includes/footer.php"; ?>
