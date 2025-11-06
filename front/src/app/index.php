<?php
$page_title = "Accueil";
$css_file = "../style/index.css";
require_once __DIR__ . '\..\Components\header.php';
require_once '../lib/fonction.php';

// Nombre d’articles par page
$articles_per_page = 6;

//on charge les types
$articles = readValuesFrom('../../testbdd.json');
if (isset($_GET['type'])){
    $type = $_GET['type'] ;


foreach ($articles as $article) {
        if (strtolower($article['type']) === strtolower($type)){
            $resultat[] = $article;
        }
    }
    $articles = $resultat;
}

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

$categories = readValuesFrom('../../categorie.json');
?>
    <h1>Bienvenue sur Cinéphilement Vôtre</h1>
    <div class="optArticle">
        <select>
            <option> Appliquer un filtre </option>
            <?php
            
            foreach ($categories as $cat){
                echo '<option> '.htmlspecialchars($cat['nom']);
                echo '</option>';
            }
            ?>
        </select>
        <button  link onclick=window.location.href='creationArticle.php';> Créer Article</button>
    </div>

    <div class = container>
        <?php
        // on affiche tous les articles
        foreach ($articles_to_show as $article) {
            echo '<article onclick=window.location.href="article.php?id=' . $article['id'] .'"';
            echo '>';
            echo '<p>' . htmlspecialchars($article['titre']) . '</p>';
            echo '<p>Auteur : ' . htmlspecialchars($article['auteur']) . '</p>';
            echo '<p>Type : ' . htmlspecialchars($article['type']) . '</p>';

            if (isset($_SESSION['username']) && ($_SESSION['username'] === $article['emailAuteur'])) {
                echo '
                <form method="POST" action="article.php" onsubmit="event.stopPropagation();">
                    <input type="hidden" name="deleteArt" value="' . htmlspecialchars($article['id']) . '">
                    <button type="submit">Supprimer cet article</button>
                </form>';
            }
            echo '</article>';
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
