<?php
$page_title = "Création d'article";
$css_file = "../style/creationArticle.css";
require_once '..\Components\header.php';
require_once '../lib/fonction.php';

if (!isset($_SESSION['username'])){
  header("Location: connexion.php");
  exit;
}

if (isset($_GET['error'])){
  $message = "Erreur à la création de l'article";
}

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['categories'], $_POST['title'], $_POST['content'], $_POST['type'])
) {
    // Vérification des champs
    if (!empty($_POST['categories'])) {
        $categories = $_POST['categories'];
    } else {
        header("Location: creationArticle.php?error=noCategory");
        exit;
    }

    if (!empty($_POST['title'])) {
        $title = trim($_POST['title']);
    } else {
        header("Location: creationArticle.php?error=noTitle");
        exit;
    }

    if (!empty($_POST['content'])) {
        $content = trim($_POST['content']);
    } else {
        header("Location: creationArticle.php?error=noContent");
        exit;
    }

    if (!empty($_POST['type'])) {
        $type = $_POST['type'];
    } else {
        header("Location: creationArticle.php?error=noType");
        exit;
    }

   if (ajouterArticle(getPseudo($_SESSION['username']),$_SESSION['username'],$title,$content,$type,$categories)){
     // Redirection après succès
     header("Location: index.php?success=articleCreated");
     exit;
   }else {
    header("Location: creationArticle.php?error=error");
    exit;
}

} 


$categories = lireHistorique('../../categorie.json');

?>

<form class="createArticle" action="creationArticle.php" method="POST">
  <h1>Créer un article</h1>
  <?php if (isset($message)) {echo '<p>'.$message.'</p>';} ?>
  <h2>Type de contenu :</h2>
  <select name="type" required>
      <option value="">-- Choisir le type --</option>
      <option value="Film">Film</option>
      <option value="Série">Série</option>
  </select>

  <h2>Choisis une ou plusieurs catégories :</h2>
  <div class="categories">
    <?php
      foreach ($categories as $categorie) {
          echo '<label><input type="checkbox" name="categories[]" value="' . htmlspecialchars($categorie['id']) . '"> ' . htmlspecialchars($categorie['nom']) . '</label><br>';
      }
    ?>
  </div>

  <input type="text" name="title" placeholder="Titre de l'article" required>
  <textarea name="content" placeholder="Contenu de l'article" required></textarea>
  
  <button type="submit">Publier</button>
</form>
