<?php
$page_title = "Accueil";
$css_file = "../style/index.css";
require_once __DIR__ . '\..\Components\header.php';
require_once __DIR__.'/../lib/categories.php';
require_once __DIR__.'/../lib/article.php';

$categories = getCategories($conn);
$articles   = getArticles($conn);


// Nombre d’articles par page
$articles_per_page = 6;

//on charge les types
if (isset($_GET['type'])){
    $type = $_GET['type'] ;


foreach ($articles as $article) {
        if (strtolower($article['type']) === strtolower($type)){
            $resultat[] = $article;
        }
    }
    $articles = $resultat;
} 
elseif (isset($_GET['auteur'])){
    $auteur = $_GET['auteur'] ;


foreach ($articles as $article) {
        if (strtolower($article['emailAuteur']) === strtolower($auteur)){
            $resultat[] = $article;
        }
    }
    $articles = $resultat;
} 
elseif (isset($_GET['categorie'])){
    $catId = $_GET['categorie'] ;
    foreach ($articles as $article) {
        if (in_array($catId, $article['categories'])){
            $resultat[] = $article;
        }
    }
    if (isset($resultat)){
        $articles = $resultat;
    }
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

// Déterminer le titre de la page en fonction des filtres GET
$heading = 'Bienvenue sur Cinéphilement Vôtre';

if (!empty($_GET['type'])) {
    $heading = 'Type : ' . htmlspecialchars($_GET['type']);
} 
elseif (!empty($_GET['categorie'])) {
    $catId = (string)$_GET['categorie'];
    // Cherche le nom de la catégorie à partir de son id
    foreach ($categories as $cat) {
        if ((string)($cat['id'] ?? '') === $catId) {
            $heading = 'Catégorie : ' . htmlspecialchars($cat['nom'] ?? $catId);
            break;
        }
    }
}
elseif (!empty($_GET['auteur'])) {
    $heading = 'Auteur : ' . htmlspecialchars(getPseudo($conn,$_GET['auteur']));
}

?>
    <h1><?= $heading; ?></h1>

    <div class="optArticle">
        <form method="GET" action="">
            <select name="categorie" onchange="this.form.submit()">
                <option value="">Appliquer un filtre</option>
                <?php
                foreach ($categories as $cat) {
                    // Si une catégorie est déjà sélectionnée, on la garde cochée
                    $selected = (isset($_GET['categorie']) && $_GET['categorie'] == $cat['id']) ? 'selected' : '';
                    echo '<option value="' . htmlspecialchars($cat['id']) . '" ' . $selected . '>'
                        . htmlspecialchars($cat['nom']) . '</option>';
                }
                ?>
            </select>
        </form>

        <button  link onclick=window.location.href='creationArticle.php';> Créer Article</button>
    </div>

    <div class = container>
        <?php
        // on affiche tous les articles
        foreach ($articles_to_show as $article) {
            echo '<article onclick=window.location.href="article.php?id=' . $article['id'] .'"';
            echo '>';
            echo '<p>' . htmlspecialchars($article['titre']) . '</p>';
            echo '<p>Auteur : <a href="index.php?auteur='.htmlspecialchars($article['emailAuteur']).'">' . htmlspecialchars($article['auteur']) . '</a></p>';
            echo '<br>';
            echo 'Description :';
            echo getDescriptionPreview($conn,$article['id']);
            echo '<br>';
            echo '<br>';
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
