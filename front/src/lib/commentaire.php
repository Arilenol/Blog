<?php
require_once 'fonction.php';
require_once 'user.php';

if (isset($_GET['file']) && $_GET['file'] === 'CRUD'){
    define('BDCOMMENTAIRES', '../../../testCommentaires.json');
} else {
    define('BDCOMMENTAIRES', '../../testCommentaires.json');
}


/**
 * Ajoute un nouveau commentaire à un article.
 *
 * Cette fonction crée un commentaire associé à un article donné, en utilisant
 * l’adresse e-mail de l’utilisateur actuellement connecté (stockée dans `$_SESSION['username']`).
 * Le commentaire est ajouté dans le fichier JSON défini par la constante `BDCOMMENTAIRES`.
 * Si le fichier n’existe pas, il est automatiquement créé.
 *
 * @param int $article_id  L’identifiant de l’article auquel le commentaire est rattaché.
 * @param string     $texte       Le contenu du commentaire à ajouter.
 *
 * @return bool  Retourne true si le commentaire a été ajouté avec succès,
 *               sinon false (par exemple si l’utilisateur n’est pas connecté ou si une erreur d’écriture survient).
 */
function ajouterCommentaire(int $article_id, string $texte) : bool {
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
        "auteur" => getPseudo($_SESSION['username']),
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



/**
 * Récupère tous les commentaires associés à un article donné.
 *
 * Cette fonction lit le fichier JSON défini par la constante `BDCOMMENTAIRES`
 * et extrait les commentaires dont l’identifiant d’article correspond à celui fourni.
 * Elle renvoie un tableau contenant les informations principales de chaque commentaire.
 *
 * @param int $idArticle  L’identifiant de l’article dont on veut obtenir les commentaires.
 *
 * @return array  Un tableau associatif contenant la liste des commentaires de l’article.
 *                Chaque élément inclut :
 *                - 'id' (int) : l’identifiant du commentaire
 *                - 'auteur' (string) : le nom de l’auteur du commentaire
 *                - 'commentaire' (string) : le texte du commentaire
 *                - 'date' (string) : la date de publication (format YYYY-MM-DD)
 */
function getCommentaires(int $idArticle) : array{
    // Charger le fichier JSON
    $commentaires = readValuesFrom(BDCOMMENTAIRES);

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

function deleteCom(int $idCom) : void {
    // Lire les commentaires existants
    $commentaires = readValuesFrom(BDCOMMENTAIRES);

    // Filtrer le tableau pour supprimer le commentaire avec l?ID donné
    $commentaires = array_filter($commentaires, function($com) use ($idCom) {
        return (int)$com['id'] !== (int)$idCom;
    });

    // Réindexer le tableau pour éviter les trous dans les clés
    $commentaires = array_values($commentaires);

    // Enregistrer les modifications dans le fichier JSON
    sauvegarderHistorique(BDCOMMENTAIRES, $commentaires);
}
?>