<?php
// Nombre d’articles par page
$articles_per_page = 6;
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

// ---------- PAGINATION ----------
$total_articles = count($articles);
$total_pages = ceil($total_articles / $articles_per_page);

// Page actuelle depuis l’URL, ou 1 par défaut
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

// Sécurisation : si page < 1 ou > max
if ($current_page < 1) {
    $current_page = 1;
}
if ($current_page > $total_pages) {
    $current_page = $total_pages;
}
// Calcul de l'offset pour array_slice()
$start = ($current_page - 1) * $articles_per_page;

// Découpage des articles pour cette page
$articles_to_show = array_slice($articles, $start, $articles_per_page);
$page_title = "Accueil";
$css_file = "../../style/index.css";
require_once '..\Components\header.php';
?>

    <h1>Bienvenue sur Cinéphilement Vôtre</h1>
    <div class="createArticle">
        <button  link onclick=window.location.href='creationArticle.php';> Créer Article</button>
    </div>

    <div class = container>
        <?php
        foreach ($articles_to_show as $article) {
            echo "<article onclick=\"window.location.href='article.php?id={$article['id']}'\">{$article['titre']}<br>{$article['auteur']}</article>";
        }
        ?>
    </div>
    <div class="pagination">
        <?php
        // Lien vers la page précédente
        if ($current_page > 1) {
            echo '<a href="?page=' . ($current_page - 1) . '"> Précédent </a>';
        }

        // Liens vers les pages numérotées
        for ($i = 1; $i <= $total_pages; $i++) {
            if ($i == $current_page) {
                echo '<span class="current-page">' . $i . '</span>';
            } else {
                echo '<a href="?page=' . $i . '">' . $i . '</a>';
            }
        }

        // Lien vers la page suivante
        if ($current_page < $total_pages) {
            echo '<a href="?page=' . ($current_page + 1) . '"> Suivant </a>';
        }
        ?>
</body>
</html>
