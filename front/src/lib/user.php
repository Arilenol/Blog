<?php
require_once 'fonction.php';
define('BDAUTEUR', '../../testbdAuteur.json');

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

function isAdmin(string $username) :bool{
    $users = lireHistorique(BDAUTEUR);
    foreach ($users as $user) {
        if ($user['email'] === $username && $user['admin'] === 1){
            return true;
        }
    } 
    return false;
}

?>