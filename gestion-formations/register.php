<?php
require_once "config/connexion.php";
require_once "includes/auth.php";
require_once "includes/fonctions.php";

// Déjà connecté : inutile de demander un compte
if (isset($_SESSION['user_id'])) {
    rediriger_selon_role();
}

$erreur = "";
$envoye = false;
$v = ['nom' => '', 'prenom' => '', 'email' => '', 'telephone' => '', 'service' => '', 'poste' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($v as $champ => $_) {
        $v[$champ] = trim($_POST[$champ] ?? '');
    }
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';

    // Longueurs maximales (identiques à la base de données)
    $limites = ['nom' => 100, 'prenom' => 100, 'email' => 150, 'telephone' => 20, 'service' => 100, 'poste' => 100];
    $trop_long = false;
    foreach ($limites as $champ => $max) {
        if (mb_strlen($v[$champ]) > $max) {
            $trop_long = true;
        }
    }

    if ($v['nom'] == "" || $v['prenom'] == "" || $v['email'] == "" || $mot_de_passe == "") {
        $erreur = "Veuillez remplir les champs obligatoires.";
    } elseif ($trop_long) {
        $erreur = "Un des champs est trop long.";
    } elseif (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) {
        $erreur = "L'adresse email n'est pas valide.";
    } elseif (strlen($mot_de_passe) < 6) {
        $erreur = "Le mot de passe doit contenir au moins 6 caractères.";
    } elseif ($mot_de_passe !== $confirmation) {
        $erreur = "Les deux mots de passe ne sont pas identiques.";
    } else {
        // L'email ne doit pas déjà avoir un compte...
        $stmt = $pdo->prepare("SELECT id FROM utilisateur WHERE email = ?");
        $stmt->execute([$v['email']]);
        $compte_existe = $stmt->fetch();

        // ... ni une demande déjà en attente
        $stmt = $pdo->prepare("SELECT id FROM demande_inscription WHERE email = ? AND statut = 'EN_ATTENTE'");
        $stmt->execute([$v['email']]);
        $demande_existe = $stmt->fetch();

        if ($compte_existe) {
            $erreur = "Cet email est déjà utilisé.";
        } elseif ($demande_existe) {
            $erreur = "Une demande est déjà en attente de validation pour cet email.";
        } else {
            // Aucun compte n'est créé ici : on enregistre seulement une DEMANDE (statut EN_ATTENTE).
            // Le compte (rôle EMPLOYE) sera créé quand l'administrateur acceptera la demande.
            $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO demande_inscription (nom, prenom, email, mot_de_passe, telephone, service, poste)
                                   VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$v['nom'], $v['prenom'], $v['email'], $hash,
                            $v['telephone'], $v['service'], $v['poste']]);
            $envoye = true;
        }
    }
}

$layout_auth = true;
$titre_page = "Demande de compte";
?>
<?php require "includes/header.php"; ?>
<div class="auth-card">
<?php if ($envoye) { ?>
    <div class="auth-success">
        <div class="big"><i class="bi bi-send-check"></i></div>
        <h1>Demande envoyée</h1>
        <p class="sub">Merci <?= e($v['prenom']) ?> ! Votre demande de compte a été transmise à l'administrateur RH.
            Vous pourrez vous connecter dès qu'elle aura été acceptée.</p>
        <a href="login.php" class="btn btn-primary">Retour à la connexion</a>
    </div>
<?php } else { ?>
    <h1>Demander un compte</h1>
    <p class="sub">Remplissez le formulaire : l'administrateur validera votre inscription.</p>

    <div class="auth-steps">
        <i class="bi bi-info-circle"></i>
        <span>Votre compte sera créé uniquement après acceptation de votre demande par l'administrateur.</span>
    </div>

    <?php if ($erreur != "") { ?>
        <div class="alert alert-danger"><?= e($erreur) ?></div>
    <?php } ?>

    <form method="post">
        <div class="row g-3">
            <div class="col-sm-6"><label for="nom">Nom *</label>
                <input type="text" id="nom" name="nom" class="form-control" maxlength="100" value="<?= e($v['nom']) ?>" required></div>
            <div class="col-sm-6"><label for="prenom">Prénom *</label>
                <input type="text" id="prenom" name="prenom" class="form-control" maxlength="100" value="<?= e($v['prenom']) ?>" required></div>
            <div class="col-12"><label for="email">Email *</label>
                <input type="email" id="email" name="email" class="form-control" maxlength="150" value="<?= e($v['email']) ?>" required></div>
            <div class="col-sm-6"><label for="mdp">Mot de passe *</label>
                <input type="password" id="mdp" name="mot_de_passe" class="form-control" minlength="6" required></div>
            <div class="col-sm-6"><label for="confirmation">Confirmer le mot de passe *</label>
                <input type="password" id="confirmation" name="confirmation" class="form-control" minlength="6" required></div>
            <div class="col-12"><label for="telephone">Téléphone</label>
                <input type="text" id="telephone" name="telephone" class="form-control" maxlength="20" value="<?= e($v['telephone']) ?>"></div>
            <div class="col-sm-6"><label for="service">Service</label>
                <input type="text" id="service" name="service" class="form-control" maxlength="100" value="<?= e($v['service']) ?>"></div>
            <div class="col-sm-6"><label for="poste">Poste</label>
                <input type="text" id="poste" name="poste" class="form-control" maxlength="100" value="<?= e($v['poste']) ?>"></div>
        </div>
        <button type="submit" class="btn btn-primary mt-4">Envoyer ma demande</button>
    </form>
<?php } ?>
</div>
<?php if (!$envoye) { ?>
<p class="auth-foot">Déjà un compte ? <a href="login.php">Se connecter</a></p>
<?php } ?>
<?php require "includes/footer.php"; ?>
