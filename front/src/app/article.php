<?php
/*récupération du nom de l'article dans $page_title*/
$page_title = "Article";
$css_file = "../style/article.css";
require_once '../Components/header.php';
require_once '../lib/fonction.php';
$articles = lireHistorique('../../testbdd.json');
$commentaire = lireHistorique('../../testcommentaires.json');


$id = isset($_GET['id']) ? (int) $_GET['id'] : -1;

if ($id===-1){
    echo '<div class= "error">Un problème est survenu</div>';
} else {
    echo '<div class = article>';
    for ($i = 0;$i<count($articles);$i++){
        if ($id === $articles[$i]['id']){
            $nomArticle = $articles[$i]['titre'];
            $nomAuteur = $articles[$i]['auteur'];
            $texte = $articles[$i]['description'];
        }
    }
    echo '<h1>'.$nomArticle.'</h1>';
    echo '<h2>'.$nomAuteur.'</h2>';
    
    echo '<div class = "description">';
            echo '<p>'.$texte.'</p>';
    echo '</div>';
    echo '<section class = "comments">';
    echo '<h1> Commentaires </h1>';
    echo '<button onclick=window.location.href="ajouterCommentaire.php?idArticle='. $id .'">Ajouter un commentaire</button>';
        foreach ($commentaire as $com){

            if ($id === $com['article_id']){
                echo '<div class = comment>';
                echo '<span class="author">' . $com['auteur'] .' : ' . '</span>';
                echo '<span class="text">' . $com['commentaire'] . ' '. '</span>';
                echo '<span class="date">' . $com['date'] . '</span>';
                echo '</div>';
            }
        }
    echo '</section>';
}



?>

</body>
</html>
