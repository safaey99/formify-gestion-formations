<?php
require_once "../config/connexion.php";
require_once "../includes/auth.php";
require_once "../includes/fonctions.php";
verifier_role('ADMINISTRATEUR');

// Demandes en attente de validation (les plus anciennes d'abord)
$en_attente = $pdo->query("SELECT * FROM demande_inscription
                           WHERE statut = 'EN_ATTENTE' ORDER BY date_demande, id")->fetchAll();

// Historique des demandes déjà traitées
$traitees = $pdo->query("SELECT d.*, a.prenom AS admin_prenom, a.nom AS admin_nom
                         FROM demande_inscription d
                         LEFT JOIN utilisateur a ON a.id = d.admin_id
                         WHERE d.statut <> 'EN_ATTENTE'
                         ORDER BY d.date_traitement DESC, d.id DESC
                         LIMIT 30")->fetchAll();

$titre_page = "Demandes de compte";
?>
<?php require "../includes/header.php"; ?>
<div class="page-head">
    <div>
        <h2>Demandes de compte</h2>
        <p>Un employé ne peut se connecter qu'après acceptation de sa demande par l'administrateur.</p>
    </div>
</div>

<?php if (isset($_GET['msg'])) { ?>
    <div class="alert <?= isset($_GET['ok']) && $_GET['ok'] == '0' ? 'alert-danger' : 'alert-success' ?>"><?= e($_GET['msg']) ?></div>
<?php } ?>

<div class="card-f">
    <div class="card-header-f">
        <h3>En attente <span class="pill pill-warning ms-2"><?= count($en_attente) ?></span></h3>
    </div>
    <?php if (count($en_attente) == 0) { ?>
        <div class="empty-state"><i class="bi bi-inbox"></i>Aucune demande en attente.</div>
    <?php } else { foreach ($en_attente as $d) { ?>
        <div class="demande">
            <span class="avatar"><?= e(initiales($d['prenom'], $d['nom'])) ?></span>
            <div class="demande-info">
                <strong><?= e($d['prenom'] . " " . $d['nom']) ?></strong>
                <div class="demande-meta">
                    <span><i class="bi bi-envelope me-1"></i><?= e($d['email']) ?></span>
                    <?php if ($d['telephone'] != "") { ?><span><i class="bi bi-telephone me-1"></i><?= e($d['telephone']) ?></span><?php } ?>
                    <?php if ($d['service'] != "") { ?><span><i class="bi bi-building me-1"></i><?= e($d['service']) ?></span><?php } ?>
                    <?php if ($d['poste'] != "") { ?><span><i class="bi bi-briefcase me-1"></i><?= e($d['poste']) ?></span><?php } ?>
                    <span><i class="bi bi-clock me-1"></i>Demandé le <?= fmt_date_heure($d['date_demande']) ?></span>
                </div>
            </div>
            <form method="post" action="demande_traiter.php" class="demande-actions">
                <?= csrf_champ() ?>
                <input type="hidden" name="id" value="<?= (int) $d['id'] ?>">
                <button type="submit" name="action" value="accepter" class="btn btn-sm btn-primary"
                        onclick="return confirm('Accepter cette demande et créer le compte de <?= e(addslashes($d['prenom'] . ' ' . $d['nom'])) ?> ?');">
                    <i class="bi bi-check-lg me-1"></i>Accepter</button>
                <button type="submit" name="action" value="refuser" class="btn btn-sm btn-danger"
                        onclick="return confirm('Refuser cette demande ?');">
                    <i class="bi bi-x-lg me-1"></i>Refuser</button>
            </form>
        </div>
    <?php } } ?>
</div>

<h4 class="section-title">Historique</h4>
<?php if (count($traitees) == 0) { ?>
    <p class="text-muted-f">Aucune demande traitée pour le moment.</p>
<?php } else { ?>
<div class="card-table">
    <table class="table align-middle">
        <thead><tr><th>Employé</th><th>Email</th><th>Service</th><th>Demandée le</th><th>Décision</th><th>Traitée le</th><th>Par</th></tr></thead>
        <tbody>
        <?php foreach ($traitees as $d) { ?>
            <tr>
                <td><strong><?= e($d['prenom'] . " " . $d['nom']) ?></strong></td>
                <td><?= e($d['email']) ?></td>
                <td><?= e($d['service']) ?></td>
                <td><?= fmt_date_heure($d['date_demande']) ?></td>
                <td><?= badge_demande($d['statut']) ?></td>
                <td><?= fmt_date_heure($d['date_traitement']) ?></td>
                <td><?= $d['admin_nom'] ? e($d['admin_prenom'] . " " . $d['admin_nom']) : "—" ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>
<?php } ?>
<?php require "../includes/footer.php"; ?>
