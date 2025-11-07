<?php
    $page_title = "CRUD_categorie";
    $css_file = "../../style/CRUD_confirm_suppressionCat.css";
    require_once __DIR__.'/../../Components/header.php';
    require_once __DIR__.'/../../lib/fonction.php';

    require_once 'CRUD_verif.php';
    verif_admin();
        
    if (!empty($_GET['retour'])){
        unset($_SESSION['option']);
        header("Location: CRUD_accueil.php?file=CRUD");
        exit;
    }

    $id = isset($_GET['id']) ? $_GET['id'] : -1;

    if($id === -1){
        echo '<div class= "error">Un problème est survenu</div>';
    }else{
        if (!empty($_POST['confirm'])){
            if ($_POST['confirm'] === 'yes'){
                //deleteCategorie($conn,$id);
                header("Location: CRUD_categorie.php?file=CRUD");
                exit;
            }elseif ($_POST['confirm'] === 'no'){
                header("Location: CRUD_categorie.php?file=CRUD");
                exit;
            }    
        }

        echo '<form method = "GET" >';
        echo '<button type = "submit" name = "retour" value = "retour"><< Retour</button>';
        echo '</form><br>';

        echo '<div class="delete">';
        echo '<p>Êtes-vous sûr de vouloir supprimer cette catégorie ?</p>';
        echo '<form method="post">';
        echo '<button type="submit" name="confirm" value="yes">Oui, supprimer</button> ';
        echo '<button type="submit" name="confirm" value="no">Non, revenir aux catégories</button>';
        echo '</form>';
        echo '</div>';
    }

?>
</body>
</html>
