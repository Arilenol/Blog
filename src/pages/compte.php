<?php 
$page_title = "Compte";
$css_file = "../../style/compte.css";
require_once '../Components/header.php';

?>
<h1>Pofil</h1>
<div class = "profil">
    <?php
    /*requête pour prendre les infos
    nom, date de création, photo de profil, nbArticles
    */
    $nom = "Quelqu'un";
    $date = "maintenant";
    $nbArticles = "infini";

    //nom d'utilisateur, en plus gros que les autre au milieu
    echo '<p>'.$nom.'</p>';

    //date de création du compte à placer en bas à gauche du profil
    echo '<p>Création le '.$date.'</p>';

    //nombre au dessus de "nombre d'articles" en bas à droite
    echo '<p>'.$nbArticles.'</p>';
    
    ?>
    <p>Nombres d'articles</p>
    <a href = "deconnexion.php">déconnexion</a>
</div>
</body>
</html>