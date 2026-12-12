<?php
// En-tête commun : mise en page Formify (barre latérale + barre du haut)
// Les pages publiques (connexion, inscription) définissent $layout_auth = true avant de l'inclure.
require_once __DIR__ . "/../config/connexion.php";
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/fonctions.php";

$connecte = isset($_SESSION['user_id']);
$mode_auth = !empty($layout_auth) || !$connecte;
$page_courante = basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($titre_page) ? e($titre_page) . " · " : "" ?>Formify</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script>try { if (localStorage.getItem('formify-menu') === 'open') document.documentElement.classList.add('sb-open'); } catch (e) {}</script>
    <link href="<?= BASE_URL ?>/assets/css/formify.css" rel="stylesheet">
</head>
<?php if ($mode_auth) { ?>
<body class="auth-body">
<aside class="auth-visual">
    <a class="brand brand-auth" href="<?= BASE_URL ?>/index.php">
        <span class="brand-logo"><i class="bi bi-mortarboard-fill"></i></span>
        <span class="brand-name">Formify</span>
    </a>
    <div class="auth-visual-body">
        <h2 class="auth-tagline">Pilotez vos formations, <span>révélez le potentiel</span></h2>
        <video class="auth-video" autoplay muted loop playsinline preload="auto"
               poster="<?= BASE_URL ?>/assets/video/formify-intro.jpg" aria-hidden="true">
            <source src="<?= BASE_URL ?>/assets/video/formify-intro.mp4" type="video/mp4">
        </video>
    </div>
</aside>
<main class="auth-wrap">
<?php
    return;
}

// ---------- Mise en page de l'application connectée ----------
$role = $_SESSION['role'];
$base = BASE_URL;

// Menus par rôle : clé => [libellé, icône, lien, pages qui activent l'entrée]
if ($role === 'ADMINISTRATEUR') {
    $dossier = "admin";
    $nb_demandes = nb_demandes_attente($pdo);
    $menu = [
        'index'        => ['Tableau de bord', 'bi-grid-1x2', "$base/admin/index.php", ['index.php']],
        'demandes'     => ['Demandes de compte', 'bi-person-check', "$base/admin/demandes.php", ['demandes.php']],
        'utilisateurs' => ['Utilisateurs', 'bi-people', "$base/admin/utilisateurs.php", ['utilisateurs.php', 'utilisateur_form.php']],
        'formations'   => ['Formations', 'bi-journal-bookmark', "$base/admin/formations.php", ['formations.php', 'formation_form.php']],
        'sessions'     => ['Sessions', 'bi-calendar-event', "$base/admin/sessions.php", ['sessions.php', 'session_form.php']],
        'inscriptions' => ['Inscriptions', 'bi-clipboard-check', "$base/admin/inscriptions.php", ['inscriptions.php']],
        'statistiques' => ['Statistiques', 'bi-bar-chart-line', "$base/admin/statistiques.php", ['statistiques.php']],
    ];
    $action_rapide = ['Ajouter une formation', 'bi-plus-lg', "$base/admin/formation_form.php"];
} elseif ($role === 'FORMATEUR') {
    $dossier = "formateur";
    $nb_demandes = 0;
    $menu = [
        'index'    => ['Tableau de bord', 'bi-grid-1x2', "$base/formateur/index.php", ['index.php']],
        'sessions' => ['Mes sessions', 'bi-calendar-event', "$base/formateur/sessions.php",
                       ['sessions.php', 'participants.php', 'presences.php', 'evaluation.php']],
        'supports' => ['Supports', 'bi-folder2-open', "$base/formateur/supports.php", ['supports.php']],
    ];
    $action_rapide = ['Mes sessions', 'bi-calendar-event', "$base/formateur/sessions.php"];
} else {
    $dossier = "employe";
    $nb_demandes = 0;
    $menu = [
        'index'      => ['Tableau de bord', 'bi-grid-1x2', "$base/employe/index.php", ['index.php']],
        'catalogue'  => ['Formations', 'bi-journal-bookmark', "$base/employe/catalogue.php", ['catalogue.php', 'formation_sessions.php']],
        'historique' => ['Mon historique', 'bi-clock-history', "$base/employe/historique.php", ['historique.php']],
        'supports'   => ['Supports', 'bi-folder2-open', "$base/employe/supports.php", ['supports.php']],
    ];
    $action_rapide = ['Voir les formations', 'bi-journal-bookmark', "$base/employe/catalogue.php"];
}

$libelles_roles = ['ADMINISTRATEUR' => 'Administrateur RH', 'FORMATEUR' => 'Formateur', 'EMPLOYE' => 'Employé'];
?>
<body>
<div class="app">
    <aside class="sidebar" id="sidebar">
        <a class="brand" id="sidebar-brand" href="<?= BASE_URL ?>/index.php" title="Afficher / masquer le menu">
            <span class="brand-logo"><i class="bi bi-mortarboard-fill"></i></span>
            <span class="brand-name">Formify</span>
        </a>
        <div class="nav-label">Navigation</div>
        <nav class="nav flex-column side-nav">
            <?php foreach ($menu as $cle => $m) {
                $actif = in_array($page_courante, $m[3]); ?>
                <a class="nav-link <?= $actif ? 'active' : '' ?>" href="<?= $m[2] ?>" title="<?= $m[0] ?>" <?= $actif ? 'aria-current="page"' : '' ?>>
                    <i class="bi <?= $m[1] ?>"></i>
                    <span><?= $m[0] ?></span>
                    <?php if ($cle === 'demandes' && $nb_demandes > 0) { ?>
                        <span class="nav-count"><?= $nb_demandes ?></span>
                    <?php } ?>
                </a>
            <?php } ?>
        </nav>
        <div class="sidebar-foot">
            <a class="nav-link" href="<?= BASE_URL ?>/logout.php" title="Déconnexion"><i class="bi bi-box-arrow-left"></i><span>Déconnexion</span></a>
        </div>
    </aside>
    <div class="sidebar-backdrop" id="sidebar-backdrop"></div>

    <div class="main">
        <header class="topbar">
            <button class="icon-btn d-lg-none" id="sidebar-toggle" type="button" aria-label="Ouvrir le menu">
                <i class="bi bi-list"></i>
            </button>
            <div class="search">
                <i class="bi bi-search"></i>
                <input type="search" id="recherche-page" class="form-control" placeholder="Rechercher dans la page…" aria-label="Rechercher dans la page">
            </div>
            <div class="topbar-right">
                <a href="<?= $action_rapide[2] ?>" class="btn btn-primary d-none d-sm-inline-flex align-items-center gap-2">
                    <i class="bi <?= $action_rapide[1] ?>"></i><span><?= $action_rapide[0] ?></span>
                </a>
                <div class="dropdown">
                    <button class="profile-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="avatar"><?= e(initiales($_SESSION['prenom'], $_SESSION['nom'])) ?></span>
                        <span class="profile-text d-none d-md-block">
                            <strong><?= e($_SESSION['prenom'] . " " . $_SESSION['nom']) ?></strong>
                            <small><?= e($libelles_roles[$role] ?? $role) ?></small>
                        </span>
                        <i class="bi bi-chevron-down d-none d-md-block small"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-item-text small text-muted-f"><?= e($libelles_roles[$role] ?? $role) ?></span></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/logout.php"><i class="bi bi-box-arrow-left me-2"></i>Déconnexion</a></li>
                    </ul>
                </div>
            </div>
        </header>
        <main class="content">
