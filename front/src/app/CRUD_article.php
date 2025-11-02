<?php
    $page_title = "CRUD_article";
    $css_file = "../style/CRUD_article.css";
    require_once '../Components/header.php';
    require_once '../lib/fonction.php';
    ?>
<?php
/* à mettre pour vérifier que la personne est bien l'administrateur
    if($_SESSION['username'] != 'admin'){
        header("Location: index.php");
    }
*/

    if (!empty($_GET['retour'])){
        unset($_SESSION['option']);
        header("Location: CRUD_accueil.php");
    }
    if(!empty($_POST['option'])){
        if ($_POST['option'] === 'modifier'){
            $_SESSION['option'] = 'modifier';

        } else if ($_POST['option'] === 'validerModif'){
            $_SESSION['option'] = 'afficher';
            $nouvText = htmlspecialchars($_POST['description']);
            //modifTextArticle($conn,$nouvText,$id); pour modifier dans la base de données

        }else if ($_POST['option'] === 'annuler'){
            $_SESSION['option'] = 'afficher';
        }else if ($_POST['option'] === 'validerSuppression'){
            //DeleteArticle($conn,$id); pour supprimer dans la base de données
            unset($_SESSION['option']);
            header("Location: CRUD_accueil.php");
        }else if($_POST['option'] === 'supprimer'){
            $_SESSION['option'] = 'supprimer';
        }
    }
    else{
        if(!isset($_SESSION['option'])){
            $_SESSION['option'] = 'afficher';
        }
    }
    
    echo '<form method = "GET" >';
    echo '<button type = "submit" name = "retour" value = "retour"><< Retour</button>';
    echo '</form>';

    $id = isset($_GET['id']) ? (int) $_GET['id'] : -1;
    
    if ($id===-1){
        echo '<div class= "error">Un problème est survenu</div>';
    } else{
        $article = getArticle($id);
        if ($article === null) {
            echo '<div class= "error">Article non trouvé</div>';
        }else{
            $titre = $article['titre'];
            $auteur = $article['auteur'];
            $description = $article['description'];
        }
        echo '<h1>Titre de l\'article : '.$titre.'</h1>';
        echo '<h2>Auteur de l\'article: '.$auteur.'</h2>';
        echo '<h3> Contenu :</h3>';
        if ($_SESSION['option'] === 'modifier'){
            echo '<form method = "POST">
                    <textarea name="description" rows="10" cols="50">'.$description.'</textarea>
                    <br>
                    <button type="submit" name="option" value ="annuler" >Annuler</button>
                    <button type="submit" name="otpion" value = "validerModif">Valider les modifications</button>
                </form>';
        }
        else if ($_SESSION['option'] === 'afficher'){
            echo '<p>'.$description.'</p>';
            echo '<form method = "POST">
                    <button type="submit" name="option" value ="modifier" >Modifier l\'article</button>
                    <button type="submit" name="option" value ="supprimer" >Supprimer</button>
                </form>';
        }else if($_SESSION['option'] === 'supprimer'){
            echo '<p>'.$description.'</p>';
            echo '<form method = "POST">
                    <button type="submit" name="option" value ="annuler" >Annuler</button>
                    <button type="submit" name="option" value ="ValiderSuppression" >Supprimer définitivement</button>
                </form>';
        }
    } 
?>

</body>
</html>