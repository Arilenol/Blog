<?php
/*
 
Fonctions commentaires — SQLite (PDO)
Table: commentaire(id,description,created_at,article_id,user_id)
Nécessite $_SESSION['username'] = email connecté pour ajouter.*/

function ajouterCommentaire(PDO $conn, int $articleId, int $userId, string $texte): bool {
    $st = $conn->prepare("
        INSERT INTO commentaire(description, article_id, user_id)
        VALUES (?, ?, ?)
    ");
    return $st->execute([trim($texte), $articleId, $userId]);
}

/*
 
Liste des commentaires d’un article.
Retourne: id, auteur (pseudo), commentaire (description), date (YYYY-MM-DD)*/
function getCommentaires(PDO $conn, int $idArticle): array {
    $sql = "
        SELECT c.id,
               u.pseudo AS auteur,
               c.description AS commentaire,
               date(c.created_at) AS date
        FROM commentaire c
        JOIN user u ON u.id = c.user_id
        WHERE c.article_id = ?
        ORDER BY c.created_at ASC, c.id ASC
    ";
    $st = $conn->prepare($sql);
    $st->execute([$idArticle]);
    return $st->fetchAll(PDO::FETCH_ASSOC);
}
