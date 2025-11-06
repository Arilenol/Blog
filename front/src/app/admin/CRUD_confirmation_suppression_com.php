<?php
    $page_title = "CRUD_confirmation_suppression_com";
    $css_file = "../../style/article.css";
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

$id = isset($_GET['id']) ? $_GET['id'] : -1;
$idArticle = isset($_GET['idArticle']) ? $_GET['idArticle'] : -1;

if ($id === -1 || $idArticle === -1) {
    echo '<div class= "error">Un problème est survenu</div>';
}else{
    if (!empty($_POST['confirm'])){
        if ($_POST['confirm'] === 'yes'){
            //deleteCom($conn,$id);
            header("Location: CRUD_article.php?id={$idArticle}?file=CRUD");
            exit;
        }elseif ($_POST['confirm'] === 'no'){
            header("Location: CRUD_article.php?id={$idArticle}?file=CRUD");
            exit;
        }    
    }

    echo '<form method = "GET" >';
    echo '<button type = "submit" name = "retour" value = "retour"><< Accueil</button>';
    echo '</form><br>';

    echo '<div class="delete">';
    echo '<p>Êtes-vous sûr de vouloir supprimer cet article ?</p>';
    echo '<form method="post">';
    echo '<button type="submit" name="confirm" value="yes">Oui, supprimer</button> ';
    echo '<button type="submit" name="confirm" value="no">Non, revenir à l\'article</button>';
    echo '</form>';
    echo '</div>';
}



?>
</body>
</html>
