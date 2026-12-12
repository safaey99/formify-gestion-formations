<?php
require_once "config/connexion.php";
require_once "includes/auth.php";

$erreur = "";
$info = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $mot_de_passe = $_POST['mot_de_passe'];

    $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE email = ?");
    $stmt->execute([$email]);
    $utilisateur = $stmt->fetch();

    if ($utilisateur && password_verify($mot_de_passe, $utilisateur['mot_de_passe'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $utilisateur['id'];
        $_SESSION['nom'] = $utilisateur['nom'];
        $_SESSION['prenom'] = $utilisateur['prenom'];
        $_SESSION['role'] = $utilisateur['role'];
        rediriger_selon_role();
    } else {
        $erreur = "Email ou mot de passe incorrect.";

        // Pas encore de compte : la demande est peut-être en attente de validation ou refusée.
        // (On ne révèle son état que si le mot de passe saisi est le bon.)
        try {
            $stmt = $pdo->prepare("SELECT statut, mot_de_passe FROM demande_inscription
                                   WHERE email = ? ORDER BY date_demande DESC, id DESC LIMIT 1");
            $stmt->execute([$email]);
            $demande = $stmt->fetch();
            if (!$utilisateur && $demande && password_verify($mot_de_passe, $demande['mot_de_passe'])) {
                if ($demande['statut'] === 'EN_ATTENTE') {
                    $erreur = "";
                    $info = "Votre demande de compte est en attente de validation par l'administrateur.";
                } elseif ($demande['statut'] === 'REFUSEE') {
                    $erreur = "Votre demande de compte a été refusée par l'administrateur.";
                }
            }
        } catch (PDOException $e) {
            // Table des demandes absente (migration non appliquée) : on garde le message par défaut
        }
    }
}

$layout_auth = true;
$titre_page = "Connexion";
?>
<?php require "includes/header.php"; ?>
<div class="auth-card">
    <h1>Bon retour 👋</h1>
    <p class="sub">Connectez-vous pour accéder à vos formations.</p>

    <?php if ($erreur != "") { ?>
        <div class="alert alert-danger"><?= e($erreur) ?></div>
    <?php } ?>
    <?php if ($info != "") { ?>
        <div class="alert alert-warning"><i class="bi bi-hourglass-split me-1"></i><?= e($info) ?></div>
    <?php } ?>
    <?php if (isset($_GET['demande'])) { ?>
        <div class="alert alert-info">Demande envoyée. Vous pourrez vous connecter dès que l'administrateur l'aura acceptée.</div>
    <?php } ?>

    <form method="post">
        <div class="mb-3">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" class="form-control" placeholder="prenom.nom@entreprise.com"
                   value="<?= e($_POST['email'] ?? '') ?>" required autofocus>
        </div>
        <div class="mb-4">
            <label for="mdp">Mot de passe</label>
            <input type="password" id="mdp" name="mot_de_passe" class="form-control" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn btn-primary">Se connecter</button>
    </form>
</div>
<p class="auth-foot">Pas encore de compte ? <a href="register.php">Demander la création d'un compte</a></p>
<?php require "includes/footer.php"; ?>
