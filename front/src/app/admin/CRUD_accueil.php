
<?php

    $page_title = "CRUD_accueil";
    
    $css_file = "../../style/CRUD_accueil.css";
    require_once 'CRUD_verif.php';
    require_once __DIR__.'/../../components/header.php';
    require_once __DIR__.'/../../lib/fonction.php';
    ?>
<?php
    require_once 'CRUD_verif.php';
    verif_admin();
    

    $categories = readValuesFrom('../../../categorie.json');
    if(!empty($_GET['categorie'])){
        $catId = (int)$_GET['categorie'] ;
    }else{
        $catId = null;
    }
    if(!empty($_GET['modifierArticle'])){
        $_SESSION['option'] = 'modifier';
        header("Location: CRUD_article.php?id={$_GET['modifierArticle']}&file=CRUD");
        exit;
    }
    if (!empty($_GET['supprimerArticle'])){
        $_SESSION['option'] = 'supprimer';
        header("Location: CRUD_article.php?id={$_GET['supprimerArticle']}&file=CRUD");
        exit;
    }
    if(!empty($_GET['modifierUser'])){
        $_SESSION['option'] = 'modifier';
        header("Location: CRUD_user.php?id={$_GET['modifierUser']}&file=CRUD");
        exit;
    }
    if( !empty($_GET['supprimerUser'])){
        $_SESSION['option'] = 'supprimer';
        header("Location: CRUD_user.php?id={$_GET['supprimerUser']}&file=CRUD");
        exit;
    }

    if (empty($_SESSION['nomChoix'])) {
        $_SESSION['nomChoix'] = 'article';
    }

    if (!empty($_GET['type'])) {
        if ($_GET['type'] === 'utilisateur') {
            $_SESSION['nomChoix'] = 'utilisateur';
        } else if ($_GET['type'] === 'article') {
            $_SESSION['nomChoix'] = 'article';
        }
    }
?>

<h1>Cinéphilement Vôtre / espace administrateur</h1>
<div class = "opt">
    <div class ="gauche">
        <form method = "GET">
            <input type ="hidden" name="file" value = "CRUD">
            <button type="submit" name="type" value="article">Article</button>
            <button type="submit" name="type" value="utilisateur">Utilisateur</button>
        </form>

        <form method = "GET">
            <input type="hidden" name="type" value="<?= htmlspecialchars($_SESSION['nomChoix']) ?>">
            <?php
                echo '<input type="search" name ="recherche" placeholder="Rechercher un '.$_SESSION['nomChoix'].'" autofocus>';
                echo '<button type="submit" style="display:none;">Rechercher</button>';
            ?>
            <input type = "hidden" name = "file" value = "CRUD">
        </form>
    </div>
    <div class ="droite">
        <?php
        if($_SESSION['nomChoix'] === "article"){

            echo '<form method="GET">';
            echo '<select name = "categorie" onchange="this.form.submit()">';
            echo '<option> Appliquer un filtre </option>';
                
                foreach ($categories as $cat){
                    $selected = (isset($_GET['categorie']) && $_GET['categorie'] == $cat['id']) ? 'selected' : '';
                    echo '<option value= "'.$cat['id'].'"'.$selected.'> '.$cat['nom'].' ';
                    echo '</option>';
                }
                
            echo '</select>';
            echo '<input type="hidden" name="file" value="CRUD">';
            echo '</form>';
        }
        
        ?>
        <section>
            <button onclick="window.location.href='../creationArticle.php'">Créer un article</button>
            <button onclick="window.location.href='CRUD_createUser.php?file=CRUD'">Créer un utilisateur</button>
            <button onclick="window.location.href='CRUD_categorie.php?file=CRUD'">Gérer les catégories</button>
        </section>
    </div>
</div>


<?php
        echo '<div class = "container">';
        if ($_SESSION['nomChoix'] === 'article') {
            if(isset($_GET['recherche'])){
                $resultats = searchArticle(htmlspecialchars($_GET['recherche']));
            }else{
                $resultats = readValuesFrom('../../../testbdd.json');
            }
            //$resultats = searchArticle($conn,$recherche); avec la base de données
            foreach($resultats as $ligne){
                if($catId == null || in_array($catId,$ligne['categories'])){
                    echo "<article onclick=window.location.href='CRUD_article.php?id={$ligne['id']}&file=CRUD'>".$ligne['titre'].
                    ' <br>'.$ligne['auteur'].'<br>'.$ligne['type'].'<br>';
                    echo '<form method = "GET">';
                    echo '<button type = "submit" onclick = "event.stopPropagation()" name = "modifierArticle" value="'.
                    $ligne['id'].'">Modifier</button>';
                    echo '<button type = "submit" onclick = "event.stopPropagation()" name = "supprimerArticle" value="'.
                    $ligne['id'].'">Supprimer</button>';
                    echo '</form>';
                    echo '</article>';
                }
                
            }
        } else {
            if(isset($_GET['recherche'])){
                $resultats = searchUser(htmlspecialchars($_GET['recherche']));
            }else{
                $resultats = readValuesFrom('../../../users.json');
            }//$resultats = searchUser($conn,$recherche); pour la base de données
            foreach($resultats as $ligne){
                echo "<article onclick=window.location.href='CRUD_user.php?id={$ligne['id']}&file=CRUD'   >".$ligne['auteur'].'<br>'
                .'nombre d\'articles : '.$ligne['nbArticles'].'<br>';
                echo '<form method="GET">';
                echo '<button onclick = "event.stopPropagation()" type = "submit" name = "modifierUser" value="'.
                $ligne['id'].'">Modifier</button>';
                echo '<button onclick = "event.stopPropagation()" type = "submit" name = "supprimerUser" value="'.
                $ligne['id'].'">Supprimer</button>';
                echo '</form>';
                echo '</article><br>';
                
            }
        }
        echo '</div>';
?>
</body>
</html>
