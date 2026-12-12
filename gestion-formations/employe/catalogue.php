<?php
require_once "../config/connexion.php";
require_once "../includes/auth.php";
verifier_role('EMPLOYE');

$formations = $pdo->query("SELECT * FROM formation ORDER BY titre")->fetchAll();
?>
<?php $titre_page = "Formations disponibles"; ?>
<?php require_once "../includes/fonctions.php"; ?>
<?php require "../includes/header.php"; ?>
<h2>Formations disponibles</h2>
<a href="index.php" class="btn btn-secondary mb-3">Retour</a>

<div class="card-table">
<table class="table align-middle">
    <thead><tr>
        <th>Titre</th><th>Description</th><th>Domaine</th><th>Durée (h)</th><th>Niveau</th><th>Type</th><th>Action</th>
    </tr></thead>
    <tbody>
    <?php foreach ($formations as $f) { ?>
    <tr>
        <td><?= htmlspecialchars($f['titre']) ?></td>
        <td><?= htmlspecialchars($f['description']) ?></td>
        <td><?= htmlspecialchars($f['domaine']) ?></td>
        <td><?= $f['duree'] ?></td>
        <td><?= htmlspecialchars($f['niveau']) ?></td>
        <td><?= badge($f['type'] == 'INTERNE' ? 'Interne' : 'Externe', $f['type'] == 'INTERNE' ? 'rose' : 'neutral') ?></td>
        <td><a href="formation_sessions.php?id=<?= $f['id'] ?>" class="btn btn-sm btn-primary">Voir les sessions</a></td>
    </tr>
    <?php } ?>
    </tbody>
</table>
</div>
<?php require "../includes/footer.php"; ?>
