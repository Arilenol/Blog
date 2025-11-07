<?php
/**
 * createUser
 *
 * Description: Créer un utilisateur (version paramétrée).
 * Signature: function createUser(PDO $conn, string $email, string $mdp, string $pseudo)
 * Source: user.php
 *
 * @param mixed $conn
 * @param mixed $email
 * @param mixed $mdp
 * @param mixed $pseudo
 * @return mixed
 */
function createUser(PDO $conn, string $email, string $mdp, string $pseudo): bool {
    $sql = "INSERT INTO user (email, mdp, pseudo, admin, created_at) VALUES (?, ?, ?, 0, NOW())";
    $st  = $conn->prepare($sql);
    return $st->execute([$email, $mdp, $pseudo]);
}

/**
 * createUserFromSession
 *
 * Description: Variante qui lit depuis $_SESSION (si tu y tiens).
 * Signature: function createUserFromSession(PDO $conn)
 * Source: user.php
 *
 * @param mixed $conn
 * @return mixed
 */
function createUserFromSession(PDO $conn): bool {
    if (!isset($_SESSION['email'], $_SESSION['mdp'], $_SESSION['pseudo'])) {
        return false;
    }
    return createUser($conn, $_SESSION['email'], $_SESSION['mdp'], $_SESSION['pseudo']);
}

/**
 * editUser
 *
 * Description: Modifier un utilisateur (email, mdp, pseudo) par id.
 * Signature: function editUser(PDO $conn, int $id, string $email, string $mdp, string $pseudo)
 * Source: user.php
 *
 * @param mixed $conn
 * @param mixed $id
 * @param mixed $email
 * @param mixed $mdp
 * @param mixed $pseudo
 * @return mixed
 */
function editUser(PDO $conn, int $id, string $email, string $mdp, string $pseudo): bool {
    $sql = "UPDATE user SET email = ?, mdp = ?, pseudo = ? WHERE id = ?";
    $st  = $conn->prepare($sql);
    return $st->execute([$email, $mdp, $pseudo, $id]);
}

/**
 * deleteUser
 *
 * Description: Supprimer un utilisateur par id.
 * Signature: function deleteUser(PDO $conn, int $id)
 * Source: user.php
 *
 * @param mixed $conn
 * @param mixed $id
 * @return mixed
 */
function deleteUser(PDO $conn, int $id): bool {
    try {
        $conn->beginTransaction();

        // 1) Supprimer les commentaires que cet utilisateur a écrits (sur n’importe quel article)
        $sql = "DELETE FROM commentaire WHERE user_id = ?";
        $st  = $conn->prepare($sql);
        $st->execute([$id]);

        // 2) Supprimer les commentaires qui sont sur ses articles
        $sql = "DELETE c FROM commentaire c
                JOIN article a ON c.article_id = a.id
                WHERE a.user_id = ?";
        $st  = $conn->prepare($sql);
        $st->execute([$id]);

        // 3) Supprimer les liens de catégories de ses articles
        $sql = "DELETE ac FROM article_categorie ac
                JOIN article a ON ac.article_id = a.id
                WHERE a.user_id = ?";
        $st  = $conn->prepare($sql);
        $st->execute([$id]);

        // 4) Supprimer ses articles
        $sql = "DELETE FROM article WHERE user_id = ?";
        $st  = $conn->prepare($sql);
        $st->execute([$id]);

        // 5) Supprimer l'utilisateur
        $sql = "DELETE FROM user WHERE id = ?";
        $st  = $conn->prepare($sql);
        $ok  = $st->execute([$id]);

        $conn->commit();
        return $ok;
    } catch (Throwable $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        // optionnel : error_log($e->getMessage());
        return false;
    }
}

/**
 * userExists
 *
 * Description: Vérifier existence utilisateur par email.
 * Signature: function userExists(PDO $conn, string $email)
 * Source: user.php
 *
 * @param mixed $conn
 * @param mixed $email
 * @return mixed
 */
function userExists(PDO $conn, string $email): bool {
    $sql = "SELECT COUNT(*) FROM user WHERE email = ?";
    $st  = $conn->prepare($sql);
    $st->execute([$email]);
    return (int)$st->fetchColumn() > 0;
}

