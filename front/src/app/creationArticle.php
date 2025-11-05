<?php
$page_title = "Création d'article";
$css_file = "../style/creationArticle.css";
require_once '..\Components\header.php';

if (!isset($_SESSION['username'])){
  header("Location: connexion.php");
  exit;
}

?>

    <form class="createArticle" action="#" method="POST">
        <h1>Créer un article</h1>

        <input type="text" name="title" placeholder="Titre de l'article" required>
        <textarea name="content" placeholder="Contenu de l'article" required></textarea>
        
        <button type="submit">Publier</button>
    </form>

</body>
</html>
