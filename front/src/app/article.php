<?php
/*récupération du nom de l'article dans $page_title*/
$page_title = "Article";
$css_file = "../style/article.css";
require_once '../Components/header.php';
require_once '../lib/categories.php';
require_once '../lib/article.php';
$articles = readValuesFrom('../../testbdd.json');
$commentaire = readValuesFrom('../../testcommentaires.json');


$id = isset($_GET['id']) ? (int) $_GET['id'] : -1;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Déterminer le type d'élément (article ou commentaire)
    if (isset($_POST['deleteArt'])){
        $type = 'article';
    } elseif (isset($_POST['deleteCom'])) {
        $type = 'commentaire';
    } else {
        $type = null;
    }

    if ($type !== null) {
        $id = (int) ($_POST['deleteArt'] ?? $_POST['deleteCom']);
        $fichier = $type === 'article' ? '../../testbdd.json' : '../../testcommentaires.json';
        $messageType = $type === 'article' ? 'cet article' : 'ce commentaire';
        $messageSuccess = ucfirst($type) . ' supprimé avec succès !';
        $messageErreur = 'Erreur : ' . $type . ' introuvable ou suppression échouée.';

        // Étape 1 : Demande de confirmation
        if (!isset($_POST['confirm'])) {
            echo '<div class="delete">';
            echo '<p>Êtes-vous sûr de vouloir supprimer ' . $messageType . ' ?</p>';
            echo '<form method="post" action="article.php">';
            echo '<input type="hidden" name="delete' . ucfirst(substr($type, 0, 3)) . '" value="' . htmlspecialchars($id) . '">';
            echo '<button type="submit" name="confirm" value="yes">Oui, supprimer</button> ';
            echo '<button type="submit" name="confirm" value="no">Non, revenir à l\'accueil</button>';
            echo '</form>';
            echo '</div>';
            exit;
        }

        // Étape 2 : Confirmation
        if ($_POST['confirm'] === 'yes') {
            echo '<div class="confirm">';
            if (supprimerArticle($id, $fichier)) {
                echo '<p>' . $messageSuccess . '</p>';
            } else {
                echo '<p style="color:red;">' . $messageErreur . '</p>';
            }
            echo '<a href="index.php">Retour à l\'accueil</a>';
            echo '</div>';
            exit;
        }

        // Étape 3 : Refus
        if ($_POST['confirm'] === 'no') {
            header('Location: index.php');
            exit;
        }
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
            $nomsCategories = getCategoriesFromIds($articles[$i]['categories']);
            $texte = $articles[$i]['description'];
        }
    }
    echo '<h1>'.$nomArticle.'</h1>';
    echo '<h2>'.$nomAuteur.'</h2>';
    echo '<div class = "container">';
    echo '<div class = "categories">';
    foreach ($nomsCategories as $cat) {
        echo '<span class="categorie">' . $cat . '</span>';
    }
    echo '</div>';
    echo '<div class = "description">';
            echo '<p>'.$texte.'</p>';
    echo '</div>';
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
                if (isset($_SESSION['username']) && ($_SESSION['username'] === $com['email'])) {
                    echo '
                    <form method="POST" action="article.php" onsubmit="event.stopPropagation();">
                    <input type="hidden" name="deleteCom" value="' . htmlspecialchars($com['id']) . '">
                    <button type="submit">Supprimer ce commentaire</button>
                    </form>
                    ';
                }
                echo '</div>';
            }
        }
    echo '</section>';
}

?>

</body>
</html>
