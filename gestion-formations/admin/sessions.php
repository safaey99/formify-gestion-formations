<?php
require_once "../config/connexion.php";
require_once "../includes/auth.php";
verifier_role('ADMINISTRATEUR');

$sessions = $pdo->query("SELECT s.*, f.titre, u.nom AS formateur_nom, u.prenom AS formateur_prenom,
        (SELECT COUNT(*) FROM inscription i WHERE i.session_id = s.id AND i.statut = 'CONFIRMEE') AS inscrits
    FROM session s
    JOIN formation f ON f.id = s.formation_id
    JOIN utilisateur u ON u.id = s.formateur_id
    ORDER BY s.date_debut DESC")->fetchAll();
?>
<?php $titre_page = "Gestion des sessions"; ?>
<?php require_once "../includes/fonctions.php"; ?>
<?php require "../includes/header.php"; ?>
<h2>Gestion des sessions</h2>

<?php if (isset($_GET['msg'])) { ?>
    <div class="alert alert-info"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php } ?>

<a href="session_form.php" class="btn btn-primary mb-3">Planifier une session</a>
<a href="index.php" class="btn btn-secondary mb-3">Retour</a>

<div class="card-table">
<table class="table align-middle">
    <thead><tr>
        <th>Formation</th><th>Début</th><th>Fin</th><th>Lieu</th>
        <th>Formateur</th><th>Inscrits / Places</th><th>Actions</th>
    </tr></thead>
    <tbody>
    <?php foreach ($sessions as $s) { ?>
    <tr>
        <td><?= htmlspecialchars($s['titre']) ?></td>
        <td><?= fmt_date($s['date_debut']) ?></td>
        <td><?= fmt_date($s['date_fin']) ?></td>
        <td><?= htmlspecialchars($s['lieu']) ?></td>
        <td><?= htmlspecialchars($s['formateur_prenom'] . " " . $s['formateur_nom']) ?></td>
        <td style="min-width:170px"><?= barre_progression($s['inscrits'], $s['nombre_places']) ?></td>
        <td>
            <a href="session_form.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-warning">Modifier</a>
            <a href="session_supprimer.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-danger"
               onclick="return confirm('Supprimer cette session ?');">Supprimer</a>
        </td>
    </tr>
    <?php } ?>
    </tbody>
</table>
</div>
<?php require "../includes/footer.php"; ?>
