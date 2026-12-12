<?php
require_once "../config/connexion.php";
require_once "../includes/auth.php";
verifier_role('FORMATEUR');

$erreur = "";
$inscription_id = isset($_GET['inscription_id']) ? (int) $_GET['inscription_id'] : 0;

// L'inscription doit appartenir à une session du formateur connecté
$stmt = $pdo->prepare("SELECT i.id, i.session_id, u.nom, u.prenom, f.titre
                       FROM inscription i
                       JOIN session s ON s.id = i.session_id
                       JOIN utilisateur u ON u.id = i.employe_id
                       JOIN formation f ON f.id = s.formation_id
                       WHERE i.id = ? AND s.formateur_id = ?");
$stmt->execute([$inscription_id, $_SESSION['user_id']]);
$inscription = $stmt->fetch();
if (!$inscription) {
    die("Participant introuvable.");
}

// Évaluation déjà saisie ?
$stmt = $pdo->prepare("SELECT * FROM evaluation WHERE inscription_id = ?");
$stmt->execute([$inscription_id]);
$evaluation = $stmt->fetch();

$note = $evaluation ? $evaluation['note'] : "";
$commentaire = $evaluation ? $evaluation['commentaire'] : "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $note = trim($_POST['note']);
    $commentaire = trim($_POST['commentaire']);

    if (!is_numeric($note) || $note < 0 || $note > 20) {
        $erreur = "La note doit être un nombre entre 0 et 20.";
    } else {
        if ($evaluation) {
            $stmt = $pdo->prepare("UPDATE evaluation SET note = ?, commentaire = ? WHERE id = ?");
            $stmt->execute([$note, $commentaire, $evaluation['id']]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO evaluation (note, commentaire, inscription_id, formateur_id) VALUES (?, ?, ?, ?)");
            $stmt->execute([$note, $commentaire, $inscription_id, $_SESSION['user_id']]);
        }
        header("Location: participants.php?session_id=" . $inscription['session_id'] . "&msg=Évaluation enregistrée");
        exit;
    }
}
?>
<?php $titre_page = "Évaluer un participant"; ?>
<?php require_once "../includes/fonctions.php"; ?>
<?php require "../includes/header.php"; ?>
<h2>Évaluer un participant</h2>
<p><?= htmlspecialchars($inscription['prenom'] . " " . $inscription['nom']) ?> - <?= htmlspecialchars($inscription['titre']) ?></p>

<?php if ($erreur != "") { ?>
    <div class="alert alert-danger"><?= $erreur ?></div>
<?php } ?>

<form method="post" class="form-card col-md-8 col-lg-6">
    <div class="mb-2"><label>Note (sur 20)</label>
        <input type="text" name="note" class="form-control" value="<?= htmlspecialchars($note) ?>" required></div>
    <div class="mb-3"><label>Commentaire</label>
        <textarea name="commentaire" class="form-control" rows="3"><?= htmlspecialchars($commentaire) ?></textarea></div>
    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="participants.php?session_id=<?= $inscription['session_id'] ?>" class="btn btn-secondary">Annuler</a>
</form>
<?php require "../includes/footer.php"; ?>
