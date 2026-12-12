<?php
require_once "../config/connexion.php";
require_once "../includes/auth.php";
verifier_role('FORMATEUR');

$erreur = "";
$succes = "";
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
$stmt = $pdo->prepare("SELECT i.id AS inscription_id, u.nom, u.prenom
                       FROM inscription i
                       JOIN utilisateur u ON u.id = i.employe_id
                       WHERE i.session_id = ? AND i.statut = 'CONFIRMEE'
                       ORDER BY u.nom, u.prenom");
$stmt->execute([$session_id]);
$participants = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['date'];

    if ($date < $session['date_debut'] || $date > $session['date_fin']) {
        $erreur = "La date doit être comprise entre le début et la fin de la session.";
    } else {
        foreach ($participants as $p) {
            $statut = $_POST['statut'][$p['inscription_id']];

            // Y a-t-il déjà une présence pour ce participant à cette date ?
            $stmt = $pdo->prepare("SELECT id FROM presence WHERE inscription_id = ? AND date_presence = ?");
            $stmt->execute([$p['inscription_id'], $date]);

            if ($stmt->fetch()) {
                $stmt = $pdo->prepare("UPDATE presence SET statut = ? WHERE inscription_id = ? AND date_presence = ?");
                $stmt->execute([$statut, $p['inscription_id'], $date]);
            } else {
                $stmt = $pdo->prepare("INSERT INTO presence (date_presence, statut, inscription_id) VALUES (?, ?, ?)");
                $stmt->execute([$date, $statut, $p['inscription_id']]);
            }
        }
        $succes = "Présences enregistrées pour le " . $date . ".";
    }
}
?>
<?php $titre_page = "Présences"; ?>
<?php require_once "../includes/fonctions.php"; ?>
<?php require "../includes/header.php"; ?>
<h2>Présences : <?= htmlspecialchars($session['titre']) ?></h2>
<p>Session du <?= $session['date_debut'] ?> au <?= $session['date_fin'] ?></p>

<?php if ($erreur != "") { ?>
    <div class="alert alert-danger"><?= $erreur ?></div>
<?php } ?>
<?php if ($succes != "") { ?>
    <div class="alert alert-success"><?= $succes ?></div>
<?php } ?>

<a href="participants.php?session_id=<?= $session_id ?>" class="btn btn-secondary mb-3">Retour</a>

<form method="post">
    <div class="mb-3">
        <label>Date</label>
        <input type="date" name="date" value="<?= $session['date_debut'] ?>" required>
    </div>
    <div class="card-table">
<table class="table align-middle">
    <thead><tr><th>Participant</th><th>Statut</th></tr></thead>
    <tbody>
        <?php foreach ($participants as $p) { ?>
        <tr>
            <td><?= htmlspecialchars($p['prenom'] . " " . $p['nom']) ?></td>
            <td>
                <select name="statut[<?= $p['inscription_id'] ?>]" class="form-select">
                    <option value="PRESENT">PRESENT</option>
                    <option value="ABSENT">ABSENT</option>
                    <option value="EXCUSE">EXCUSE</option>
                </select>
            </td>
        </tr>
        <?php } ?>
        </tbody>
</table>
</div>
    <button type="submit" class="btn btn-primary">Enregistrer</button>
</form>
<?php require "../includes/footer.php"; ?>
