<?php
// Fonctions utilitaires partagées par toutes les pages

// Vérifie qu'une date a bien le format AAAA-MM-JJ et existe
function date_valide($d) {
    return date('Y-m-d', strtotime($d)) === $d;
}

// Échappe une valeur pour l'affichage HTML
function e($valeur) {
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

// Date AAAA-MM-JJ (ou date/heure) -> JJ/MM/AAAA
function fmt_date($d) {
    return $d ? date('d/m/Y', strtotime($d)) : '';
}

// Date/heure -> JJ/MM/AAAA à HH:MM
function fmt_date_heure($d) {
    return $d ? date('d/m/Y \à H:i', strtotime($d)) : '';
}

// Initiales d'un utilisateur (avatar)
function initiales($prenom, $nom) {
    return mb_strtoupper(mb_substr($prenom, 0, 1) . mb_substr($nom, 0, 1));
}

// ---------- Protection CSRF (formulaires POST sensibles) ----------

function csrf_token() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_champ() {
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function csrf_valide() {
    return isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}

// ---------- Badges (pastilles de statut) ----------

function badge($texte, $classe) {
    return '<span class="pill pill-' . $classe . '">' . e($texte) . '</span>';
}

function badge_role($role) {
    $libelles = ['ADMINISTRATEUR' => 'Administrateur', 'FORMATEUR' => 'Formateur', 'EMPLOYE' => 'Employé'];
    $classes = ['ADMINISTRATEUR' => 'rose', 'FORMATEUR' => 'info', 'EMPLOYE' => 'neutral'];
    return badge($libelles[$role] ?? $role, $classes[$role] ?? 'neutral');
}

function badge_inscription($statut) {
    return $statut === 'CONFIRMEE' ? badge('Confirmée', 'success') : badge('Annulée', 'danger');
}

function badge_demande($statut) {
    if ($statut === 'EN_ATTENTE') {
        return badge('En attente', 'warning');
    }
    return $statut === 'ACCEPTEE' ? badge('Acceptée', 'success') : badge('Refusée', 'danger');
}

function badge_presence($statut) {
    $classes = ['PRESENT' => 'success', 'ABSENT' => 'danger', 'EXCUSE' => 'warning'];
    return badge(ucfirst(strtolower($statut)), $classes[$statut] ?? 'neutral');
}

// Situation d'une session selon ses dates : à venir / en cours / terminée
function badge_session($date_debut, $date_fin) {
    $aujourdhui = date('Y-m-d');
    if ($date_fin < $aujourdhui) {
        return badge('Terminée', 'neutral');
    }
    if ($date_debut > $aujourdhui) {
        return badge('À venir', 'info');
    }
    return badge('En cours', 'success');
}

// Barre de progression (remplissage d'une session : inscrits / places)
function barre_progression($valeur, $max) {
    $pct = $max > 0 ? min(100, round($valeur * 100 / $max)) : 0;
    return '<div class="d-flex align-items-center gap-2">'
         . '<div class="progress flex-grow-1" role="progressbar" aria-valuenow="' . $pct . '" aria-valuemin="0" aria-valuemax="100">'
         . '<div class="progress-bar" style="width:' . $pct . '%"></div></div>'
         . '<span class="small text-muted-f" style="min-width:3.2rem;text-align:right">' . (int) $valeur . '/' . (int) $max . '</span></div>';
}

// Nombre de demandes de compte en attente de validation (0 si la table n'existe pas encore)
function nb_demandes_attente($pdo) {
    try {
        return (int) $pdo->query("SELECT COUNT(*) FROM demande_inscription WHERE statut = 'EN_ATTENTE'")->fetchColumn();
    } catch (PDOException $e) {
        return 0;
    }
}

// Carte indicateur (KPI) des tableaux de bord
function kpi($icone, $valeur, $libelle, $lien = null, $classe = '') {
    $balise = $lien ? 'a' : 'div';
    $href = $lien ? ' href="' . e($lien) . '"' : '';
    return '<' . $balise . $href . ' class="kpi ' . $classe . '"><span class="kpi-icon"><i class="bi ' . $icone . '"></i></span>'
         . '<span><div class="kpi-value">' . e($valeur) . '</div><div class="kpi-label">' . e($libelle) . '</div></span></' . $balise . '>';
}
