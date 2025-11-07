<?php
require_once 'fonction.php';

if (isset($_GET['file']) && $_GET['file'] === 'CRUD'){
    define('BDARTICLE', '../../../testbdd.json');
} else {
    define('BDARTICLE', '../../testbdd.json');
}

/**
 * Recherche des articles dont le titre ou la description contient un mot-clé donné.
 *
 * Cette fonction lit le fichier JSON défini par la constante `BDARTICLE` et effectue
 * une recherche insensible à la casse dans les champs `titre` et `description`.
 * Elle renvoie une liste simplifiée des articles correspondants.
 *
 * @param string $searchTerm  Le mot-clé à rechercher dans les titres et descriptions.
 *
 * @return array  Un tableau associatif des articles trouvés.
 *                Chaque élément contient :
 *                - 'id' (int) : l’identifiant de l’article
 *                - 'titre' (string) : le titre de l’article
 *                - 'auteur' (string) : l’auteur de l’article
 *                - 'type' (string) : le type ou genre de l’article
 */
function searchArticle(string $searchTerm) : array {
    // Lire le contenu du fichier JSON
    $articles = readValuesFrom(BDARTICLE);

    $searchTerm = strtolower($searchTerm); // insensible à la casse
    $results = [];

    foreach ($articles as $article) {
        if (strpos(strtolower($article['titre']), $searchTerm) !== false ||
            strpos(strtolower($article['description']), $searchTerm) !== false) {
            $results[] = [
                'id' => $article['id'],
                'titre' => $article['titre'],
                'auteur' => $article['auteur'],
                'type' => $article['type'],
                'categories' => $article['categories']
            ];
        }
    }

    return $results;
}

/**
 * Ajoute un nouvel article dans la base JSON des articles.
 *
 * Cette fonction enregistre un article avec les informations fournies
 * (auteur, titre, description, type, catégories, etc.) dans le fichier
 * défini par la constante `BDARTICLE`.
 * Si le fichier n’existe pas, il est automatiquement créé.
 * L’ajout échoue si aucun utilisateur n’est connecté.
 *
 * @param string $auteur          Le nom ou pseudo de l’auteur de l’article.
 * @param string $emailAuteur     L’adresse e-mail de l’auteur.
 * @param string $titre           Le titre de l’article.
 * @param string $description     Le contenu ou résumé de l’article.
 * @param string $type            Le type ou genre de l’article.
 * @param array  $categories      Les catégories associées à l’article.
 * @param string $fichierArticles Le chemin du fichier JSON contenant les articles
 *                                (par défaut `'../../testbdd.json'`).
 *
 * @return bool  Retourne true si l’article a été ajouté avec succès,
 *               sinon false (par exemple si l’utilisateur n’est pas connecté
 *               ou en cas d’erreur d’écriture).
 */
function addArticle(string $auteur, string $emailAuteur, string $titre, string $description, string $type, array $categories, string $fichierArticles = BDARTICLE): bool {
    // Lire le contenu actuel
    $articles = readValuesFrom($fichierArticles);

    // Vérifier que l'utilisateur est connecté
    if (!isset($_SESSION['username'])) {
        return false;
    }

    $fichier = BDARTICLE;

    // Si le fichier n'existe pas, le créer
    if (!file_exists($fichier)) {
        file_put_contents($fichier, json_encode([]));
    }

    // Créer la nouvelle entrée
    $nouvelArticle = [
        'id'           => getNewId($fichier),
        'auteur'       => $auteur,
        'emailAuteur'  => $emailAuteur,
        'titre'        => $titre,
        'description'  => $description,
        'type'         => $type,
        'categories'   => array_values($categories), // s’assurer que c’est un tableau numérique
        'dateCreation' => date('Y-m-d H:i:s')
    ];

    // Ajouter à la liste
    $articles[] = $nouvelArticle;

    // Sauvegarder proprement (fonction commune à ajouterUser)
    return sauvegarderHistorique($fichierArticles, $articles);
}



/**
 * Récupère les informations complètes d’un article à partir de son identifiant.
 *
 * Cette fonction lit le contenu du fichier JSON défini par la constante `BDARTICLE`
 * et recherche l’article correspondant à l’identifiant fourni.
 * Si trouvé, elle renvoie un tableau contenant toutes les informations de cet article.
 *
 * @param int $id  L’identifiant de l’article à récupérer.
 *
 * @return array|null  Retourne le tableau associatif de l’article si trouvé,
 *                     sinon null si aucun article ne correspond.
 */
