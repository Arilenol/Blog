<?php

define('BDARTICLE', '../../testbdd.json');
define('BDAUTEUR', '../../testbdAuteur.json');
define('BDCOMMENTAIRES', '../../testCommentaires.json');
define('BDCATEGORIE', '../../categorie.json');


function lireHistorique($chemin) : array {
    if (file_exists($chemin)) {
        $contenu = file_get_contents($chemin);
        return json_decode($contenu, true) ?? [];
    }
    return [];
}

function sauvegarderHistorique(string $chemin, array $data): bool {
    $fp = fopen($chemin, 'c+');
    if (!$fp) return false;
    if (flock($fp, LOCK_EX)) {
        ftruncate($fp, 0);
        rewind($fp);
        $ok = fwrite($fp, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
        fflush($fp);
        flock($fp, LOCK_UN);
        fclose($fp);
        return $ok;
    }
    fclose($fp);
    return false;
}

/** Vérifie l’unicité de l’email dans le fichier auteurs */
function emailExiste(string $email, string $fichierUsers): bool {
    $users = lireHistorique($fichierUsers);
    foreach ($users as $u) {
        if (isset($u['email']) && strtolower($u['email']) === strtolower($email)) {
            return true;
        }
    }
    return false;
}

function search($searchTerm) {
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


function searchUser($searchTerm) {
    // Lire le contenu du fichier JSON des auteurs
    $jsonData = file_get_contents(BDAUTEUR);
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

function getUser($id) {
    // Charger le fichier JSON (chemin à adapter selon ton arborescence)
    $jsonData = file_get_contents(BDAUTEUR);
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

function ajouterCommentaire($article_id, $texte) {
    // Vérifier que l'utilisateur est connecté
    if (!isset($_SESSION['username'])) {
        return false;
    }

    $fichier = BDCOMMENTAIRES;

    // Si le fichier n'existe pas, le créer
    if (!file_exists($fichier)) {
        file_put_contents($fichier, json_encode([]));
    }

    // Lire les commentaires existants
    $data = json_decode(file_get_contents($fichier), true);
    if (!is_array($data)) {
        $data = [];
    }
    

    // Créer le nouveau commentaire
    $nouveau = [
        "id" => getNewId(BDCOMMENTAIRES),
        "email" =>$_SESSION['username'],
        "article_id" => (int)$article_id,
        "auteur" => $_SESSION['username'],
        "commentaire" => trim($texte),
        "date" => date('Y-m-d') // format YYYY-MM-DD
    ];

    // Ajouter le commentaire en début ou en fin selon préférence
    array_unshift($data, $nouveau);

    // Sauvegarder avec verrouillage
    $fp = fopen($fichier, 'c+');
    if ($fp) {
        if (flock($fp, LOCK_EX)) {
            ftruncate($fp, 0);
            rewind($fp);
            fwrite($fp, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            fflush($fp);
            flock($fp, LOCK_UN);
        }
        fclose($fp);
        return true;
    }

    return false;
}

/** Ajoute un user dans testbdAuteur.json (sans exiger de session) */
function ajouterUser(string $pseudo, string $email, string $password, string $fichierUsers = BDAUTEUR): bool {
    $users = lireHistorique($fichierUsers);

    // Vérifier que l'utilisateur est connecté
    if (!isset($_SESSION['username'])) {
        return false;
    }

    $fichier = BDAUTEUR;

    // Si le fichier n'existe pas, le créer
    if (!file_exists($fichier)) {
        file_put_contents($fichier, json_encode([]));
    }

    $users[] = [
        'id'          => getNewId($fichier),
        'auteur'      => $pseudo,
        'email'       => $email,
        'password'    => (string)$password,   // clair comme tu l’as souhaité
        'nbArticles'  => 0,
        'dateCreation'=> date('Y-m-d')
    ];

    return sauvegarderHistorique($fichierUsers, $users);
}

function checkPasswordByEmail(string $email, string $password): bool {

    $userList = lireHistorique(BDAUTEUR);


    foreach ($userList as $value) {
        if ($value['email'] === (string) $email && $value['password'] === (string) $password){
            return true;
        }
    }
    
    return false;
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

function getCommentaires($idArticle) {
    // Chemin vers ton fichier JSON (à adapter selon ton projet)
    $jsonData = file_get_contents(BDCOMMENTAIRES);
    $commentaires = json_decode($jsonData, true);

    $results = [];

    // Parcourir tous les commentaires
    foreach ($commentaires as $commentaire) {
        // Si l'ID d'article correspond à celui recherché
        if ((int)$commentaire['article_id'] === (int)$idArticle) {
            $results[] = [
                'id' => $commentaire['id'],
                'auteur' => $commentaire['auteur'],
                'commentaire' => $commentaire['commentaire'],
                'date' => $commentaire['date']
            ];
        }
    }

    return $results;
}

function getCategories() {


    // Décoder le JSON en tableau associatif
    $categories = lireHistorique('../../categorie.json');

    $results = [];

    foreach($categories as $cat){
        $results[] = [
            'id' => $cat['id'],
            'nom' => $cat['nom']
        ];
    };

    return $results;
}


function getNewId(String $chemin) {
    $data = lireHistorique($chemin);

    if (empty($data)) {
        return 1;
    }

    // Récupère tous les IDs
    $ids = array_column($data, 'id');
    return max($ids) + 1;
}

function getCategoriesFromIds(array $ids): array {
   
    $categories = lireHistorique(BDCATEGORIE);
    $map = [];
    foreach ($categories as $cat) {
        $map[$cat['id']] = $cat['nom'];
    }

    // Récupération des noms correspondant aux IDs fournis
    $noms = [];
    foreach ($ids as $id) {
        if (isset($map[$id])) {
            $noms[] = $map[$id];
        }
    }

    return $noms;
}

function getPseudo(string $mail): string{
    $data = lireHistorique(BDAUTEUR);
    $pseudo ='';
    foreach ($data as $auteur) {
        if ($mail === $auteur['email']){
            $pseudo = $auteur['auteur'];
        }
    }
    return $pseudo;
}

function isAdmin(){
    if ($_SESSION['username'] === 'admin'){
        return true;
    }else{
        return false;
    }
}

?>
