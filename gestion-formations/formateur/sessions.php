<?php
require_once "../config/connexion.php";
require_once "../includes/auth.php";
verifier_role('FORMATEUR');

$stmt = $pdo->prepare("SELECT s.*, f.titre FROM session s
                       JOIN formation f ON f.id = s.formation_id
                       WHERE s.formateur_id = ?
                       ORDER BY s.date_debut DESC");
$stmt->execute([$_SESSION['user_id']]);
$sessions = $stmt->fetchAll();
?>
<?php $titre_page = "Mes sessions"; ?>
<?php require_once "../includes/fonctions.php"; ?>
<?php require "../includes/header.php"; ?>
<h2>Mes sessions</h2>
<a href="index.php" class="btn btn-secondary mb-3">Retour</a>

<div class="card-table">
<table class="table align-middle">
    <thead><tr>
        <th>Formation</th><th>Début</th><th>Fin</th><th>Lieu</th><th>Places</th><th>Action</th>
    </tr></thead>
    <tbody>
    <?php foreach ($sessions as $s) { ?>
    <tr>
        <td><?= htmlspecialchars($s['titre']) ?></td>
        <td><?= fmt_date($s['date_debut']) ?></td>
        <td><?= fmt_date($s['date_fin']) ?></td>
        <td><?= htmlspecialchars($s['lieu']) ?></td>
        <td><?= $s['nombre_places'] ?></td>
        <td><a href="participants.php?session_id=<?= $s['id'] ?>" class="btn btn-sm btn-primary">Participants</a></td>
    </tr>
    <?php } ?>
    </tbody>
</table>
</div>
<?php require "../includes/footer.php"; ?>
