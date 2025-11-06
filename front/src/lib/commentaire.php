<?php
require_once 'fonction.php';
require_once 'user.php';
define('BDCOMMENTAIRES', '../../testCommentaires.json');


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




function getCommentaires($idArticle) {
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




?>