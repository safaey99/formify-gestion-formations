<?php
require_once "../config/connexion.php";
require_once "../includes/auth.php";
verifier_role('ADMINISTRATEUR');

$domaines = ['INFORMATIQUE', 'MANAGEMENT', 'MARKETING', 'COMMUNICATION', 'SECURITE'];
$niveaux = ['Débutant', 'Intermédiaire', 'Avancé'];
$types = ['INTERNE', 'EXTERNE'];

$erreur = "";
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Valeurs par défaut (ajout)
$f = ['titre' => '', 'description' => '', 'domaine' => 'INFORMATIQUE',
      'duree' => '', 'niveau' => 'Débutant', 'type' => 'INTERNE'];

// Modification : on charge la formation
if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM formation WHERE id = ?");
    $stmt->execute([$id]);
    $f = $stmt->fetch();
    if (!$f) {
        die("Formation introuvable.");
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $f['titre'] = trim($_POST['titre']);
    $f['description'] = trim($_POST['description']);
    $f['domaine'] = $_POST['domaine'];
    $f['duree'] = trim($_POST['duree']);
    $f['niveau'] = $_POST['niveau'];
    $f['type'] = $_POST['type'];

    if ($f['titre'] == "") {
        $erreur = "Le titre est obligatoire.";
    } elseif (!is_numeric($f['duree']) || $f['duree'] < 1) {
        $erreur = "La durée doit être un nombre d'heures supérieur à 0.";
    } elseif ($id == 0) {
        $stmt = $pdo->prepare("INSERT INTO formation (titre, description, domaine, duree, niveau, type, admin_id)
                               VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$f['titre'], $f['description'], $f['domaine'], $f['duree'],
                        $f['niveau'], $f['type'], $_SESSION['user_id']]);
        header("Location: formations.php?msg=Formation ajoutée");
        exit;
    } else {
        $stmt = $pdo->prepare("UPDATE formation SET titre=?, description=?, domaine=?, duree=?, niveau=?, type=? WHERE id=?");
        $stmt->execute([$f['titre'], $f['description'], $f['domaine'], $f['duree'],
                        $f['niveau'], $f['type'], $id]);
        header("Location: formations.php?msg=Formation modifiée");
        exit;
    }
}
?>
<?php $titre_page = "Formation"; ?>
<?php require_once "../includes/fonctions.php"; ?>
<?php require "../includes/header.php"; ?>
<h2><?= $id > 0 ? "Modifier" : "Ajouter" ?> une formation</h2>

<?php if ($erreur != "") { ?>
    <div class="alert alert-danger"><?= $erreur ?></div>
<?php } ?>

<form method="post" class="form-card col-md-8 col-lg-6">
    <div class="mb-2"><label>Titre *</label>
        <input type="text" name="titre" class="form-control" value="<?= htmlspecialchars($f['titre']) ?>" required></div>
    <div class="mb-2"><label>Description</label>
        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($f['description']) ?></textarea></div>
    <div class="mb-2"><label>Domaine</label>
        <select name="domaine" class="form-select">
            <?php foreach ($domaines as $d) { ?>
                <option value="<?= $d ?>" <?= $f['domaine'] == $d ? "selected" : "" ?>><?= $d ?></option>
            <?php } ?>
        </select></div>
    <div class="mb-2"><label>Durée (en heures) *</label>
        <input type="number" name="duree" min="1" class="form-control" value="<?= htmlspecialchars($f['duree']) ?>" required></div>
    <div class="mb-2"><label>Niveau</label>
        <select name="niveau" class="form-select">
            <?php foreach ($niveaux as $n) { ?>
                <option value="<?= $n ?>" <?= $f['niveau'] == $n ? "selected" : "" ?>><?= $n ?></option>
            <?php } ?>
        </select></div>
    <div class="mb-3"><label>Type</label>
        <select name="type" class="form-select">
            <?php foreach ($types as $t) { ?>
                <option value="<?= $t ?>" <?= $f['type'] == $t ? "selected" : "" ?>><?= $t ?></option>
            <?php } ?>
        </select></div>
    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="formations.php" class="btn btn-secondary">Annuler</a>
</form>
<?php require "../includes/footer.php"; ?>
