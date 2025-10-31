<?php
/*récupération du nom de l'article dans $page_title*/
$page_title = "Article";
$css_file = "../../style/article.css";
require_once '../Components/header.php';
?>
<?php
$articles = [
    [
        "id" => 1,
        "auteur" => "Alice",
        "titre" => "Découverte du PHP",
        "description" => "Une introduction aux bases du langage PHP et à son fonctionnement côté serveur."
    ],
    [
        "id" => 2,
        "auteur" => "Bob",
        "titre" => "Introduction à MySQL",
        "description" => "Découvrez comment utiliser MySQL pour stocker et interroger vos données web."
    ],
    [
        "id" => 3,
        "auteur" => "Charlie",
        "titre" => "Structurer un site web",
        "description" => "Apprenez à organiser les fichiers, les pages et la navigation d’un site web."
    ],
    [
        "id" => 4,
        "auteur" => "Alice",
        "titre" => "Créer un système de connexion",
        "description" => "Mise en place d’un système d’authentification sécurisé avec PHP et MySQL."
    ],
    [
        "id" => 5,
        "auteur" => "Bob",
        "titre" => "Upload d’images",
        "description" => "Comment permettre à vos utilisateurs de téléverser des images sur votre site."
    ],
    [
        "id" => 6,
        "auteur" => "Charlie",
        "titre" => "Pagination dynamique",
        "description" => "Implémenter une pagination efficace pour vos listes d’articles."
    ],
    [
        "id" => 7,
        "auteur" => "Alice",
        "titre" => "Projet complet",
        "description" => "Mettez en pratique tout ce que vous avez appris à travers un projet complet."
    ]
];

$id = isset($_GET['id']) ? (int) $_GET['id'] : -1;

if ($id===-1){
    echo '<div class= "error">Un problème est survenu</div>';
} else {
    for ($i = 0;$i<count($articles);$i++){
        if ($id === $articles[$i]['id']){
            $nomArticle = $articles[$i]['titre'];
            $nomAuteur = $articles[$i]['auteur'];
            $texte = $articles[$i]['description'];
        }
    }

    echo '<h1>'.$nomArticle.'</h1>';
    if(strlen($nomArticle) > 48){
                $nomArticle = substr($nomArticle,0,45).'...';
            }

    echo '<h2>'.$nomAuteur.'</h2>';
    
    echo '<div class = "description">';
            echo '<p>'.$texte.'</p>';
    echo '</div>';
}

?>

</body>
</html>