<?php
require_once "../config/connexion.php";
require_once "../includes/auth.php";
verifier_role('EMPLOYE');

$stmt = $pdo->prepare("SELECT i.statut, s.date_debut, s.date_fin, s.lieu, f.titre, e.note, e.commentaire
                       FROM inscription i
                       JOIN session s ON s.id = i.session_id
                       JOIN formation f ON f.id = s.formation_id
                       LEFT JOIN evaluation e ON e.inscription_id = i.id
                       WHERE i.employe_id = ?
                       ORDER BY s.date_debut DESC");
$stmt->execute([$_SESSION['user_id']]);
$historique = $stmt->fetchAll();
?>
<?php $titre_page = "Mon historique de formation"; ?>
<?php require_once "../includes/fonctions.php"; ?>
<?php require "../includes/header.php"; ?>
<h2>Mon historique de formation</h2>
<a href="index.php" class="btn btn-secondary mb-3">Retour</a>

<div class="card-table">
<table class="table align-middle">
    <thead><tr>
        <th>Formation</th><th>Début</th><th>Fin</th><th>Lieu</th><th>Inscription</th><th>Note</th><th>Commentaire</th>
    </tr></thead>
    <tbody>
    <?php foreach ($historique as $h) { ?>
    <tr>
        <td><?= htmlspecialchars($h['titre']) ?></td>
        <td><?= fmt_date($h['date_debut']) ?></td>
        <td><?= fmt_date($h['date_fin']) ?></td>
        <td><?= htmlspecialchars($h['lieu']) ?></td>
        <td><?= badge_inscription($h['statut']) ?></td>
        <td><?= $h['note'] ?></td>
        <td><?= htmlspecialchars($h['commentaire']) ?></td>
    </tr>
    <?php } ?>
    </tbody>
</table>
</div>
<?php require "../includes/footer.php"; ?>
