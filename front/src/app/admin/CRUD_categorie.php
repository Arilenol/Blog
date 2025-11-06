<?php
    $page_title = "CRUD_categorie";
    $css_file = "../../style/CRUD_categorie.css";
    require_once __DIR__.'/../../Components/header.php';
    require_once __DIR__.'/../../lib/fonction.php';

    require_once 'CRUD_verif.php';

    if (!empty($_GET['retour'])){
        unset($_SESSION['option']);
        header("Location: CRUD_accueil.php");
        exit;
    }
    
    if(isset($_GET['ajouterCat']) && isset($_GET['nouvelleCat'])){
        //insertCategorie($conn,$_GET['nouvelleCat']);
        header("Location: CRUD_categorie.php");
        exit;
    }

    if(isset($_POST['supprimerCat'])){
        //deleteCategorie($conn,$_POST['supprimerCat']);
        header("Location: CRUD_confirm_suppressionCat.php?id={$_POST['supprimerCat']}");
        exit;
    }

    echo '<form method = "GET" >';
    echo '<button type = "submit" name = "retour" value = "retour"><< Accueil</button>';
    echo '</form><br>';

    $categories = getCategories();
    echo '<h1>Catégories</h1>';
    foreach($categories as $cat){
        echo '<form method = "POST">';
        echo '<div class ="categorie">'.$cat['nom'];
        echo '<button type = "submit" name = "supprimerCat" value = "'.$cat['id'].'">×</button>';
        echo '</div></form>';
    }

    echo '<div class = "insertCat"> <form method = "GET">';
    echo '<input type="text" name="nouvelleCat" placeholder="Nouvelle catégorie" required>';
    echo '<button type = "submit" name = "ajouterCat" value = "ajouterCat">+ Ajouter une catégorie</button>';
    echo '</form></div>';

?>
</body>
</html>
