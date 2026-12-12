<?php
require_once "../config/connexion.php";
require_once "../includes/auth.php";
verifier_role('EMPLOYE');

// Supports des formations auxquelles l'employé est inscrit (inscription confirmée)
$stmt = $pdo->prepare("SELECT sp.*, f.titre AS formation FROM support_formation sp
                       JOIN formation f ON f.id = sp.formation_id
                       WHERE sp.formation_id IN (
                           SELECT s.formation_id FROM inscription i
                           JOIN session s ON s.id = i.session_id
                           WHERE i.employe_id = ? AND i.statut = 'CONFIRMEE')
                       ORDER BY f.titre, sp.titre");
$stmt->execute([$_SESSION['user_id']]);
$supports = $stmt->fetchAll();
?>
<?php $titre_page = "Supports de formation"; ?>
<?php require_once "../includes/fonctions.php"; ?>
<?php require "../includes/header.php"; ?>
<h2>Supports de formation</h2>
<a href="index.php" class="btn btn-secondary mb-3">Retour</a>

<?php if (count($supports) == 0) { ?>
    <p>Aucun support disponible : vous n'êtes inscrit à aucune formation ou aucun support n'a été déposé.</p>
<?php } else { ?>
<div class="card-table">
<table class="table align-middle">
    <thead><tr><th>Formation</th><th>Support</th><th>Action</th></tr></thead>
    <tbody>
    <?php foreach ($supports as $sp) { ?>
    <tr>
        <td><?= htmlspecialchars($sp['formation']) ?></td>
        <td><?= htmlspecialchars($sp['titre']) ?></td>
        <td><a href="../telecharger.php?id=<?= $sp['id'] ?>" class="btn btn-sm btn-success">Télécharger</a></td>
    </tr>
    <?php } ?>
    </tbody>
</table>
</div>
<?php } ?>
<?php require "../includes/footer.php"; ?>
