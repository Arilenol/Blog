<?php
declare(strict_types=1);

// ==========================
//    MÉTADONNÉES DE PAGE
// ==========================
$page_title = "Compte";
$css_file   = "../style/compte.css";

require_once '../Components/header.php';
require_once __DIR__ . '/../lib/user.php'; // pour getUserById / getUserByEmail
require_once __DIR__ . '/../lib/article.php'; // pour getArticleCountByUser

// ==========================
//    OUTIL D'ÉCHAPPEMENT
// ==========================
if (!function_exists('h')) {
    function h(?string $s): string {
        return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

// ==========================
//    VÉRIFICATION SESSION
// ==========================
if (empty($_SESSION['user']['email'])) {
    echo '<p class="error">Vous devez être connecté pour accéder à cette page.</p>';
    echo '<p><a href="connexion.php">Connexion</a></p>';
    exit;
}

// ==========================
//    RÉCUPÉRATION UTILISATEUR
// ==========================
$userId = (int)($_SESSION['user']['id'] ?? 0);
$email  = $_SESSION['user']['email'] ?? '';

$user = null;
if ($userId > 0) {
    $user = getUserById($conn, $userId);
}
if (!$user && $email) {
    $user = getUserByEmail($conn, $email);
}

if (!$user) {
    echo '<p class="error">Utilisateur introuvable.</p>';
    exit;
}

// ==========================
//    RÉCUPÉRATION DU NOMBRE D’ARTICLES
// ==========================
$nbArticles = getArticleCountByUser($conn, (int)$user['id']);

// ==========================
//    VARIABLES D’AFFICHAGE
// ==========================
$pseudo    = $user['pseudo'] ?? '(sans pseudo)';
$emailUser = $user['email'] ?? '(email inconnu)';
$dateCrea  = $user['dateCreation'] ?? '—';
?>

<h1>Votre profil : <?= h($pseudo) ?></h1>

<div class="profil">
    <p>Adresse mail : <?= h($emailUser) ?></p>
    <p>Date de création du compte : <?= h($dateCrea) ?></p>
    <p>Total article(s) créé(s) : <?= h((string)$nbArticles) ?></p>

    <a href="deconnexion.php">Déconnexion</a>
</div>

</body>
</html>
