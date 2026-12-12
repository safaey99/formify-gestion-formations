<?php
require_once "../config/connexion.php";
require_once "../includes/auth.php";
verifier_role('ADMINISTRATEUR');

$inscriptions = $pdo->query("SELECT i.*, e.nom, e.prenom, e.service, f.titre, s.date_debut, s.date_fin, s.lieu
        FROM inscription i
        JOIN utilisateur e ON e.id = i.employe_id
        JOIN session s ON s.id = i.session_id
        JOIN formation f ON f.id = s.formation_id
        ORDER BY i.date_inscription DESC")->fetchAll();
?>
<?php $titre_page = "Suivi des inscriptions"; ?>
<?php require_once "../includes/fonctions.php"; ?>
<?php require "../includes/header.php"; ?>
<h2>Suivi des inscriptions</h2>

<a href="index.php" class="btn btn-secondary mb-3">Retour</a>

<div class="card-table">
<table class="table align-middle">
    <thead><tr>
        <th>Employé</th><th>Service</th><th>Formation</th>
        <th>Session</th><th>Lieu</th><th>Inscrit le</th><th>Statut</th>
    </tr></thead>
    <tbody>
    <?php foreach ($inscriptions as $i) { ?>
    <tr>
        <td><?= htmlspecialchars($i['prenom'] . " " . $i['nom']) ?></td>
        <td><?= htmlspecialchars($i['service']) ?></td>
        <td><?= htmlspecialchars($i['titre']) ?></td>
        <td><?= fmt_date($i['date_debut']) ?> → <?= fmt_date($i['date_fin']) ?></td>
        <td><?= htmlspecialchars($i['lieu']) ?></td>
        <td><?= fmt_date_heure($i['date_inscription']) ?></td>
        <td><?= badge_inscription($i['statut']) ?></td>
    </tr>
    <?php } ?>
    </tbody>
</table>
</div>
<?php require "../includes/footer.php"; ?>
