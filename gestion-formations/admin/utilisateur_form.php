<?php
require_once "../config/connexion.php";
require_once "../includes/auth.php";
verifier_role('ADMINISTRATEUR');

$erreur = "";
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Valeurs par défaut du formulaire (ajout)
$u = ['nom' => '', 'prenom' => '', 'email' => '', 'telephone' => '',
      'service' => '', 'poste' => '', 'role' => 'EMPLOYE'];

// Modification : on charge l'utilisateur
if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE id = ?");
    $stmt->execute([$id]);
    $u = $stmt->fetch();
    if (!$u) {
        die("Utilisateur introuvable.");
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u['nom'] = trim($_POST['nom']);
    $u['prenom'] = trim($_POST['prenom']);
    $u['email'] = trim($_POST['email']);
    $u['telephone'] = trim($_POST['telephone']);
    $u['service'] = trim($_POST['service']);
    $u['poste'] = trim($_POST['poste']);
    $u['role'] = $_POST['role'];
    $mot_de_passe = $_POST['mot_de_passe'];

    $roles_valides = ['ADMINISTRATEUR', 'FORMATEUR', 'EMPLOYE'];

    if ($u['nom'] == "" || $u['prenom'] == "" || $u['email'] == "") {
        $erreur = "Nom, prénom et email sont obligatoires.";
    } elseif (!in_array($u['role'], $roles_valides)) {
        $erreur = "Rôle invalide.";
    } elseif ($id == 0 && strlen($mot_de_passe) < 6) {
        $erreur = "Le mot de passe doit contenir au moins 6 caractères.";
    } elseif ($id > 0 && $mot_de_passe != "" && strlen($mot_de_passe) < 6) {
        $erreur = "Le mot de passe doit contenir au moins 6 caractères.";
    } elseif ($id == $_SESSION['user_id'] && $u['role'] != 'ADMINISTRATEUR') {
        $erreur = "Vous ne pouvez pas changer votre propre rôle.";
    } else {
        // L'email doit être unique (en ignorant l'utilisateur modifié)
        $stmt = $pdo->prepare("SELECT id FROM utilisateur WHERE email = ? AND id <> ?");
        $stmt->execute([$u['email'], $id]);

        if ($stmt->fetch()) {
            $erreur = "Cet email est déjà utilisé.";
        } elseif ($id == 0) {
            $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, telephone, service, poste, role)
                                   VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$u['nom'], $u['prenom'], $u['email'], $hash,
                            $u['telephone'], $u['service'], $u['poste'], $u['role']]);
            header("Location: utilisateurs.php?msg=Utilisateur ajouté");
            exit;
        } else {
            $stmt = $pdo->prepare("UPDATE utilisateur SET nom=?, prenom=?, email=?, telephone=?, service=?, poste=?, role=? WHERE id=?");
            $stmt->execute([$u['nom'], $u['prenom'], $u['email'],
                            $u['telephone'], $u['service'], $u['poste'], $u['role'], $id]);
            // Nouveau mot de passe seulement s'il est rempli
            if ($mot_de_passe != "") {
                $stmt = $pdo->prepare("UPDATE utilisateur SET mot_de_passe=? WHERE id=?");
                $stmt->execute([password_hash($mot_de_passe, PASSWORD_DEFAULT), $id]);
            }
            header("Location: utilisateurs.php?msg=Utilisateur modifié");
            exit;
        }
    }
}
?>
<?php $titre_page = "Utilisateur"; ?>
<?php require_once "../includes/fonctions.php"; ?>
<?php require "../includes/header.php"; ?>
<h2><?= $id > 0 ? "Modifier" : "Ajouter" ?> un utilisateur</h2>

<?php if ($erreur != "") { ?>
    <div class="alert alert-danger"><?= $erreur ?></div>
<?php } ?>

<form method="post" class="form-card col-md-8 col-lg-6">
    <div class="mb-2"><label>Nom *</label>
        <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($u['nom']) ?>" required></div>
    <div class="mb-2"><label>Prénom *</label>
        <input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($u['prenom']) ?>" required></div>
    <div class="mb-2"><label>Email *</label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($u['email']) ?>" required></div>
    <div class="mb-2"><label>Mot de passe <?= $id > 0 ? "(laisser vide pour ne pas changer)" : "*" ?></label>
        <input type="password" name="mot_de_passe" class="form-control" <?= $id == 0 ? "required" : "" ?>></div>
    <div class="mb-2"><label>Téléphone</label>
        <input type="text" name="telephone" class="form-control" value="<?= htmlspecialchars($u['telephone']) ?>"></div>
    <div class="mb-2"><label>Service</label>
        <input type="text" name="service" class="form-control" value="<?= htmlspecialchars($u['service']) ?>"></div>
    <div class="mb-2"><label>Poste</label>
        <input type="text" name="poste" class="form-control" value="<?= htmlspecialchars($u['poste']) ?>"></div>
    <div class="mb-3"><label>Rôle</label>
        <select name="role" class="form-select">
            <?php foreach (['ADMINISTRATEUR', 'FORMATEUR', 'EMPLOYE'] as $r) { ?>
                <option value="<?= $r ?>" <?= $u['role'] == $r ? "selected" : "" ?>><?= $r ?></option>
            <?php } ?>
        </select></div>
    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="utilisateurs.php" class="btn btn-secondary">Annuler</a>
</form>
<?php require "../includes/footer.php"; ?>
