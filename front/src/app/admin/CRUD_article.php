<?php
    $page_title = "CRUD_article";
    $css_file = "../../style/CRUD_article.css";
    require_once __DIR__.'/../../Components/header.php';
    require_once __DIR__.'/../../lib/fonction.php';
    ?>
<?php
    require_once 'CRUD_verif.php';
    verif_admin();

    if (!empty($_GET['retour'])){
        unset($_SESSION['option']);
        header("Location: CRUD_accueil.php?file=CRUD");
        exit;
    }
    
    
    
    echo '<form method = "GET" >';
    echo '<button type = "submit" name = "retour" value = "retour"><< Retour</button>';
    echo '</form>';

    $id = isset($_GET['id']) ? (int) $_GET['id'] : -1;
    
    if ($id===-1){
        echo '<div class= "error">Un problème est survenu</div>';
    } else{
        if (!empty($_POST['delCat'])){
            //deleteCategorieArticle($conn,$_POST['delCat']);
        }
        if (!empty($_POST['insertCat'])){
            //insertCategorieArticle($conn,$_POST['insertCat'],$id)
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
            }else if ($_POST['option'] === 'ValiderSuppression'){
                //DeleteArticle($conn,$id); pour supprimer dans la base de données
                header("Location: CRUD_accueil.php?file=CRUD");
                unset($_SESSION['option']);
                exit;
            }else if($_POST['option'] === 'supprimer'){
                $_SESSION['option'] = 'supprimer';
            }
        }
    else{
        if(!isset($_SESSION['option'])){
            $_SESSION['option'] = 'afficher';
        }
    }
        if (isset($_POST['supprimerCom'])){
            unset($_SESSION['option']);
            header("Location: CRUD_confirmation_suppression_com.php?id={$_POST["supprimerCom"]}&idArticle={$id}&file=CRUD");
            //deleteCom($conn,$_POST['supprimerCom']);
            exit;
        }
        $article = getArticle($id);
        if ($article === null) {
            echo '<div class= "error">Article non trouvé</div>';
        }else{
            $titre = $article['titre'];
            $auteur = $article['auteur'];
            $description = $article['description'];
        }
        echo '<div class = article>';
        echo '<h1>Titre de l\'article : '.$titre.'</h1>';
        echo '<h2>Auteur de l\'article: '.$auteur.'</h2>';
        echo '<h3>Catégories : </h3>';
        //$catArticle = getCategoriesOfArticle($conn,$id);
        //$catNotArticle = getCategoriesNotArticle($conn,$id);
        $catArticle = array(array('id' => 1, 'nom' => 'Aventure'),array('id' => 2, 'nom' => 'Fantaisie'));
        $catNotArticle = array(array('id' => 3, 'nom' => 'Romance'),array('id' => 4, 'nom' => 'Policier'));
        echo '<form method = "POST">';
        echo '<div class="categories">';
        foreach ($catArticle as $cat){
            echo '<div class ="categorie"><span>'.$cat['nom'].
            '</span><button type = "submit" name = "delCat" value = "'.$cat['id'].'">×</button></div>';
            
        }
        echo '<h3>Ajouter des catégories : </h3>';
        foreach ($catNotArticle as $cat){
            echo '<div class ="categorie"><span>'.$cat['nom'].
            '</span><button type = "submit" name = "insertCat" value = "'.$cat['id'].'">+</button></div>';
        }
        echo '</div>';
        echo '<form>';
        echo '<h3> Contenu :</h3>';
        echo '<div class="affichage">';
        if ($_SESSION['option'] === 'modifier'){
            echo '<form method = "POST" class = "modif">
                    <div class = "description" ><textarea name="description">'.$description.'</textarea></div>
                    <br>
                    <button type="submit" name="option" value ="annuler" >Annuler</button>
                    <button type="submit" name="option" value = "validerModif">Valider les modifications</button>
                </form>';
        }
        else if ($_SESSION['option'] === 'afficher'){
            //$commentaires = getCommentaires($conn,$id);
            $commentaires = getCommentaires($id);
            echo '<div class = "description" ><p>'.$description.'</p></div>';
            echo '<form method = "POST" class = "afficher">
                    <button type="submit" name="option" value ="modifier" >Modifier l\'article</button>
                    <button type="submit" name="option" value ="supprimer" >Supprimer</button>
                </form>';
            echo '<section class = "comments">';
            echo '<h1> Commentaires </h1>';
            echo '<button type = "button" onclick=window.location.href="../ajouterCommentaire.php?idArticle='. $id .'">Ajouter un commentaire</button>';
            foreach ($commentaires as $com){
                echo '<div class = comment>';
                echo '<span class="author">' . $com['auteur'] .' : ' . '</span>';
                echo '<span class="text">' . $com['commentaire'] . ' '. '</span>';
                echo '<span class="date">' . $com['date'] . '</span><br>';
                echo '<form method = "POST">';
                echo '<button type = "submit" name = "supprimerCom" value = "'.$com['id'].'">Supprimer</button>';
                echo '</form></div>';
            }
                
            echo '</section>';
        }else if($_SESSION['option'] === 'supprimer'){
            echo '<div class = "description"><p>'.$description.'</p>';
            echo '<form method = "POST" class = "delete">
                    <button type="submit" name="option" value ="annuler" >Annuler</button>
                    <button type="submit" name="option" value ="ValiderSuppression" >Supprimer définitivement</button>
                </form></div>';
        }
        echo '</div></div>';
    } 
?>

</body>
</html>