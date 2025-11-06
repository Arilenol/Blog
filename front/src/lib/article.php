<?php
require_once 'fonction.php';
define('BDARTICLE', '../../testbdd.json');

function searchArticle($searchTerm) {
    // Lire le contenu du fichier JSON
    $jsonData = file_get_contents(BDARTICLE);
    $articles = json_decode($jsonData, true); // true = tableau associatif

    $searchTerm = strtolower($searchTerm); // insensible à la casse
    $results = [];

    foreach ($articles as $article) {
        if (strpos(strtolower($article['titre']), $searchTerm) !== false ||
            strpos(strtolower($article['description']), $searchTerm) !== false) {
            $results[] = [
                'id' => $article['id'],
                'titre' => $article['titre'],
                'auteur' => $article['auteur'],
                'type' => $article['type']
            ];
        }
    }

    return $results;
}

function ajouterArticle(string $auteur, string $emailAuteur, string $titre, string $description, string $type, array $categories, string $fichierArticles = '../../testbdd.json'): bool {
    // Lire le contenu actuel
    $articles = lireHistorique($fichierArticles);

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




function getArticle($id) {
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


function supprimerArticle($id, $fichierJSON) {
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





?>