<?php
/**
 * =========================================================
 * Script d'initialisation du blog SQLite
 * Usage : lancer dans le navigateur ou via CLI
 * http://localhost/blog2-main/front/sw/init_db.php
 * =========================================================
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

// --- Fichier de la base ---
$dbFile = __DIR__. '/database.db';

// --- Supprime l'ancienne base si elle existe ---
if (file_exists($dbFile)) {
    unlink($dbFile);
    echo "Ancienne base supprimée.<br>";
}

// --- Nouvelle connexion ---
try {
    $conn = new PDO("sqlite:$dbFile");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    echo "Nouvelle base SQLite créée : <strong>$dbFile</strong><br>";
} catch (Throwable $e) {
    die('Erreur de création SQLite : ' . htmlspecialchars($e->getMessage()));
}

// --- Création des tables ---
$schema = <<<SQL
CREATE TABLE user (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    pseudo TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    mdp TEXT NOT NULL,
    admin INTEGER DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE article (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    titre TEXT NOT NULL,
    sujet TEXT NOT NULL,
    date_publication DATETIME DEFAULT CURRENT_TIMESTAMP,
    user_id INTEGER NOT NULL,
    types TEXT DEFAULT NULL,
    FOREIGN KEY (user_id) REFERENCES user(id) ON DELETE CASCADE
);

CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE
);

CREATE TABLE article_categorie (
    article_id INTEGER NOT NULL,
    categorie_id INTEGER NOT NULL,
    PRIMARY KEY (article_id, categorie_id),
    FOREIGN KEY (article_id) REFERENCES article(id) ON DELETE CASCADE,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id) ON DELETE CASCADE
);

CREATE TABLE commentaire (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    description TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    article_id INTEGER NOT NULL,
    user_id INTEGER NOT NULL,
    FOREIGN KEY (article_id) REFERENCES article(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES user(id) ON DELETE CASCADE
);
SQL;

$conn->exec($schema);
echo "Tables créées avec succès.<br>";

