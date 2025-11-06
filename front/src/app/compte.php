<?php
$page_title = "Compte";
$css_file = "../style/compte.css";
require_once '../Components/header.php';
require_once __DIR__ . '/../lib/fonction.php';
/*requête pour prendre les infos
nom, date de création, photo de profil, nbArticles
*/
$selectuser='';
$users = lireHistorique('../../testbdAuteur.json');
foreach ($users as $user) {
    if ($user['email'] === $_SESSION['username']){
        $selectuser = $user;
    }
}
$nom = $selectuser['auteur'];
$date = $selectuser['dateCreation'];
$nbArticles = $selectuser['nbArticles'];
echo '<h1>Votre Profil : '. $nom.'</h1>';
?>
<div class = "profil">
    <?php
    //nom d'utilisateur, en plus gros que les autre au milieu
    echo '<p> Adresse mail : '.$_SESSION['username'].'</p>';

    //date de création du compte à placer en bas à gauche du profil
    echo '<p>Création le '.$date.'</p>';

    //nombre au dessus de "nombre d'articles" en bas à droite
    echo '<p>Total article(s) créé(s) : '.$nbArticles.'</p>';
    ?>
    <a href = "deconnexion.php">déconnexion</a>
</div>
</body>
</html>
