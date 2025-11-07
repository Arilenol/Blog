<?php

$page_title = "Commentaire";
$css_file = "../style/ajouterCommentaire.css";
require_once '../Components/header.php';
require_once '../lib/commentaire.php';

if (!isset($_SESSION['username'])){
  header("Location: connexion.php");
  exit;
}

$id = isset($_GET['idArticle']) ? (int) $_GET['idArticle'] : -1;


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['content'])) {
    if (!empty($_POST['content'])) {
        $texte = trim($_POST['content']);
        if (ajouterCommentaire($id, $texte)) {
            header("Location: article.php?id=$id");
            exit;
        } else {
            $message = "Vous etes pas connecté";
            exit;
        }
    } else {
        $message = "Veuillez saisir un commentaire avant de publier.";
    }
}

echo '<h1>Laisser un commentaire</h1>';


echo '<form method="POST" action="ajouterCommentaire.php?idArticle='. $id .'"';

if (!empty($message)) {
    echo '<p style="color:red;">' . htmlspecialchars($message) . '</p>';
}
?>
  <div class="form-group">
    <label for="content">Commentaire :</label>
    <textarea
      name="content"
      id="content"
      placeholder="Veuillez saisir un commentaire"
      required
    ></textarea>
  </div>

  <button type="submit">Publier</button>
  <p> Votre commentaire sera relu automatiquement (l'équipe de modération)</p>
</form>
