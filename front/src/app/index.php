<?php
// Nombre d’articles par page
$articles_per_page = 6;
require_once '../lib/fonction.php';

$articles = lireHistorique('../../testbdd.json');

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
$css_file = "../style/index.css";
require_once '..\Components\header.php';
?>

    <h1>Bienvenue sur Cinéphilement Vôtre</h1>
    <div class="createArticle">
        <button  link onclick=window.location.href='creationArticle.php';> Créer Article</button>
    </div>

    <div class = container>
        <?php
        foreach ($articles as $article) {
                echo "<article onclick=window.location.href='article.php?id={$article['id']}'>" .
                    htmlspecialchars($article['titre']) . "<br>" .
                    htmlspecialchars($article['auteur']) . "<br>".
                    htmlspecialchars($article['type']).
                    "</article>";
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