/**
 * pwdCorrect
 *
 * Description: Mot de passe en clair (comparaison time-safe) — login par email uniquement.
 * Signature: function pwdCorrect(PDO $conn, string $email, string $password)
 * Source: user.php
 *
 * @param mixed $conn
 * @param mixed $email
 * @param mixed $password
 * @return mixed
 */
function pwdCorrect(PDO $conn, string $email, string $password): bool {
    $sql = "SELECT mdp FROM user WHERE email = ? LIMIT 1";
    $st  = $conn->prepare($sql);
    $st->execute([$email]);
    $stored = $st->fetchColumn();
    if ($stored === false) return false;
    return hash_equals((string)$stored, (string)$password);
}

/**
 * searchUser
 *
 * Description: Recherche d'utilisateur par pseudo (et email) avec LIKE
 * Signature: function searchUser(PDO $conn, string $recherche)
 * Source: user.php
 *
 * @param mixed $conn
 * @param mixed $recherche
 * @return mixed
 */
function searchUser(PDO $conn, string $recherche): array {
    $like = '%' . $recherche . '%';
    $sql  = "SELECT id, pseudo, email
             FROM user
             WHERE pseudo LIKE ? OR email LIKE ?
             ORDER BY pseudo ASC";
    $st = $conn->prepare($sql);
    $st->execute([$like, $like]);
    return $st->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * getUser
 *
 * Description: Fonction liée à user. Interagit avec la base de données (SELECT). Prépare et exécute des requêtes SQL (PDO). Récupère un enregistrement unique. Récupère des informations.
 * Signature: function getUser(PDO $conn, int $id)
 * Source: user.php
 *
 * @param mixed $conn
 * @param mixed $id
 * @return mixed
 */
function getUser(PDO $conn, int $id): ?array {
    $sql = "SELECT id, pseudo, email, mdp, admin, created_at 
            FROM user 
            WHERE id = ?";
    $st = $conn->prepare($sql);
    $st->execute([$id]);
    $user = $st->fetch(PDO::FETCH_ASSOC);
    return $user ?: null;
}

/**
 * getPseudo
 *
 * Description: Fonction liée à user. Interagit avec la base de données (SELECT). Prépare et exécute des requêtes SQL (PDO). Récupère des informations.
 * Signature: function getPseudo(PDO $conn, int $id)
 * Source: user.php
 *
 * @param mixed $conn
 * @param mixed $id
 * @return mixed
 */
function getPseudo(PDO $conn, int $id): ?string {
    $sql = "SELECT pseudo FROM user WHERE id = ?";
    $st = $conn->prepare($sql);
    $st->execute([$id]);
    $pseudo = $st->fetchColumn();
    return $pseudo ?: null;
}

/**
 * getPseudoByemail
 *
 * Description: Fonction liée à user. Interagit avec la base de données (SELECT). Prépare et exécute des requêtes SQL (PDO). Récupère des informations.
 * Signature: function getPseudoByemail(PDO $conn, string $email)
 * Source: user.php
 *
 * @param mixed $conn
 * @param mixed $email
 * @return mixed
 */
function getPseudoByemail(PDO $conn, string $email): ?string {
    $sql = "SELECT pseudo FROM user WHERE email = ?";
    $st = $conn->prepare($sql);
    $st->execute([$email]);
    $pseudo = $st->fetchColumn();
    return $pseudo ?: null;
}

/**
 * isAdmin
 *
 * Description: Fonction liée à user. Interagit avec la base de données (SELECT). Prépare et exécute des requêtes SQL (PDO).
 * Signature: function isAdmin(PDO $conn, string $email)
 * Source: user.php
 *
 * @param mixed $conn
 * @param mixed $email
 * @return mixed
 */
function isAdmin(PDO $conn, string $email): bool {
    $sql = "SELECT admin FROM user WHERE email = ?";
    $st = $conn->prepare($sql);
    $st->execute([$email]);
    $isAdmin = $st->fetchColumn();

    return (int)$isAdmin === 1;
}

/**
 * newComment
 *
 * Description: Ajouter un commentaire (texte + article_id + user_id)
 * Signature: function newComment(PDO $conn, string $texte, int $article_id, int $user_id)
 * Source: commentaire.php
 *
 * @param mixed $conn
 * @param mixed $texte
 * @param mixed $article_id
 * @param mixed $user_id
 * @return mixed
 */
function newComment(PDO $conn, string $texte, int $article_id, int $user_id): bool {
    $sql = "INSERT INTO commentaire (description, created_at, article_id, user_id)
            VALUES (?, NOW(), ?, ?)";
    $st  = $conn->prepare($sql);
    return $st->execute([$texte, $article_id, $user_id]);
}

/**
 * deleteComment
 *
 * Description: Supprimer un commentaire par id
 * Signature: function deleteComment(PDO $conn, int $id_comment)
 * Source: commentaire.php
 *
 * @param mixed $conn
 * @param mixed $id_comment
 * @return mixed
 */
function deleteComment(PDO $conn, int $id_comment): bool {
    $sql = "DELETE FROM commentaire WHERE id = ?";
    $st  = $conn->prepare($sql);
    return $st->execute([$id_comment]);
}

/**
 * getCommentaires
 *
 * Description: Fonction liée à commentaire. Interagit avec la base de données (SELECT). Prépare et exécute des requêtes SQL (PDO). Récupère une liste de résultats. Récupère des informations.
 * Signature: function getCommentaires(PDO $conn, int $idArticle)
 * Source: commentaire.php
 *
 * @param mixed $conn
 * @param mixed $idArticle
 * @return mixed
 */
function getCommentaires(PDO $conn, int $idArticle): array {
    $sql = "
        SELECT 
            c.id,
            u.pseudo AS auteur,
            c.description AS commentaire,
            c.created_at AS date
        FROM commentaire c
        JOIN user u ON c.user_id = u.id
        WHERE c.article_id = ?
        ORDER BY c.created_at ASC, c.id ASC
    ";

    $st = $conn->prepare($sql);
    $st->execute([$idArticle]);
    return $st->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * getCategories
 *
 * Description: Catégories
 * Signature: function getCategories(PDO $conn)
 * Source: categories.php
 *
 * @param mixed $conn
 * @return mixed
 */
function getCategories(PDO $conn): array
{
    $sql = "SELECT id, nom_categorie FROM categorie ORDER BY nom_categorie ASC";
    $st  = $conn->prepare($sql);
    $st->execute();
    return $st->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * getCategoriesFromIds
 *
 * Description: Fonction liée à categories. Interagit avec la base de données (SELECT). Récupère une liste de résultats. Récupère des informations.
 * Signature: function getCategoriesFromIds(PDO $conn, array $ids)
 * Source: categories.php
 *
 * @param mixed $conn
 * @param mixed $ids
 * @return mixed
 */
function getCategoriesFromIds(PDO $conn, array $ids): array
{
    if (empty($ids)) return [];

    $in = implode(',', $ids); // pas de prepare ici car ce sont des entiers contrôlés
    $sql = "SELECT nom FROM categorie WHERE id IN ($in)";
    $res = $conn->query($sql);

    return $res ? $res->fetchAll(PDO::FETCH_COLUMN) : [];
}

/**
 * insertCategorie
 *
 * Description: Fonction liée à categories. Interagit avec la base de données (INSERT). Prépare et exécute des requêtes SQL (PDO). Crée/ajoute un nouvel enregistrement.
 * Signature: function insertCategorie(PDO $conn, string $nom)
 * Source: categories.php
 *
 * @param mixed $conn
 * @param mixed $nom
 * @return mixed
 */
function insertCategorie(PDO $conn, string $nom): bool {
    $sql = "INSERT INTO categorie (nom) VALUES (?)";
    $st  = $conn->prepare($sql);
    return $st->execute([$nom]);
}

/**
 * deleteCategorie
 *
 * Description: Fonction liée à categories. Interagit avec la base de données (DELETE). Prépare et exécute des requêtes SQL (PDO). Supprime un enregistrement.
 * Signature: function deleteCategorie(PDO $conn, int $idCat)
 * Source: categories.php
 *
 * @param mixed $conn
 * @param mixed $idCat
 * @return mixed
 */
function deleteCategorie(PDO $conn, int $idCat): bool {
    try {
        $conn->beginTransaction();

        // Supprimer les liens article-catégorie
        $sql = "DELETE FROM article_categorie WHERE categorie_id = ?";
        $st  = $conn->prepare($sql);
        $st->execute([$idCat]);

        // Supprimer la catégorie
        $sql = "DELETE FROM categorie WHERE id = ?";
        $st  = $conn->prepare($sql);
        $ok  = $st->execute([$idCat]);

        $conn->commit();
        return $ok;
    } catch (Throwable $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        return false;
    }
}

/**
 * search
 *
 * Description: Recherche : au moins un des mots présent dans titre/sujet/auteur (accent/casse insensible)
 * Signature: function search(PDO $conn, string $requete)
 * Source: article.php
 *
 * @param mixed $conn
 * @param mixed $requete
 * @return mixed
 */
function search(PDO $conn, string $requete): array {
    $mots = preg_split('/\s+/', trim($requete));
    if (!$mots || $mots === ['']) return [];

    $conditions = [];
    foreach ($mots as $i => $mot) {
        $conditions[] = "(
            a.titre COLLATE utf8mb4_general_ci LIKE :mot$i
         OR a.sujet COLLATE utf8mb4_general_ci LIKE :mot$i
         OR u.pseudo COLLATE utf8mb4_general_ci LIKE :mot$i
        )";
    }
    $where = implode(' OR ', $conditions);

    $sql = "
        SELECT a.id,
               a.titre,
               a.sujet AS description,
               a.date_publication,
               u.pseudo AS auteur,
               COUNT(c.id) AS nb_commentaires
        FROM article a
        JOIN user u ON a.user_id = u.id
        LEFT JOIN commentaire c ON c.article_id = a.id
        WHERE $where
        GROUP BY a.id, a.titre, a.sujet, a.date_publication, u.pseudo
        ORDER BY a.date_publication DESC
    ";

    $st = $conn->prepare($sql);
    foreach ($mots as $i => $mot) {
        $st->bindValue(":mot$i", '%' . $mot . '%');
    }
    $st->execute();
    return $st->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * newArticle
 *
 * Description: Fonction liée à article. Interagit avec la base de données (INSERT). Prépare et exécute des requêtes SQL (PDO).
 * Signature: function newArticle(PDO $conn, string $titre, string $sujet, int $user_id, int $film, array $categorie_ids)
 * Source: article.php
 *
 * @param mixed $conn
 * @param mixed $titre
 * @param mixed $sujet
 * @param mixed $user_id
 * @param mixed $film
 * @param mixed $categorie_ids
 * @return mixed
 */
function newArticle(PDO $conn, string $titre, string $sujet, int $user_id, int $film, array $categorie_ids) {
    try {
        $conn->beginTransaction();

        // 1) Insert article
        $sqlA = "INSERT INTO article (titre, sujet, date_publication, user_id, Film)
                 VALUES (?, ?, NOW(), ?, ?)";
        $stA = $conn->prepare($sqlA);
        $stA->execute([$titre, $sujet, $user_id, $film]);

        // ID de l'article créé
        $article_id = (int)$conn->lastInsertId();

        // 2) Insert liens article_categorie (si liste fournie)
        if (!empty($categorie_ids)) {
            $sqlAC = "INSERT INTO article_categorie (article_id, categorie_id) VALUES (?, ?)";
            $stAC  = $conn->prepare($sqlAC);

            foreach ($categorie_ids as $cat_id) {
                $stAC->execute([$article_id, (int)$cat_id]);
            }
        }

        $conn->commit();
        return $article_id;
    } catch (Throwable $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        return false;
    }
}

/**
 * listArticleByAuthor
 *
 * Description: Tous les articles d'un auteur
 * Signature: function listArticleByAuthor(PDO $conn, int $id)
 * Source: article.php
 *
 * @param mixed $conn
 * @param mixed $id
 * @return mixed
 */
function listArticleByAuthor(PDO $conn, int $id): array {
    $sql = "SELECT a.id, a.titre, a.date_publication, a.user_id
            FROM article a
            JOIN user u ON a.user_id = u.id
            WHERE u.id = ?
            ORDER BY a.date_publication DESC";
    $st = $conn->prepare($sql);
    $st->execute([$id]);
    return $st->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * getArticleWithComments
 *
 * Description: Article + commentaires (tableau associatif)
 * Signature: function getArticleWithComments(PDO $conn, int $id)
 * Source: article.php
 *
 * @param mixed $conn
 * @param mixed $id
 * @return mixed
 */
function getArticleWithComments(PDO $conn, int $id): ?array {
    $sqlArticle = "
        SELECT a.id,
               a.titre,
               a.sujet AS description,
               a.date_publication,
               u.pseudo AS auteur,
               COUNT(c.id) AS nb_commentaires
        FROM article a
        JOIN user u ON u.id = a.user_id
        LEFT JOIN commentaire c ON c.article_id = a.id
        WHERE a.id = ?
        GROUP BY a.id, a.titre, a.sujet, a.date_publication, u.pseudo
    ";
    $stA = $conn->prepare($sqlArticle);
    $stA->execute([$id]);
    $article = $stA->fetch(PDO::FETCH_ASSOC);
    if (!$article) return null;

    $sqlCom = "
        SELECT c.id,
               c.description,
               c.created_at,
               uc.pseudo AS auteur
        FROM commentaire c
        JOIN user uc ON uc.id = c.user_id
        WHERE c.article_id = ?
        ORDER BY c.created_at ASC, c.id ASC
    ";
    $stC = $conn->prepare($sqlCom);
    $stC->execute([$id]);
    $commentaires = $stC->fetchAll(PDO::FETCH_ASSOC);

    return [
        'id'               => (int)$article['id'],
        'titre'            => $article['titre'],
        'description'      => $article['description'],
        'date_publication' => $article['date_publication'],
        'auteur'           => $article['auteur'],
        'nb_commentaires'  => (int)$article['nb_commentaires'],
        'commentaires'     => $commentaires
    ];
}

/**
 * getArticleList
 *
 * Description: Liste des couples titre => auteur
 * Signature: function getArticleList(PDO $conn)
 * Source: article.php
 *
 * @param mixed $conn
 * @return mixed
 */
function getArticleList(PDO $conn): array {
    $sql = "SELECT a.titre, u.pseudo
            FROM article a
            JOIN user u ON a.user_id = u.id
            ORDER BY a.date_publication DESC";
    $st = $conn->prepare($sql);
    $st->execute();
    $rows = $st->fetchAll(PDO::FETCH_ASSOC);

    $liste = [];
    foreach ($rows as $row) {
        $liste[$row['titre']] = $row['pseudo'];
    }
    return $liste;
}

/**
 * getUserByArticle
 *
 * Description: Fonction liée à user. Interagit avec la base de données (SELECT). Prépare et exécute des requêtes SQL (PDO). Récupère un enregistrement unique. Récupère des informations.
 * Signature: function getUserByArticle(PDO $conn, int $id_article)
 * Source: article.php
 *
 * @param mixed $conn
 * @param mixed $id_article
 * @return mixed
 */
function getUserByArticle(PDO $conn, int $id_article): ?array {
    $sql = "
        SELECT u.email
        FROM article a
        JOIN user u ON a.user_id = u.id
        WHERE a.id = ?
    ";

    $st = $conn->prepare($sql);
    $st->execute([$id_article]);
    $user = $st->fetch(PDO::FETCH_ASSOC);

    return $user ?: null; // renvoie null si aucun résultat
}

/**
 * sortArticles
 *
 * Description: Tri par date ou nb_commentaires
 * Signature: function sortArticles(     PDO $conn,     bool $TridateASC = false,     bool $TridateDESC = false,     bool $Tricommentaire = false,     bool $TriCommentDESC = false )
 * Source: article.php
 *
 * @param mixed $conn
 * @param mixed $TridateASC
 * @param mixed $TridateDESC
 * @param mixed $Tricommentaire
 * @param mixed $TriCommentDESC
 * @return mixed
 */
function sortArticles(
    PDO $conn,
    bool $TridateASC = false,
    bool $TridateDESC = false,
    bool $Tricommentaire = false,
    bool $TriCommentDESC = false
): array {
    $orderBy = "ORDER BY a.date_publication DESC";
    if ($TridateASC) {
        $orderBy = "ORDER BY a.date_publication ASC";
    } elseif ($TridateDESC) {
        $orderBy = "ORDER BY a.date_publication DESC";
    } elseif ($Tricommentaire) {
        $orderBy = "ORDER BY nb_commentaires ASC";
    } elseif ($TriCommentDESC) {
        $orderBy = "ORDER BY nb_commentaires DESC";
    }

    $sql = "
        SELECT a.id,
               a.titre, 
               u.pseudo,
               a.date_publication,
               COUNT(c.id) AS nb_commentaires
        FROM article a
        JOIN user u ON a.user_id = u.id
        LEFT JOIN commentaire c ON a.id = c.article_id
        GROUP BY a.id, a.titre, u.pseudo, a.date_publication
        $orderBy
    ";

    $st = $conn->prepare($sql);
    $st->execute();
    return $st->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * synopsis
 *
 * Description: Liste de synopsis (50 mots), ordre par date desc
 * Signature: function synopsis(PDO $conn)
 * Source: article.php
 *
 * @param mixed $conn
 * @return mixed
 */
function synopsis(PDO $conn): array {
    $sql = "
        SELECT a.id,
               a.titre,
               a.sujet AS description,
               a.date_publication,
               u.pseudo AS auteur,
               a.user_id,
               a.type
        FROM article a
        JOIN user u ON a.user_id = u.id
        ORDER BY a.date_publication DESC
    ";
    $st = $conn->prepare($sql);
    $st->execute();
    $articles = $st->fetchAll(PDO::FETCH_ASSOC);

    $resultats = [];
    foreach ($articles as $article) {
        $texte        = strip_tags($article['description']);
        $mots         = preg_split('/\s+/', trim($texte));
        $premiersMots = array_slice($mots, 0, 50);
        $resume       = implode(' ', $premiersMots);
        if (count($mots) > 50) $resume .= '...';

        $resultats[] = [
            'id'               => (int)$article['id'],
            'titre'            => $article['titre'],
            'auteur'           => $article['auteur'],
            'date_publication' => $article['date_publication'],
            'description'      => $resume,
            'user_id' =>$article['user_id'],
            'type'=> $article['type']
        ];
    }
    return $resultats;
}

/**
 * deleteArticle
 *
 * Description: Supprimer un article (cascade manuelle : lien catégories + commentaires + article)
 * Signature: function deleteArticle(PDO $conn, int $id_article)
 * Source: article.php
 *
 * @param mixed $conn
 * @param mixed $id_article
 * @return mixed
 */
function deleteArticle(PDO $conn, int $id_article): bool {

    $sql = "DELETE FROM article_categorie WHERE article_id = ?";
    $st  = $conn->prepare($sql);
    $st->execute([$id_article]);

    // 2) commentaires
    $sql = "DELETE FROM commentaire WHERE article_id = ?";
    $st  = $conn->prepare($sql);
    $st->execute([$id_article]);

    // 3) article
    $sql = "DELETE FROM article WHERE id = ?";
    $st  = $conn->prepare($sql);
    return $st->execute([$id_article]);
}

/**
 * getArticlesByCategorie
 *
 * Description: Fonction liée à categorie. Interagit avec la base de données (SELECT). Prépare et exécute des requêtes SQL (PDO). Récupère une liste de résultats. Récupère des informations.
 * Signature: function getArticlesByCategorie(PDO $conn, int $categorie_id)
 * Source: article.php
 *
 * @param mixed $conn
 * @param mixed $categorie_id
 * @return mixed
 */
function getArticlesByCategorie(PDO $conn, int $categorie_id): array {
    $sql = "
        SELECT a.id,
               a.titre,
               a.sujet AS description,
               a.date_publication,
               u.pseudo AS auteur
        FROM article a
        JOIN user u ON a.user_id = u.id
        JOIN article_categorie ac ON ac.article_id = a.id
        WHERE ac.categorie_id = ?
        ORDER BY a.date_publication DESC
    ";

    $st = $conn->prepare($sql);
    $st->execute([$categorie_id]);
    $articles = $st->fetchAll(PDO::FETCH_ASSOC);

    $resultats = [];

    foreach ($articles as $article) {
        // Extrait un résumé de 50 mots
        $texte        = strip_tags($article['description']);
        $mots         = preg_split('/\s+/', trim($texte));
        $premiersMots = array_slice($mots, 0, 50);
        $resume       = implode(' ', $premiersMots);
        if (count($mots) > 50) $resume .= '...';

        $resultats[] = [
            'id'               => (int)$article['id'],
            'titre'            => $article['titre'],
            'auteur'           => $article['auteur'],
            'date_publication' => $article['date_publication'],
            'description'      => $resume
        ];
    }

    return $resultats;
}

/**
 * deleteCategorieArticle
 *
 * Description: Fonction liée à categorie. Interagit avec la base de données (DELETE). Prépare et exécute des requêtes SQL (PDO). Supprime un enregistrement.
 * Signature: function deleteCategorieArticle(PDO $conn, int $idCat, int $idArticle)
 * Source: article.php
 *
 * @param mixed $conn
 * @param mixed $idCat
 * @param mixed $idArticle
 * @return mixed
 */
function deleteCategorieArticle(PDO $conn, int $idCat, int $idArticle): bool {
    $sql = "DELETE FROM article_categorie WHERE categorie_id = ? AND article_id = ?";
    $st  = $conn->prepare($sql);
    return $st->execute([$idCat, $idArticle]);
}

/**
 * insertCategorieArticle
 *
 * Description: Fonction liée à categorie. Interagit avec la base de données (INSERT). Prépare et exécute des requêtes SQL (PDO). Crée/ajoute un nouvel enregistrement.
 * Signature: function insertCategorieArticle(PDO $conn, int $idCat, int $idArticle)
 * Source: article.php
 *
 * @param mixed $conn
 * @param mixed $idCat
 * @param mixed $idArticle
 * @return mixed
 */
function insertCategorieArticle(PDO $conn, int $idCat, int $idArticle): bool {
    $sql = "INSERT INTO article_categorie (categorie_id, article_id) VALUES (?, ?)";
    $st  = $conn->prepare($sql);
    return $st->execute([$idCat, $idArticle]);
}

/**
 * modifTextArticle
 *
 * Description: Fonction liée à article. Interagit avec la base de données (UPDATE). Prépare et exécute des requêtes SQL (PDO).
 * Signature: function modifTextArticle(PDO $conn, string $nouvText, int $idArticle)
 * Source: article.php
 *
 * @param mixed $conn
 * @param mixed $nouvText
 * @param mixed $idArticle
 * @return mixed
 */
function modifTextArticle(PDO $conn, string $nouvText, int $idArticle): bool {
    $sql = "UPDATE article SET sujet = ? WHERE id = ?";
    $st  = $conn->prepare($sql);
    return $st->execute([$nouvText, $idArticle]);
}

/**
 * getCategoriesOfArticle
 *
 * Description: Fonction liée à categories. Interagit avec la base de données (SELECT). Prépare et exécute des requêtes SQL (PDO). Récupère une liste de résultats. Récupère des informations.
 * Signature: function getCategoriesOfArticle(PDO $conn, int $idArticle)
 * Source: article.php
 *
 * @param mixed $conn
 * @param mixed $idArticle
 * @return mixed
 */
function getCategoriesOfArticle(PDO $conn, int $idArticle): array {
    $sql = "SELECT c.id, c.nom
            FROM categorie c
            JOIN article_categorie ac ON c.id = ac.categorie_id
            WHERE ac.article_id = ?
            ORDER BY c.nom ASC";
    $st = $conn->prepare($sql);
    $st->execute([$idArticle]);
    return $st->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * getCategoriesNotArticle
 *
 * Description: Fonction liée à categories. Interagit avec la base de données (SELECT). Prépare et exécute des requêtes SQL (PDO). Récupère une liste de résultats. Récupère des informations.
 * Signature: function getCategoriesNotArticle(PDO $conn, int $idArticle)
 * Source: article.php
 *
 * @param mixed $conn
 * @param mixed $idArticle
 * @return mixed
 */
function getCategoriesNotArticle(PDO $conn, int $idArticle): array {
    $sql = "SELECT c.id, c.nom
            FROM categorie c
            WHERE c.id NOT IN (
                SELECT categorie_id FROM article_categorie WHERE article_id = ?
            )
            ORDER BY c.nom ASC";
    $st = $conn->prepare($sql);
    $st->execute([$idArticle]);
    return $st->fetchAll(PDO::FETCH_ASSOC);
}
