<?php
/*récupération du nom de l'article dans $page_title*/
declare(strict_types=1);

$page_title = "Article";
$css_file = "../style/article.css";

require_once '../Components/header.php';
require_once '../lib/categories.php';
require_once '../lib/article.php';
require_once '../lib/commentaire.php'; // <- pour getCommentaires()

// petite fonction d'échappement
if (!function_exists('h')) {
    function h(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
}

// Récupération & validation de l'id
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(400);
    echo "<p style='color:red'>Identifiant d’article invalide ou manquant.</p>";
    exit;
}

// Gestion des suppressions (article / commentaire)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Suppression d'article
    if (isset($_POST['deleteArt'])) {
        $toDelete = (int)$_POST['deleteArt'];
        if (isset($_POST['confirm']) && $_POST['confirm'] === 'yes') {
            echo '<div class="confirm">';
            echo supprimerArticle($conn, $toDelete)
                ? '<p>Article supprimé avec succès !</p>'
                : '<p>Erreur : suppression échouée.</p>';
            echo '</div>';
            exit;
        }
        // écran de confirmation
        echo '<div class="delete">';
        echo '<p>Êtes-vous sûr de vouloir supprimer cet article ?</p>';
        echo '<form method="post" action="article.php?id=' . (int)$id . '">';
        echo '<input type="hidden" name="deleteArt" value="' . (int)$toDelete . '">';
        echo '<button type="submit" name="confirm" value="yes">Oui, supprimer</button> ';
        echo '<button type="submit" name="confirm" value="no">Non, revenir à l\'accueil</button>';
        echo '</form></div>';
        exit;
    }

    // Suppression de commentaire
    if (isset($_POST['deleteCom'])) {
        $toDelete = (int)$_POST['deleteCom'];
        if (isset($_POST['confirm']) && $_POST['confirm'] === 'yes') {
            echo '<div class="confirm">';
            echo supprimerCommentaire($conn, $toDelete)
                ? '<p>Commentaire supprimé avec succès !</p>'
                : '<p>Erreur : suppression échouée.</p>';
            echo '</div>';
            exit;
        }
        echo '<div class="delete">';
        echo '<p>Supprimer ce commentaire ?</p>';
        echo '<form method="post" action="article.php?id=' . (int)$id . '">';
        echo '<input type="hidden" name="deleteCom" value="' . (int)$toDelete . '">';
        echo '<button type="submit" name="confirm" value="yes">Oui, supprimer</button> ';
        echo '<button type="submit" name="confirm" value="no">Non</button>';
        echo '</form></div>';
        exit;
    }
}

// Récupération de l'article (unique) + catégories + commentaires
$article = getArticleById($conn, $id);
if (!$article) {
    echo '<div class="error">Article introuvable</div>';
    exit;
}
$nomArticle     = h($article['titre']);
$nomAuteur      = h($article['auteur']);
$nomsCategories = getCategoriesFromIds($conn, $article['categories']); // retourne des noms
$texte          = h($article['description']);

$commentaires = getCommentaires($conn, $id); // tableau de commentaires

?>
<div class="article">
  <h1><?= $nomArticle ?></h1>
  <h2>Par <?= $nomAuteur ?></h2>

  <div class="container">
    <div class="categories">
      <?php foreach ($nomsCategories as $cat): ?>
        <span class="categorie"><?= h($cat) ?></span>
      <?php endforeach; ?>
    </div>

    <div class="description">
      <p><?= nl2br($texte) ?></p>
    </div>
  </div>

  <section class="comments">
    <h1>Commentaires</h1>
    <button onclick="window.location.href='ajouterCommentaire.php?idArticle=<?= (int)$id ?>'">Ajouter un commentaire</button>

    <?php foreach ($commentaires as $com): ?>
      <div class="comment">
        <span class="author"><?= h($com['auteur'] ?? '') ?> : </span>
        <span class="text"><?= h($com['commentaire'] ?? '') ?></span>
        <span class="date"><?= h($com['date'] ?? '') ?></span>

        <?php
          // Autorisation de suppression: email en session = email du commentaire (si stocké), sinon pseudo
          $sessionEmail = $_SESSION['user']['email'] ?? $_SESSION['username'] ?? null;
          $commentEmail = $com['email'] ?? null;
          $sameUser = $sessionEmail && $commentEmail && $sessionEmail === $commentEmail;
        ?>
        <?php if ($sameUser): ?>
          <form method="POST" action="article.php?id=<?= (int)$id ?>" onsubmit="event.stopPropagation();">
            <input type="hidden" name="deleteCom" value="<?= (int)($com['id'] ?? 0) ?>">
            <button type="submit">Supprimer ce commentaire</button>
          </form>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </section>
</div>

</body>
</html>
