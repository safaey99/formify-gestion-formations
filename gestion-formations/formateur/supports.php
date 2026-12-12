<?php
require_once "../config/connexion.php";
require_once "../includes/auth.php";
verifier_role('FORMATEUR');

$erreur = "";
$id_formateur = $_SESSION['user_id'];

// Les formations dans lesquelles ce formateur anime au moins une session
$stmt = $pdo->prepare("SELECT DISTINCT f.id, f.titre FROM formation f
                       JOIN session s ON s.formation_id = f.id
                       WHERE s.formateur_id = ? ORDER BY f.titre");
$stmt->execute([$id_formateur]);
$mes_formations = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formation_id = (int) $_POST['formation_id'];
    $titre = trim($_POST['titre']);

    if ($titre == "") {
        $erreur = "Le titre est obligatoire.";
    } elseif (!isset($_FILES['fichier']) || $_FILES['fichier']['error'] !== UPLOAD_ERR_OK) {
        $erreur = "Veuillez choisir un fichier valide.";
    } else {
        $extension = strtolower(pathinfo($_FILES['fichier']['name'], PATHINFO_EXTENSION));

        // Seuls ces types de fichiers sont acceptés
        if (!in_array($extension, ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'zip'])) {
            $erreur = "Type de fichier refusé (pdf, doc, ppt, xls ou zip).";
        } else {
            $nom = time() . "." . $extension;
            move_uploaded_file($_FILES['fichier']['tmp_name'], "../uploads/supports/" . $nom);

            $stmt = $pdo->prepare("INSERT INTO support_formation (titre, chemin_fichier, formation_id) VALUES (?, ?, ?)");
            $stmt->execute([$titre, "uploads/supports/" . $nom, $formation_id]);
            header("Location: supports.php?msg=Support ajouté");
            exit;
        }
    }
}

// Les supports des formations du formateur
$stmt = $pdo->prepare("SELECT sp.*, f.titre AS formation FROM support_formation sp
                       JOIN formation f ON f.id = sp.formation_id
                       WHERE sp.formation_id IN (SELECT formation_id FROM session WHERE formateur_id = ?)
                       ORDER BY f.titre, sp.titre");
$stmt->execute([$id_formateur]);
$supports = $stmt->fetchAll();
?>
<?php $titre_page = "Supports de formation"; ?>
<?php require_once "../includes/fonctions.php"; ?>
<?php require "../includes/header.php"; ?>
<h2>Supports de formation</h2>

<?php if (isset($_GET['msg'])) { ?>
    <div class="alert alert-info"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php } ?>
<?php if ($erreur != "") { ?>
    <div class="alert alert-danger"><?= $erreur ?></div>
<?php } ?>

<a href="index.php" class="btn btn-secondary mb-3">Retour</a>

<h4>Ajouter un support</h4>
<form method="post" enctype="multipart/form-data" class="form-card col-md-8 col-lg-6 mb-4">
    <div class="mb-2"><label>Formation</label>
        <select name="formation_id" class="form-select">
            <?php foreach ($mes_formations as $mf) { ?>
                <option value="<?= $mf['id'] ?>"><?= htmlspecialchars($mf['titre']) ?></option>
            <?php } ?>
        </select></div>
    <div class="mb-2"><label>Titre du support</label>
        <input type="text" name="titre" class="form-control" required></div>
    <div class="mb-2"><label>Fichier</label>
        <input type="file" name="fichier" class="form-control" required></div>
    <button type="submit" class="btn btn-primary">Envoyer</button>
</form>

<h4>Mes supports</h4>
<div class="card-table">
<table class="table align-middle">
    <thead><tr><th>Formation</th><th>Titre</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($supports as $sp) { ?>
    <tr>
        <td><?= htmlspecialchars($sp['formation']) ?></td>
        <td><?= htmlspecialchars($sp['titre']) ?></td>
        <td>
            <a href="../telecharger.php?id=<?= $sp['id'] ?>" class="btn btn-sm btn-success">Télécharger</a>
            <a href="support_supprimer.php?id=<?= $sp['id'] ?>" class="btn btn-sm btn-danger"
               onclick="return confirm('Supprimer ce support ?');">Supprimer</a>
        </td>
    </tr>
    <?php } ?>
    </tbody>
</table>
</div>
<?php require "../includes/footer.php"; ?>
