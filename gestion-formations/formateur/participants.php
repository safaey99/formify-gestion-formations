<?php
require_once "../config/connexion.php";
require_once "../includes/auth.php";
verifier_role('FORMATEUR');

$session_id = isset($_GET['session_id']) ? (int) $_GET['session_id'] : 0;

// La session doit être animée par le formateur connecté
$stmt = $pdo->prepare("SELECT s.*, f.titre FROM session s
                       JOIN formation f ON f.id = s.formation_id
                       WHERE s.id = ? AND s.formateur_id = ?");
$stmt->execute([$session_id, $_SESSION['user_id']]);
$session = $stmt->fetch();
if (!$session) {
    die("Session introuvable.");
}

// Les participants : inscriptions confirmées
$stmt = $pdo->prepare("SELECT i.id AS inscription_id, u.nom, u.prenom, u.email, u.service, u.poste
                       FROM inscription i
                       JOIN utilisateur u ON u.id = i.employe_id
                       WHERE i.session_id = ? AND i.statut = 'CONFIRMEE'
                       ORDER BY u.nom, u.prenom");
$stmt->execute([$session_id]);
$participants = $stmt->fetchAll();
?>
<?php $titre_page = "Participants"; ?>
<?php require_once "../includes/fonctions.php"; ?>
<?php require "../includes/header.php"; ?>
<h2>Participants : <?= htmlspecialchars($session['titre']) ?></h2>
<p>Du <?= $session['date_debut'] ?> au <?= $session['date_fin'] ?> - <?= htmlspecialchars($session['lieu']) ?></p>

<?php if (isset($_GET['msg'])) { ?>
    <div class="alert alert-info"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php } ?>

<a href="sessions.php" class="btn btn-secondary mb-3">Retour</a>
<a href="presences.php?session_id=<?= $session_id ?>" class="btn btn-primary mb-3">Enregistrer les présences</a>

<div class="card-table">
<table class="table align-middle">
    <thead><tr><th>Nom</th><th>Prénom</th><th>Email</th><th>Service</th><th>Poste</th><th>Action</th></tr></thead>
    <tbody>
    <?php foreach ($participants as $p) { ?>
    <tr>
        <td><?= htmlspecialchars($p['nom']) ?></td>
        <td><?= htmlspecialchars($p['prenom']) ?></td>
        <td><?= htmlspecialchars($p['email']) ?></td>
        <td><?= htmlspecialchars($p['service']) ?></td>
        <td><?= htmlspecialchars($p['poste']) ?></td>
        <td><a href="evaluation.php?inscription_id=<?= $p['inscription_id'] ?>" class="btn btn-sm btn-warning">Évaluer</a></td>
    </tr>
    <?php } ?>
    </tbody>
</table>
</div>
<?php require "../includes/footer.php"; ?>
