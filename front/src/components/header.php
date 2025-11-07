<?php
declare(strict_types=1);

// ---------------------------
//  SESSION
// ---------------------------
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// ---------------------------
//  BASES DE LIENS (ABSOLUS)
// ---------------------------
// Chemin web absolu vers ton dossier "app"
const APP_BASE = '/PHP/blog2/front/src/app/';
// Chemin web absolu vers le dossier "style"
const STYLE_BASE = '/PHP/blog2/front/src/style/';

// Flag mode admin (via ?file=CRUD)
$isCrudContext = (isset($_GET['file']) && $_GET['file'] === 'CRUD');

// ---------------------------
//  HELPERS
// ---------------------------
if (!function_exists('h')) {
    function h(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
}

// État d'authentification
$isAuth = !empty($_SESSION['user']['email']) || !empty($_SESSION['username']);
$pseudo = $_SESSION['user']['pseudo'] ?? $_SESSION['username'] ?? 'Mon compte';

// ---------------------------
//  INCLUSIONS (si nécessaire)
// ---------------------------
// Conserve tes includes si tu en as besoin dans le header (ex: isAdmin)
require_once __DIR__.'/../../../sw/config.php';
require_once __DIR__.'/../lib/user.php';
require_once __DIR__.'/../lib/article.php';
require_once __DIR__.'/../lib/categories.php';
require_once __DIR__.'/../lib/commentaire.php';

// Vérif admin (par email si dispo, sinon username)
$sessionIdentity = $_SESSION['user']['email'] ?? $_SESSION['username'] ?? null;
$isAdmin = $sessionIdentity ? (bool) (function() use ($conn, $sessionIdentity) {
    // ta fonction est probablement isAdmin($conn, $emailOuUsername)
    return isAdmin($conn, $sessionIdentity);
})() : false;

// ---------------------------
//  MÉTADONNÉES
// ---------------------------
$pageTitle = $page_title ?? 'Blog';
$cssFile   = $css_file   ?? null; // la page peut définir son CSS propre
?>
<!DOCTYPE html>
<html lang="fr" xml:lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h($pageTitle) ?></title>

  <!-- CSS global (chemin absolu, fiable) -->
  <link rel="stylesheet" href="<?= h(STYLE_BASE) ?>global.css">
  <!-- CSS spécifique à la page (laisse la page définir un chemin relatif ou absolu) -->
  <?php if ($cssFile): ?>
    <link rel="stylesheet" href="<?= h($cssFile) ?>">
  <?php endif; ?>
</head>
<body>

<header>
  <nav>
    <section class="logo">
  <button type="button" onclick="location.href='<?= h(APP_BASE) ?>index.php'">Accueil</button>
  <button type="button" onclick="location.href='<?= h(APP_BASE) ?>index.php?type=Film'">Films</button>
  <button type="button" onclick="location.href='<?= h(APP_BASE) ?>index.php?type=S%C3%A9rie'">Séries</button>


      <?php if ($isAdmin): ?>
        <a class="CRUD" href="<?= h(APP_BASE) ?>admin/CRUD_accueil.php?file=CRUD">CRUD</a>
      <?php endif; ?>
    </section>

    <section class="auth">
      <?php if (!$isCrudContext): ?>
        <input type="search" placeholder="Rechercher un article...">
      <?php endif; ?>

      <?php if ($isAuth): ?>
        <!-- Connecté : Pseudo -> Compte + Déconnexion -->
        <a href="<?= h(APP_BASE) ?>compte.php"><?= h($pseudo) ?></a>
        <a href="<?= h(APP_BASE) ?>deconnexion.php">Déconnexion</a>
      <?php else: ?>
        <!-- Non connecté : Connexion -->
        <a href="<?= h(APP_BASE) ?>connexion.php">Connexion</a>
      <?php endif; ?>
    </section>
  </nav>
</header>
