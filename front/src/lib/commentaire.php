<?php
/*
 
Fonctions commentaires — SQLite (PDO)
Table: commentaire(id,description,created_at,article_id,user_id)
Nécessite $_SESSION['username'] = email connecté pour ajouter.*/

function ajouterCommentaire(PDO $conn, int $article_id, string $texte): bool {
    if (!isset($_SESSION['username'])) {
        return false;
    }

    // Récupérer l'user_id et le pseudo de l’auteur
    $st = $conn->prepare("SELECT id, pseudo FROM user WHERE email = ?");
    $st->execute([$_SESSION['username']]);
    $u = $st->fetch(PDO::FETCH_ASSOC);
    if (!$u) return false;

    // Vérifier que l’article existe
    $stA = $conn->prepare("SELECT 1 FROM article WHERE id = ?");
    $stA->execute([$article_id]);
    if (!$stA->fetchColumn()) return false;

    // Insérer le commentaire
    $sql = "INSERT INTO commentaire (description, created_at, article_id, user_id)
            VALUES (?, datetime('now'), ?, ?)";
    $stC = $conn->prepare($sql);
    return $stC->execute([trim($texte), $article_id, (int)$u['id']]);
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
