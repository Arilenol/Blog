<?php
/*récupération du nom de l'article dans $page_title*/
$page_title = "Article";
$css_file = "../style/article.css";
require_once '../Components/header.php';
require_once '../lib/fonction.php';
$articles = lireHistorique();


$id = isset($_GET['id']) ? (int) $_GET['id'] : -1;

if ($id===-1){
    echo '<div class= "error">Un problème est survenu</div>';
} else {
    for ($i = 0;$i<count($articles);$i++){
        if ($id === $articles[$i]['id']){
            $nomArticle = $articles[$i]['titre'];
            $nomAuteur = $articles[$i]['auteur'];
            $texte = $articles[$i]['description'];
        }
    }

    echo '<h1>'.$nomArticle.'</h1>';
    if(strlen($nomArticle) > 48){
                $nomArticle = substr($nomArticle,0,45).'...';
            }

    echo '<h2>'.$nomAuteur.'</h2>';
    
    echo '<div class = "description">';
            echo '<p>'.$texte.'</p>';
    echo '</div>';
}

?>

</body>
</html>
