<?php
require_once 'config.php';

function createUser(PDO $conn){
		$sql = "INSERT INTO user (email,mdp,pseudo,admin,created_at) VALUES(?,?,?,0,NOW());";
		$st = $conn->prepare($sql);
		$st->bindParam(1, $_SESSION['email']);
		$st->bindParam(2, $_SESSION['mdp']);
		$st->bindParam(3, $_SESSION['pseudo']);
		$st->execute();
	}

function userExists(PDO $conn, $email):bool {
    $sql = "SELECT COUNT(*) FROM user WHERE email = ?";
    $st = $conn->prepare($sql);
    $st->execute([$email]);
    $count = $st->fetchColumn();
    return $count > 0;
} 

function pwdCorrect(PDO $conn, $email,$password):bool {
    if(userExists($conn,$email)){
        $sql = "SELECT mdp FROM user WHERE email = ?";
   		$st = $conn->prepare($sql);
    	$st->execute([$email]);
        $pwd= $st->fetchColumn();
        return $pwd===$password;     
    }
        return false ;
}

function getArticleList(PDO $conn): array {
    $sql = "SELECT a.titre, u.pseudo 
            FROM article a 
            JOIN user u ON a.user_id = u.id";
    
    $st = $conn->prepare($sql);
    $st->execute();
    $rows = $st->fetchAll(PDO::FETCH_ASSOC);
    
    $liste = [];
    foreach ($rows as $row) {
        $liste[$row['titre']] = $row['pseudo'];
    }
    return $liste;
}


function sortArticles(PDO $conn, bool $TridateASC = false, bool $TridateDESC = false, bool $Tricommentaire = false, bool $TriCommentDESC = false): array
{
    $orderBy = "";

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
        SELECT a.titre, 
               u.pseudo,
               a.date_publication,
               COUNT(c.id) AS nb_commentaires
        FROM article a
        JOIN user u ON a.user_id = u.id
        LEFT JOIN commentaire c ON a.id = c.article_id
        GROUP BY a.id
        $orderBy
    ";

    $st = $conn->prepare($sql);
    $st->execute();
    $rows = $st->fetchAll(PDO::FETCH_ASSOC);

    return $rows;
}


function search(PDO $conn,$requete): array {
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
        GROUP BY a.id
        ORDER BY a.date_publication DESC
    ";

    $st = $conn->prepare($sql);
    foreach ($mots as $i => $mot) {
        $st->bindValue(":mot$i", '%' . $mot . '%');
    }

    $st->execute();
    return $st->fetchAll(PDO::FETCH_ASSOC);
}


function getArticleWithComments(PDO $conn, int $id): ?array {
    $sqlArticle = "
        SELECT a.id,
               a.titre,
               a.sujet        AS description,
               a.date_publication,
               u.pseudo       AS auteur,
               COUNT(c.id)    AS nb_commentaires
        FROM article a
        JOIN user u              ON u.id = a.user_id
        LEFT JOIN commentaire c  ON c.article_id = a.id
        WHERE a.id = ?
        GROUP BY a.id
    ";
    $stA = $conn->prepare($sqlArticle);
    $stA->execute([$id]);
    $article = $stA->fetch(PDO::FETCH_ASSOC);

    if (!$article) {
        return null; // article introuvable
    }

    // 2) Récupérer les commentaires de l'article (avec auteur du commentaire)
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

    // 3) Retourner un ensemble cohérent
    $article['commentaires'] = $commentaires;
    return $article;
}



function newArticle(PDO $conn, string $titre, string $sujet, int $user_id): bool {
    $sql = "INSERT INTO article (titre, sujet, user_id) VALUES (?, ?, ?)";
    $st = $conn->prepare($sql);
    return $st->execute([$titre, $sujet, $user_id]);
}


function getCategories(PDO $conn): array {
    $sql = "SELECT id, nom FROM categorie ORDER BY nom ASC";
    $st = $conn->prepare($sql);
    $st->execute();
    return $st->fetchAll(PDO::FETCH_ASSOC);
}


function synopsis(PDO $conn, int $id): string {
    $sql = "
        SELECT a.titre,
               u.pseudo AS auteur,
               a.sujet AS description
        FROM article a
        JOIN user u ON a.user_id = u.id
        WHERE a.id = ?
    ";
    
    $st = $conn->prepare($sql);
    $st->execute([$id]);
    $article = $st->fetch(PDO::FETCH_ASSOC);

    if (!$article) {
        return null; // article introuvable
    }

    // On extrait seulement les deux premières lignes du sujet
	// Récupère les 50 premiers mots de la description
    $texte = strip_tags($article['description']); // enlève le HTML s'il y en a
    $mots  = preg_split('/\s+/', trim($texte));   // coupe le texte sur les espaces
    $premiersMots = array_slice($mots, 0, 50);    // garde les 50 premiers
    $resume = implode(' ', $premiersMots);

    // Ajoute "..." si le texte est plus long
    if (count($mots) > 50) {
        $resume .= '...';
    }

    // On construit le résultat final
    $resultat=$article['titre'].'<br>'.'Par <a href="liste_auteur.php?auteur=' . urlencode($article['auteur']) . '">' 
     . htmlspecialchars($article['auteur']) . '</a>'.'<br>'.'<br>'.$resume;
 
    return $resultat    ;
}
    function listArticleByAuthor(PDO $conn, $author){
    $sql = "SELECT a.id, a.titre, a.date_publication
            FROM article a
            JOIN user u ON a.user_id = u.id
            WHERE u.pseudo = ?
            ORDER BY a.date_publication DESC";

    $st = $conn->prepare($sql);
    $st->execute([$author]);
    $articles = $st->fetchAll(PDO::FETCH_ASSOC);
    return $articles;
    }
    



