<?php
/**
 * Fonctions Article – version SQLite (PDO)
 * Nécessite une connexion PDO SQLite dans $conn (via sw/config.php)
 *
 * Schéma attendu :
 *  - user(id, pseudo, email, mdp, admin, created_at)
 *  - article(id, titre, sujet, date_publication, user_id, type)  -- type TEXT: 'film' | 'série'
 *  - categorie(id, nom)
 *  - article_categorie(article_id, categorie_id)
 *  - commentaire(id, description, created_at, article_id, user_id)
 */

/**
 * Recherche des articles dont le titre ou le sujet contient le mot-clé.
 * Retourne une liste de {id, titre, auteur, type}.
 */
function searchArticle(PDO $conn, string $searchTerm): array {
    $search = '%' . trim($searchTerm) . '%';

    $sql = "
        SELECT a.id,
               a.titre,
               u.pseudo AS auteur,
               a.type
        FROM article a
        JOIN user u ON u.id = a.user_id
        WHERE a.titre LIKE :q COLLATE NOCASE
           OR a.sujet LIKE :q COLLATE NOCASE
        ORDER BY a.date_publication DESC, a.id DESC
    ";
    $st = $conn->prepare($sql);
    $st->bindValue(':q', $search);
    $st->execute();
    return $st->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Récupère un article complet par id, avec auteur et catégories.
 * Retourne null si introuvable.
 */
function getArticle(PDO $conn, int $id): ?array {
    $sql = "
        SELECT a.id,
               a.titre,
               a.sujet        AS description,
               a.date_publication,
               a.types,
               u.pseudo       AS auteur,
               u.email        AS emailAuteur,
               a.user_id
        FROM article a
        JOIN user u ON u.id = a.user_id
        WHERE a.id = ?
        LIMIT 1
    ";
    $st = $conn->prepare($sql);
    $st->execute([$id]);
    $article = $st->fetch(PDO::FETCH_ASSOC);
    if (!$article) return null;

    // Catégories associées
    $sqlCat = "
        SELECT c.id, c.nom
        FROM categorie c
        JOIN article_categorie ac ON ac.categorie_id = c.id
        WHERE ac.article_id = ?
        ORDER BY c.nom ASC
    ";
    $stC = $conn->prepare($sqlCat);
    $stC->execute([$id]);
    $cats = $stC->fetchAll(PDO::FETCH_ASSOC);

    $article['categories'] = $cats; // ex: [['id'=>1,'nom'=>'Drame'], ...]
    return $article;
}

/**
 * Supprime un article par id.
 * Si les clés étrangères ON DELETE CASCADE sont actives, les liaisons/commentaires suivent.
 */
function supprimerArticle(PDO $conn, int $id): bool {
    // Optionnel : s’assurer que les FK sont actives (en général activées dans config.php)
    $conn->exec("PRAGMA foreign_keys = ON;");

    $st = $conn->prepare("DELETE FROM article WHERE id = ?");
    return $st->execute([$id]);
}

/**
 * Retourne un extrait (10 premiers mots) du sujet d’un article.
 * Chaîne vide si introuvable.
 */
function getDescriptionPreview(PDO $conn, int $id): string {
    $st = $conn->prepare("SELECT sujet FROM article WHERE id = ?");
    $st->execute([$id]);
    $sujet = $st->fetchColumn();
    if ($sujet === false || $sujet === null) return '';

    $texte = trim(strip_tags((string)$sujet));
    if ($texte === '') return '';

    $mots = preg_split('/\s+/', $texte);
    if (!$mots) return '';

    if (count($mots) > 10) {
        return implode(' ', array_slice($mots, 0, 10)) . '...';
    }
    return implode(' ', $mots);
}

/**
 
Catégories associées à un article.
Retourne un tableau de lignes: ['id' => int, 'nom' => string] */
function getCategoriesOfArticle(PDO $conn, int $id): array {
    $sql = "
        SELECT c.id, c.nom
        FROM categorie c
        INNER JOIN article_categorie ac ON ac.categorie_id = c.id
        WHERE ac.article_id = ?
        ORDER BY c.nom ASC
    ";
    $st = $conn->prepare($sql);
    $st->execute([$id]);
    return $st->fetchAll(PDO::FETCH_ASSOC);
}

/**
 
Liste de synopsis (50 mots) des articles, triés par date desc.
Retourne un tableau de lignes :
[
'id'               => int,
'titre'            => string,
'auteur'           => string,   // pseudo
'user_id'          => int,
'date_publication' => string,   // 'YYYY-MM-DD HH:MM:SS'
'description'      => string,   // 50 mots max + "..."
'type'             => string    // 'film' | 'série' (ou texte libre)
]*/
function synopsis(PDO $conn): array {
    $sql = "
        SELECT a.id,
               a.titre,
               a.sujet            AS description,
               a.date_publication,
               COALESCE(a.types, '') AS type,
               u.pseudo           AS auteur,
               u.id               AS user_id
        FROM article a
        JOIN user u ON u.id = a.user_id
        ORDER BY a.date_publication DESC, a.id DESC
    ";
    $st = $conn->prepare($sql);
    $st->execute();
    $rows = $st->fetchAll(PDO::FETCH_ASSOC);

    $resultats = [];
    foreach ($rows as $r) {
        // Nettoyage et résumé 50 mots
        $texte = (string)($r['description'] ?? '');
        $texte = strip_tags($texte);                 // enlève le HTML
        $texte = preg_replace('/\s+/u', ' ', $texte); // normalise espaces
        $mots  = $texte !== '' ? preg_split('/\s+/u', trim($texte)) : [];

        if ($mots && count($mots) > 50) {
            $resume = implode(' ', array_slice($mots, 0, 50)) . '...';
        } else {
            $resume = $texte;
        }

        $resultats[] = [
            'id'               => (int)$r['id'],
            'titre'            => (string)$r['titre'],
            'auteur'           => (string)$r['auteur'],
            'user_id'          => (int)$r['user_id'],
            'date_publication' => (string)$r['date_publication'],
            'description'      => $resume,
            'type'             => (string)$r['type'],
        ];
    }
    return $resultats;
}

/**
 
Compte le nombre d’articles écrits par un utilisateur.*/
function countArticlesByUser(PDO $conn, int $userId): int {
    $sql = "SELECT COUNT(*) FROM article WHERE user_id = ?";
    $st = $conn->prepare($sql);
    $st->execute([$userId]);
    return (int)$st->fetchColumn();
}

function addArticle(PDO $conn, int $userId, string $title, string $content, string $type, array $categories): bool {
    try {
        $conn->beginTransaction();

        // Insère l'article
        $sql = "INSERT INTO article (titre, sujet, date_publication, user_id, type)
                VALUES (?, ?, datetime('now'), ?, ?)";
        $st = $conn->prepare($sql);
        $st->execute([$title, $content, $userId, $type]);

        $articleId = (int)$conn->lastInsertId();

        // Associe les catégories
        $sqlCat = "INSERT INTO article_categorie (article_id, categorie_id) VALUES (?, ?)";
        $stCat = $conn->prepare($sqlCat);
        foreach ($categories as $catId) {
            $stCat->execute([$articleId, (int)$catId]);
        }

        $conn->commit();
        return true;
    } catch (Throwable $e) {
        if ($conn->inTransaction()) $conn->rollBack();
        return false;
    }
}