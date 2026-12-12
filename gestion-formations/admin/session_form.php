<?php
require_once "../config/connexion.php";
require_once "../includes/auth.php";
require_once "../includes/fonctions.php";
verifier_role('ADMINISTRATEUR');

$erreur = "";
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Listes pour les menus déroulants
$formations = $pdo->query("SELECT id, titre FROM formation ORDER BY titre")->fetchAll();
$formateurs = $pdo->query("SELECT id, nom, prenom FROM utilisateur WHERE role = 'FORMATEUR' ORDER BY nom")->fetchAll();

// Valeurs par défaut (ajout)
$s = ['formation_id' => '', 'formateur_id' => '', 'date_debut' => '',
      'date_fin' => '', 'lieu' => '', 'nombre_places' => ''];

// Modification : on charge la session
if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM session WHERE id = ?");
    $stmt->execute([$id]);
    $s = $stmt->fetch();
    if (!$s) {
        die("Session introuvable.");
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $s['formation_id'] = (int) $_POST['formation_id'];
    $s['formateur_id'] = (int) $_POST['formateur_id'];
    $s['date_debut'] = $_POST['date_debut'];
    $s['date_fin'] = $_POST['date_fin'];
    $s['lieu'] = trim($_POST['lieu']);
    $s['nombre_places'] = trim($_POST['nombre_places']);

    // La formation et le formateur choisis doivent exister
    $formation_ok = false;
    foreach ($formations as $f) {
        if ($f['id'] == $s['formation_id']) {
            $formation_ok = true;
        }
    }
    $formateur_ok = false;
    foreach ($formateurs as $fo) {
        if ($fo['id'] == $s['formateur_id']) {
            $formateur_ok = true;
        }
    }

    // Nombre d'inscrits confirmés (utile pour ne pas descendre sous ce nombre)
    $inscrits = 0;
    if ($id > 0) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM inscription WHERE session_id = ? AND statut = 'CONFIRMEE'");
        $stmt->execute([$id]);
        $inscrits = $stmt->fetchColumn();
    }

    if (!$formation_ok) {
        $erreur = "Formation invalide.";
    } elseif (!$formateur_ok) {
        $erreur = "Formateur invalide.";
    } elseif (!date_valide($s['date_debut']) || !date_valide($s['date_fin'])) {
        $erreur = "Les dates sont invalides.";
    } elseif ($s['date_fin'] < $s['date_debut']) {
        $erreur = "La date de fin doit être après la date de début.";
    } elseif ($s['lieu'] == "") {
        $erreur = "Le lieu est obligatoire.";
    } elseif (!ctype_digit($s['nombre_places']) || $s['nombre_places'] < 1) {
        $erreur = "Le nombre de places doit être supérieur à 0.";
    } elseif ($s['nombre_places'] < $inscrits) {
        $erreur = "Il y a déjà $inscrits inscrits : le nombre de places ne peut pas être plus petit.";
    } elseif ($id == 0) {
        $stmt = $pdo->prepare("INSERT INTO session (date_debut, date_fin, lieu, nombre_places, formation_id, formateur_id)
                               VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$s['date_debut'], $s['date_fin'], $s['lieu'], $s['nombre_places'],
                        $s['formation_id'], $s['formateur_id']]);
        header("Location: sessions.php?msg=Session planifiée");
        exit;
    } else {
        $stmt = $pdo->prepare("UPDATE session SET date_debut=?, date_fin=?, lieu=?, nombre_places=?, formation_id=?, formateur_id=? WHERE id=?");
        $stmt->execute([$s['date_debut'], $s['date_fin'], $s['lieu'], $s['nombre_places'],
                        $s['formation_id'], $s['formateur_id'], $id]);
        header("Location: sessions.php?msg=Session modifiée");
        exit;
    }
}
?>
<?php $titre_page = "Session"; ?>
<?php require "../includes/header.php"; ?>
<h2><?= $id > 0 ? "Modifier" : "Planifier" ?> une session</h2>

<?php if ($erreur != "") { ?>
    <div class="alert alert-danger"><?= $erreur ?></div>
<?php } ?>

<form method="post" class="form-card col-md-8 col-lg-6">
    <div class="mb-2"><label>Formation</label>
        <select name="formation_id" class="form-select" required>
            <?php foreach ($formations as $f) { ?>
                <option value="<?= $f['id'] ?>" <?= $s['formation_id'] == $f['id'] ? "selected" : "" ?>>
                    <?= htmlspecialchars($f['titre']) ?></option>
            <?php } ?>
        </select></div>
    <div class="mb-2"><label>Formateur</label>
        <select name="formateur_id" class="form-select" required>
            <?php foreach ($formateurs as $fo) { ?>
                <option value="<?= $fo['id'] ?>" <?= $s['formateur_id'] == $fo['id'] ? "selected" : "" ?>>
                    <?= htmlspecialchars($fo['prenom'] . " " . $fo['nom']) ?></option>
            <?php } ?>
        </select></div>
    <div class="mb-2"><label>Date de début</label>
        <input type="date" name="date_debut" class="form-control" value="<?= htmlspecialchars($s['date_debut']) ?>" required></div>
    <div class="mb-2"><label>Date de fin</label>
        <input type="date" name="date_fin" class="form-control" value="<?= htmlspecialchars($s['date_fin']) ?>" required></div>
    <div class="mb-2"><label>Lieu</label>
        <input type="text" name="lieu" class="form-control" value="<?= htmlspecialchars($s['lieu']) ?>" required></div>
    <div class="mb-3"><label>Nombre de places</label>
        <input type="number" name="nombre_places" min="1" class="form-control" value="<?= htmlspecialchars($s['nombre_places']) ?>" required></div>
    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="sessions.php" class="btn btn-secondary">Annuler</a>
</form>
<?php require "../includes/footer.php"; ?>
