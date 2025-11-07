<?php

function emailExists(PDO $conn, string $email): bool {
    $email = trim($email);
    $st = $conn->prepare("SELECT 1 FROM user WHERE TRIM(LOWER(email)) = LOWER(?) LIMIT 1");
    $st->execute([$email]);
    return $st->fetchColumn() !== false;
}



/**
 * Recherche par pseudo (insensible à la casse).
 * Retourne: id, auteur (pseudo), nbArticles
 */
function searchUser(PDO $conn, string $searchTerm): array {
    $q = '%' . trim($searchTerm) . '%';
    $sql = "
        SELECT u.id,
               u.pseudo AS auteur,
               COUNT(a.id) AS nbArticles
        FROM user u
        LEFT JOIN article a ON a.user_id = u.id
        WHERE u.pseudo LIKE :q COLLATE NOCASE
        GROUP BY u.id, u.pseudo
        ORDER BY nbArticles DESC, u.pseudo ASC
    ";
    $st = $conn->prepare($sql);
    $st->bindValue(':q', $q);
    $st->execute();
    return $st->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Récupère un utilisateur sans la clé 'id', en ajoutant nbArticles.
 * Retourne null si introuvable.
 */
function getUser(PDO $conn, int $id): ?array {
    $sql = "
        SELECT u.pseudo       AS auteur,
               u.email,
               u.mdp         AS password,
               u.admin,
               date(u.created_at) AS dateCreation,
               (SELECT COUNT(*) FROM article a WHERE a.user_id=u.id) AS nbArticles
        FROM user u
        WHERE u.id = ?
        LIMIT 1
    ";
    $st = $conn->prepare($sql);
    $st->execute([$id]);
    $row = $st->fetch(PDO::FETCH_ASSOC);
    return $row ?: null;
}

/**
 * Ajoute un utilisateur (admin=0).
 * Mot de passe en clair (comme ton existant), mets un hash plus tard si tu veux.
 */
function ajouterUser(PDO $conn, string $pseudo, string $email, string $password): bool {
    $st = $conn->prepare("INSERT INTO user (pseudo,email,mdp,admin,created_at) VALUES (?,?,?,0,datetime('now'))");
    try {
        return $st->execute([$pseudo, $email, (string)$password]);
    } catch (Throwable $e) {
        return false; // email déjà pris, etc.
    }
}

/**
 * Vérifie le mot de passe (en clair).
 */
function checkPasswordByEmail(PDO $conn, string $email, string $password): bool {
    $st = $conn->prepare("SELECT mdp FROM user WHERE email = ?");
    $st->execute([$email]);
    $stored = $st->fetchColumn();
    return $stored !== false && hash_equals((string)$stored, (string)$password);
}

/**
 * Récupère le pseudo à partir de l’email.
 */
function getPseudo(PDO $conn, string $mail): string {
    $st = $conn->prepare("SELECT pseudo FROM user WHERE email = ?");
    $st->execute([$mail]);
    return (string)($st->fetchColumn() ?: '');
}

/**
 * Vrai si l’utilisateur (email) est admin (admin=1).
 */
function isAdmin(PDO $conn, string $username): bool {
    $st = $conn->prepare("SELECT admin FROM user WHERE email = ?");
    $st->execute([$username]);
    return (int)($st->fetchColumn() ?: 0) === 1;
}

function getUserByEmail(PDO $conn, string $email): ?array {
    $email = trim($email);
    $st = $conn->prepare("
        SELECT id, pseudo, email,
               created_at AS dateCreation
        FROM user
        WHERE TRIM(LOWER(email)) = LOWER(?)
        LIMIT 1
    ");
    $st->execute([$email]);
    return $st->fetch(PDO::FETCH_ASSOC) ?: null;
}

function getUserById(PDO $conn, int $id): ?array {
    $st = $conn->prepare("
        SELECT id, pseudo, email,
               created_at AS dateCreation
        FROM user
        WHERE id = ?
        LIMIT 1
    ");
    $st->execute([$id]);
    return $st->fetch(PDO::FETCH_ASSOC) ?: null;
}

function getArticleCountByUser(PDO $conn, int $userId): int {
    $st = $conn->prepare("SELECT COUNT(*) FROM article WHERE user_id = ?");
    $st->execute([$userId]);
    return (int)$st->fetchColumn();
}
