<?php
require_once "../config/connexion.php";
require_once "../includes/auth.php";
verifier_role('ADMINISTRATEUR');

$formations = $pdo->query("SELECT * FROM formation ORDER BY titre")->fetchAll();
?>
<?php $titre_page = "Gestion des formations"; ?>
<?php require_once "../includes/fonctions.php"; ?>
<?php require "../includes/header.php"; ?>
<h2>Gestion des formations</h2>

<?php if (isset($_GET['msg'])) { ?>
    <div class="alert alert-info"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php } ?>

<a href="formation_form.php" class="btn btn-primary mb-3">Ajouter une formation</a>
<a href="index.php" class="btn btn-secondary mb-3">Retour</a>

<div class="card-table">
<table class="table align-middle">
    <thead><tr>
        <th>Titre</th><th>Domaine</th><th>Durée (h)</th><th>Niveau</th><th>Type</th><th>Actions</th>
    </tr></thead>
    <tbody>
    <?php foreach ($formations as $f) { ?>
    <tr>
        <td><?= htmlspecialchars($f['titre']) ?></td>
        <td><?= htmlspecialchars($f['domaine']) ?></td>
        <td><?= $f['duree'] ?></td>
        <td><?= htmlspecialchars($f['niveau']) ?></td>
        <td><?= badge($f['type'] == 'INTERNE' ? 'Interne' : 'Externe', $f['type'] == 'INTERNE' ? 'rose' : 'neutral') ?></td>
        <td>
            <a href="formation_form.php?id=<?= $f['id'] ?>" class="btn btn-sm btn-warning">Modifier</a>
            <a href="formation_supprimer.php?id=<?= $f['id'] ?>" class="btn btn-sm btn-danger"
               onclick="return confirm('Supprimer cette formation ?');">Supprimer</a>
        </td>
    </tr>
    <?php } ?>
    </tbody>
</table>
</div>
<?php require "../includes/footer.php"; ?>