function getArticle(int $id) : ?array {
    // Lire le contenu du fichier JSON
    $jsonData = file_get_contents(BDARTICLE);
    $articles = json_decode($jsonData, true); // true = tableau associatif

    // Parcourir les articles pour trouver celui avec l'id demandé
    foreach ($articles as $article) {
        if ($article['id'] == $id) {
            return $article; // retourne tout le tableau pour cet article
        }
    }

    return null; // si aucun article ne correspond à l'id
}

/**
 * Supprime un article du fichier JSON à partir de son identifiant.
 *
 * Cette fonction lit le fichier JSON spécifié, supprime l’article correspondant
 * à l’identifiant fourni, puis réécrit le fichier sans cet article.
 * Elle renvoie true si la suppression a bien eu lieu, sinon false.
 *
 * @param int $id         L’identifiant de l’article à supprimer.
 * @param string     $fichierJSON Le chemin du fichier JSON contenant les articles.
 *
 * @return bool  Retourne true si l’article a été supprimé avec succès,
 *               sinon false (fichier introuvable, JSON invalide ou ID inexistant).
 */
function supprimerArticle(int $id, string $fichierJSON) : bool{
    // Lire le fichier JSON
    if (!file_exists($fichierJSON)) {
        return false; // fichier introuvable
    }

    $contenu = file_get_contents($fichierJSON);
    $articles = json_decode($contenu, true);

    if (!is_array($articles)) {
        return false; // JSON invalide
    }

    // Chercher l'article à supprimer
    $nouveauxArticles = [];
    $supprime = false;

    foreach ($articles as $article) {
        if ((int)$article['id'] !== (int)$id) {
            $nouveauxArticles[] = $article;
        } else {
            $supprime = true;
        }
    }

    // Réécrire le fichier JSON sans l'article supprimé
    if ($supprime) {
        file_put_contents($fichierJSON, json_encode($nouveauxArticles, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    return $supprime; // true si supprimé, false sinon
}

/**
 * Récupère un extrait (les 10 premiers mots) de la description d’un article.
 *
 * Cette fonction lit le fichier JSON défini par `BDARTICLE`, recherche l’article
 * correspondant à l’identifiant fourni, puis retourne les dix premiers mots
 * de sa description suivis de "..." s’il y a plus de dix mots.
 *
 * @param int $id  L’identifiant de l’article dont on veut obtenir un aperçu.
 *
 * @return string  Retourne la description tronquée de l’article (ou une chaîne vide si non trouvé).
 */
function getDescriptionPreview(int $id): string {
    // Charger la base des articles
    $articles = readValuesFrom(BDARTICLE);

    // Trouver l'article correspondant
    foreach ($articles as $article) {
        if ((int)$article['id'] === $id) {
            // Séparer la description en mots
            $words = preg_split('/\s+/', trim($article['description']));
            if (!$words) {
                return '';
            }

            // Si plus de 10 mots, couper et ajouter des points
            if (count($words) > 10) {
                $excerpt = implode(' ', array_slice($words, 0, 10)) . '...';
            } else {
                $excerpt = implode(' ', $words);
            }

            return $excerpt;
        }
    }

    // Si aucun article trouvé
    return '';
}

function deleteCategorieArticle($idCat,$idArticle){
    $articles = readValuesFrom(BDARTICLE);

    foreach($articles as &$article){
        if(($article['id'] === $idArticle)){
            if(isset($article['categories']) && is_array($article['categories'])){
                $index = array_search($idCat, $article['categories']);
                if($index !== false){
                    unset($article['categories'][$index]);
                    // Réindexer le tableau pour éviter les clés manquantes
                    $article['categories'] = array_values($article['categories']);
                }
            }
        }
    }
    return sauvegarderHistorique(BDARTICLE, $articles);
}

function insertCategorieArticle($idCat,$idArticle){
    $articles = readValuesFrom(BDARTICLE);

    foreach($articles as &$article){
        if(($article['id'] === $idArticle)){
            if(!in_array($idCat, $article['categories'])){
                $article['categories'][] = $idCat;
            }
        }
    }
    return sauvegarderHistorique(BDARTICLE, $articles);
}

function modiftextArticle($nouvText,$idArticle){
    $articles = readValuesFrom(BDARTICLE);

    foreach($articles as &$article){
        if(($article['id'] === $idArticle)){
            $article['description'] = $nouvText;
        }
    }
    return sauvegarderHistorique(BDARTICLE, $articles);
}

function deleteArticle($idArticle){
    $articles = readValuesFrom(BDARTICLE);

    foreach($articles as $key => $article){
        if(($article['id'] === $idArticle)){
            unset($articles[$key]);
        }
    }
    // Réindexer le tableau pour éviter les clés manquantes
    $articles = array_values($articles);
    return sauvegarderHistorique(BDARTICLE, $articles);
}
?>