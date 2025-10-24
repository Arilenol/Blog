<?php
$page_title = "Catalogue";
$css_file = "../style/catalogue.css";
require_once '../Components/header.php';
?>
<?php
    /* on prend le contenu de la recherche*/
    $research = "contenu de la recherche aaaah contenu de la recherche";

    if (isset($research) && !empty($research)){
        trim($research);
        if(strlen($research) > 35){
            $research = substr($research,0,32).'...';
        }

        echo '<h1>Recherche de '.$research.'</h1>';
    }
    else{
        echo '<h1>Catalogue</h1>';
    }
    
?>
<div class = "container">
    <?php
    /* boucle pour afficher des articles via une requête avec un tbleau*/ 
    $articles = array('Star Wars','Le seigneur des anneaux','les mondes de fantaisie','Fast and furious','Je sais pas');
    for ($i = 0; $i < count($articles); $i++){
        echo '<article>'.$articles[$i].'  -  description</article>';
    }
    ?>
</div>
</body>
</html>