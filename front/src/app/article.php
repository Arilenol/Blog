<?php
/*récupération du nom de l'article dans $page_title*/
$page_title = "Article";
$css_file = "../style/article.css";
require_once '../Components/header.php';
require_once '../lib/fonction.php';
$articles = lireHistorique('../../testbdd.json');
$commentaire = lireHistorique('../../testcommentaires.json');


$id = isset($_GET['id']) ? (int) $_GET['id'] : -1;

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    // Si l'utilisateur n'a pas encore confirmé
    if (!isset($_POST['confirm'])) {
        echo '<div class="delete">';
        echo '<p>Êtes-vous sûr de vouloir supprimer cet article ?</p>';
        echo '<form method="post" action="article.php?delete=' . $id . '">';
        echo '<button type="submit" name="confirm" value="yes">Oui, supprimer</button> ';
        echo '<button type="submit" name="confirm" value="no">Non, revenir à l\'accueil</button>';
        echo '</form>';
        echo '</div>';
        exit;
    }

    // Si l'utilisateur a confirmé
    if ($_POST['confirm'] === 'yes') {
        echo '<div class="confirm">';
        if (supprimerArticle($id, '../../testbdd.json')) {
            echo '<p>Article supprimé avec succès !</p>';
        } else {
            echo '<p>Erreur : article introuvable ou suppression échouée.</p>';
        }
        echo '<a href="index.php">Retour à l\'accueil</a>';
        echo '</div>';
        exit;
    }

    // Si l'utilisateur a refusé
    if ($_POST['confirm'] === 'no') {
        header('Location: index.php');
        exit;
    }
}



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
