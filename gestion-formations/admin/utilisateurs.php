<?php
require_once "../config/connexion.php";
require_once "../includes/auth.php";
verifier_role('ADMINISTRATEUR');

$utilisateurs = $pdo->query("SELECT * FROM utilisateur ORDER BY nom, prenom")->fetchAll();
?>
<?php $titre_page = "Gestion des utilisateurs"; ?>
<?php require_once "../includes/fonctions.php"; ?>
<?php require "../includes/header.php"; ?>
<h2>Gestion des utilisateurs</h2>

<?php if (isset($_GET['msg'])) { ?>
    <div class="alert alert-info"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php } ?>

<a href="utilisateur_form.php" class="btn btn-primary mb-3">Ajouter un utilisateur</a>
<a href="index.php" class="btn btn-secondary mb-3">Retour</a>

<div class="card-table">
<table class="table align-middle">
    <thead><tr>
        <th>Utilisateur</th><th>Téléphone</th>
        <th>Service</th><th>Poste</th><th>Rôle</th><th>Actions</th>
    </tr></thead>
    <tbody>
    <?php foreach ($utilisateurs as $u) { ?>
    <tr>
        <td><div class="d-flex align-items-center gap-2">
            <span class="avatar"><?= e(initiales($u['prenom'], $u['nom'])) ?></span>
            <span><strong><?= htmlspecialchars($u['prenom'] . " " . $u['nom']) ?></strong>
                <div class="small text-muted-f"><?= htmlspecialchars($u['email']) ?></div></span></div></td>
        <td><?= htmlspecialchars($u['telephone']) ?></td>
        <td><?= htmlspecialchars($u['service']) ?></td>
        <td><?= htmlspecialchars($u['poste']) ?></td>
        <td><?= badge_role($u['role']) ?></td>
        <td>
            <a href="utilisateur_form.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-warning">Modifier</a>
            <a href="utilisateur_supprimer.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-danger"
               onclick="return confirm('Supprimer cet utilisateur ?');">Supprimer</a>
        </td>
    </tr>
    <?php } ?>
    </tbody>
</table>
</div>
<?php require "../includes/footer.php"; ?>
