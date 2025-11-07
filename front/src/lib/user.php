<?php
require_once 'fonction.php';

if (isset($_GET['file']) && $_GET['file'] === 'CRUD'){
    define('BDAUTEUR', '../../../testbdAuteur.json');
} else {
    define('BDAUTEUR', '../../testbdAuteur.json');
}

/**
 * Vérifie si une adresse e-mail existe déjà dans le fichier bd test en json des utilisateurs.
 *
 * Cette fonction lit la liste des utilisateurs enregistrés dans le fichier fourni
 * puis compare chaque adresse e-mail (en ignorant la casse) avec celle passée en paramètre.
 * Elle renvoie `true` si l’adresse est déjà utilisée, sinon `false`.
 *
 * @param string $email         L’adresse e-mail à vérifier.
 * @param string $fichierUsers  Le chemin vers le fichier contenant les utilisateurs.
 *
 * @return bool  Retourne true si l’e-mail existe déjà, sinon false.
 */
function emailExists(string $email, string $fichierUsers = BDAUTEUR): bool {
    // Charger le fichier JSON
    $users = readValuesFrom($fichierUsers);
    foreach ($users as $u) {
        if (isset($u['email']) && strtolower($u['email']) === strtolower($email)) {
            return true;
        }
    }
    return false;
}

/**
 * Recherche un ou plusieurs auteurs dont le nom correspond partiellement
 * au terme fourni (insensible à la casse).
 *
 * Cette fonction lit la liste des auteurs à partir du fichier JSON `BDAUTEUR`,
 * puis retourne un tableau contenant les auteurs dont le nom contient le terme recherché.
 *
 * @param string $searchTerm  Le terme à rechercher dans les noms d’auteurs.
 *
 * @return array  Un tableau associatif des auteurs correspondants
 */
