<?php
declare(strict_types=1);
$page_title = "Création d'article";
$css_file   = "../style/creationArticle.css";



require_once __DIR__ . '/../Components/header.php';
require_once __DIR__ . '/../lib/article.php';
require_once __DIR__ . '/../lib/categories.php';
require_once __DIR__ . '/../lib/user.php';        // pour fallback email -> user
// Liste des catégories pour le formulaire
$categoriesAll = getCategories($conn);


/* =========================
   Auth unifiée
   ========================= */
$userId = $_SESSION['user']['id'] ?? null;
$userEmail = $_SESSION['user']['email'] ?? null;
$userPseudo = $_SESSION['user']['pseudo'] ?? null;

// rétro-compat si ancien schéma $_SESSION['username'] = email
if ((!$userId || !$userEmail || !$userPseudo) && !empty($_SESSION['username'])) {
    $u = getUserByEmail($conn, (string)$_SESSION['username']); // doit exister dans lib/user.php
    if ($u) {
        $userId = (int)$u['id'];
        $userEmail = $u['email'];
        $userPseudo = $u['pseudo'] ?? $userEmail;
        // optionnel: normaliser la session
        $_SESSION['user'] = ['id' => $userId, 'email' => $userEmail, 'pseudo' => $userPseudo];
    }
}

if (!$userId) {
    header("Location: connexion.php");
    exit;
}

/* =========================
   GET erreurs éventuelles
   ========================= */
$message = '';
if (isset($_GET['error'])) {
    $message = "Erreur à la création de l'article";
}

/* =========================
   POST : création d'article
   ========================= */
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['categories'], $_POST['title'], $_POST['content'], $_POST['type'])
) {
    // Validation champs (on conserve ta logique et tes redirections)
    if (!empty($_POST['categories'])) {
        $categoriesPost = array_map('intval', (array)$_POST['categories']);
    } else {
        header("Location: creationArticle.php?error=noCategory");
        exit;
    }

    if (!empty($_POST['title'])) {
        $title = trim((string)$_POST['title']);
    } else {
        header("Location: creationArticle.php?error=noTitle");
        exit;
    }

    if (!empty($_POST['content'])) {
        $content = trim((string)$_POST['content']);
    } else {
        header("Location: creationArticle.php?error=noContent");
        exit;
    }

    if (!empty($_POST['type'])) {
        $type = (string)$_POST['type'];
    } else {
        header("Location: creationArticle.php?error=noType");
        exit;
    }

    // Appel modèle (signature que tu utilises déjà)
    // addArticle(PDO $conn, string $pseudoAuteur, string $emailAuteur, string $titre, string $sujet, string $type, array $categories)
    $ok = addArticle($conn, $userPseudo ?? $userEmail, $userEmail, $title, $content, $type, $categoriesPost);

    if ($ok) {
        header("Location: index.php?success=articleCreated");
        exit;
    } else {
        header("Location: creationArticle.php?error=error");
        exit;
    }
}

$page_title = "Création d'article";
$css_file   = "../style/creationArticle.css";

// Liste des catégories pour le formulaire
$categoriesAll = getCategories($conn);

require_once __DIR__ . '/../Components/header.php';
?>

<form class="createArticle" action="creationArticle.php" method="POST">
  <h1>Créer un article</h1>
  <?php if (!empty($message)) { echo '<p>' . h($message) . '</p>'; } ?>

  <h2>Type de contenu :</h2>
  <select name="type" required>
      <option value="">-- Choisir le type --</option>
      <option value="Film">Film</option>
      <option value="Série">Série</option>
  </select>

  <h2>Choisis une ou plusieurs catégories :</h2>
  <div class="categories">
    <?php foreach ($categoriesAll as $categorie): ?>
      <label>
        <input type="checkbox" name="categories[]" value="<?= h((string)$categorie['id']) ?>">
        <?= h($categorie['nom']) ?>
      </label><br>
    <?php endforeach; ?>
  </div>

  <input type="text" name="title" placeholder="Titre de l'article" required>
  <textarea name="content" placeholder="Contenu de l'article" required></textarea>

  <button type="submit">Publier</button>
</form>
