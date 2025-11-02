<?php
function lireHistorique() : array {
    $fichier = '../../testbdd.json';
    if (file_exists($fichier)) {
        $contenu = file_get_contents($fichier);
        return json_decode($contenu, true) ?? [];
    }
    return [];
}

function search($searchTerm) {
    // Lire le contenu du fichier JSON
    $jsonData = file_get_contents('../../testbdd.json');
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

function searchUser($searchTerm) {
    // Lire le contenu du fichier JSON des auteurs
    $jsonData = file_get_contents('../../testbdAuteur.json');
    $authors = json_decode($jsonData, true);

    $searchTerm = strtolower($searchTerm); // insensible à la casse
    $results = [];

    foreach ($authors as $author) {
        if (strpos(strtolower($author['auteur']), $searchTerm) !== false) {
            $results[] = [
                'id' => $author['id'],
                'auteur' => $author['auteur'],
                'nbArticles' => $author['nbArticles']
            ];
        }
    }

    return $results;
}

function getArticle($id) {
    // Lire le contenu du fichier JSON
    $jsonData = file_get_contents('../../testbdd.json');
    $articles = json_decode($jsonData, true); // true = tableau associatif

    // Parcourir les articles pour trouver celui avec l'id demandé
    foreach ($articles as $article) {
        if ($article['id'] == $id) {
            return $article; // retourne tout le tableau pour cet article
        }
    }

    return null; // si aucun article ne correspond à l'id
}

function getUser($id) {
    // Charger le fichier JSON (chemin à adapter selon ton arborescence)
    $jsonData = file_get_contents('../../testbdAuteur.json');
    $users = json_decode($jsonData, true);

    // Parcourir les utilisateurs pour trouver celui qui correspond à l'id
    foreach ($users as $user) {
        if ($user['id'] == $id) {
            // Supprimer l'id avant de renvoyer les données
            unset($user['id']);
            return $user;
        }
    }

    // Si aucun utilisateur trouvé
    return null;
}
?>