function searchUser(string $searchTerm) : array {
    // Charger le fichier JSON 
    $authors = readValuesFrom(BDAUTEUR);

    // insensible à la casse
    $searchTerm = strtolower($searchTerm); 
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


/**
 * Récupère les informations d’un auteur à partir de son identifiant.
 *
 * Cette fonction lit le contenu du fichier JSON défini par la constante `BDAUTEUR`,
 * puis recherche l’auteur correspondant à l’identifiant fourni.  
 * Si un auteur est trouvé, ses informations sont renvoyées sinon `null`.  
 *
 * @param int $id  L’identifiant de l’auteur à rechercher.
 *
 * @return array|null  Retourne un tableau associatif contenant les informations de l’auteur
 *                     (sans la clé 'id') si trouvé, sinon `null`.
 */
function getUser(int $id) : ?array {
    $authors = readValuesFrom(BDAUTEUR);

    foreach ($authors as $user) {
        if ((int)$user['id'] === $id) {
            return $user; // on renvoie tout, y compris l'ID
        }
    }

    return null;
}

/**
 * Ajoute un nouvel utilisateur dans le fichier JSON des auteurs.
 *
 * Cette fonction ajoute un utilisateur avec les informations fournies en paramètre
 * dans le fichier défini par la constante `BDAUTEUR`.
 * Elle vérifie d’abord que l’utilisateur actuel est connecté avant d’effectuer l’ajout.
 * Si le fichier n’existe pas, il est automatiquement créé.
 *
 * @param string $pseudo        Le pseudo de l’utilisateur à ajouter.
 * @param string $email         L’adresse e-mail de l’utilisateur.
 * @param string $password      Le mot de passe de l’utilisateur.
 * @param string $fichierUsers  Le chemin du fichier JSON contenant la liste des utilisateurs.
 *                              Par défaut, la constante `BDAUTEUR` est utilisée.
 *
 * @return bool  Retourne true si l’ajout a réussi, sinon false.
 */
function ajouterUser(string $pseudo, string $email, string $password, string $fichierUsers = BDAUTEUR): bool {
    // Charger le fichier JSON 
    $users = readValuesFrom($fichierUsers);

    // // Vérifier que l'utilisateur est connecté
    // if (!isset($_SESSION['username'])) {
    //     return false;
    // }

    $fichier = BDAUTEUR;

    // Si le fichier n'existe pas, le créer
    if (!file_exists($fichier)) {
        file_put_contents($fichier, json_encode([]));
    }

    $users[] = [
        'id'          => getNewId($fichier),
        'auteur'      => $pseudo,
        'email'       => $email,
        'password'    => (string)$password,
        'nbArticles'  => 0,
        'dateCreation'=> date('Y-m-d'),
        'admin'       => 0
    ];

    return sauvegarderHistorique($fichierUsers, $users);
}

/** 
 * Teste le mot de passe en fonction de l'email
 * 
 * Cette fonction vérifie si le mot de passe entré en paramètre en fonction
 * de l'email est correcte
 * 
 * @param string $email         L’adresse e-mail de l’utilisateur.
 * @param string $password      Le mot de passe de l’utilisateur.
 * 
 * @return bool  Retourne true si le mot de passe est correcte, sinon false
 */
function checkPasswordByEmail(string $email, string $password): bool {
    // Charger le fichier JSON 
    $userList = readValuesFrom(BDAUTEUR);

    foreach ($userList as $value) {
        if ($value['email'] === (string) $email && $value['password'] === (string) $password){
            return true;
        }
    }
    
    return false;
}

/**
 * Récupère le pseudo d’un auteur à partir de son adresse e-mail.
 *
 * Cette fonction parcourt la liste des auteurs enregistrés dans le fichier défini
 * par la constante `BDAUTEUR` et renvoie le pseudo correspondant à l’adresse e-mail fournie.
 * Si aucun auteur ne correspond, une chaîne vide est retournée.
 *
 * @param string $mail  L’adresse e-mail de l’auteur dont on souhaite obtenir le pseudo.
 *
 * @return string  Le pseudo de l’auteur si trouvé, sinon une chaîne vide.
 */
function getPseudo(string $mail): string {
    // Charger le fichier JSON 
    $data = readValuesFrom(BDAUTEUR);
    $pseudo ='';
    foreach ($data as $auteur) {
        if ($mail === $auteur['email']){
            $pseudo = $auteur['auteur'];
        }
    }
    return $pseudo;
}

/**
 * Vérifie si un utilisateur possède les droits d’administrateur (admin@localhost.fr).
 *
 * Cette fonction parcourt la liste des utilisateurs enregistrés dans le fichier
 * défini par la constante `BDAUTEUR` et vérifie si l’adresse e-mail fournie
 * correspond à un utilisateur ayant le rôle d’administrateur (`admin` = 1 dans la bd).
 *
 * @param string $username  L’adresse e-mail de l’utilisateur à vérifier.
 *
 * @return bool  Retourne true si l’utilisateur est administrateur, sinon false.
 */
function isAdmin(string $username) : bool {
    // Charger le fichier JSON 
    $users = readValuesFrom(BDAUTEUR);

    foreach ($users as $user) {
        if ($user['email'] === $username && $user['admin'] === 1){
            return true;
        }
    } 
    return false;
}

function createUser($conn, string $auteur, string $email, string $password, string $date, int $nbArticles) : void {
    // Lire les utilisateurs existants depuis le fichier JSON
    $users = readValuesFrom(BDAUTEUR); // adapte le chemin si nécessaire

    // Générer un nouvel ID unique
    $newId = 1;
    if (!empty($users)) {
        $ids = array_column($users, 'id');
        $newId = max($ids) + 1;
    }

    // Ajouter le nouvel utilisateur
    $users[] = [
        'id' => $newId,
        'auteur' => $auteur,
        'nbArticles' => $nbArticles,
        'dateCreation' => $date,
        'email' => $email,
        'password' => $password,
        'admin' => 0 // par défaut, l'utilisateur n'est pas admin
    ];

    // Sauvegarder les modifications dans le fichier JSON
    sauvegarderHistorique(BDAUTEUR, $users);
}

function deleteUser(int $id) : bool {
    // Lire le fichier JSON contenant les utilisateurs
    $users = readValuesFrom(BDAUTEUR);

    // Parcourir le tableau pour trouver l'utilisateur à supprimer
    foreach ($users as $key => $user) {
        if ((int)$user['id'] === $id) {
            // Supprimer cet utilisateur
            unset($users[$key]);
            // Réécrire le fichier JSON
            return sauvegarderHistorique(BDAUTEUR, $users);
        }
    }

    // Si l'utilisateur n'existe pas, renvoyer false
    return false;
}

function modifUser(string $nouvAuteur, string $nouvEmail, string $nouvPassword, string $nouvDate, int $id): bool {
    // Lire le fichier JSON contenant les utilisateurs
    $users = readValuesFrom(BDAUTEUR); // BDAUTEUR est le chemin vers le fichier JSON

    // Parcourir les utilisateurs pour trouver celui avec l'id correspondant
    foreach ($users as $key => $user) {
        if ($user['id'] === $id) {
            // Modifier les informations
            $users[$key]['auteur'] = $nouvAuteur;
            $users[$key]['email'] = $nouvEmail;
            $users[$key]['password'] = $nouvPassword;
            $users[$key]['dateCreation'] = $nouvDate;

            // Sauvegarder les modifications dans le fichier JSON
            return sauvegarderHistorique(BDAUTEUR, $users); // renvoie true si succès
        }
    }

    // Si aucun utilisateur trouvé avec cet id
    return false;
}
?>