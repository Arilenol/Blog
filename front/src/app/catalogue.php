<?php
$page_title = "Catalogue";
$css_file = "../style/index.css";
require_once '../Components/header.php';
require_once '../lib/fonction.php';
/* on prend le contenu de la recherche*/
// $research = "contenu de la recherche aaaah contenu de la recherche";

// if (isset($research) && !empty($research)){
//     trim($research);
//     if(strlen($research) > 35){
//         $research = substr($research,0,32).'...';
//     }

//     echo '<h1>Recherche de '.$research.'</h1>';
// }
// else{
//     echo '<h1>Catalogue</h1>';
// }

$categorie = isset($_GET['categorie']) ? $_GET['categorie'] : '';
$articles = lireHistorique('../../testbdd.json');
    
?>
<div class = "container">
    <?php
    /* boucle pour afficher des articles via une requête avec un tbleau*/
    foreach ($articles as $article) {
        if (strtolower($article['type']) === strtolower($categorie)) {
            echo "<article onclick=window.location.href='article.php?id={$article['id']}'>" .
                htmlspecialchars($article['titre']) . "<br>" .
                htmlspecialchars($article['auteur']) . "<br>".
                htmlspecialchars($article['type']).
                "</article>";
        }
    }
    ?>
</div>
</body>
</html>
