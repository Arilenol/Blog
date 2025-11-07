<?php
/**
 * Import CSV -> SQLite (users, categories, articles, article_categorie, commentaires)
 * Lancez : http://localhost/blog2-main/front/sw/import_all_csv.php
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/config.php';

// ===================== OPTIONS GÉNÉRALES =====================
$PURGE_BEFORE_IMPORT = false;   // true => vide les tables avant import
$DELIMITER           = ',';     // change en ';' si vos CSV utilisent le point-virgule
$ENCLOSURE           = '"';
$ESCAPE              = '\\';

// ===================== CHEMINS CSV =====================
// Adaptez selon votre arborescence
$CSV_USERS              = __DIR__ . '/data_user.csv';
$CSV_CATEGORIES         = __DIR__ . '/categories.csv';
$CSV_ARTICLES           = __DIR__ . '/article1-10.csv';
$CSV_ARTICLE_CATEGORIES = __DIR__ . '/art-cat.csv';
$CSV_COMMENTAIRES       = __DIR__ . '/commentaire1.csv';

// ===================== PLAN D’IMPORT =====================
$IMPORT_PLAN = [
    // ----- USERS -----
    [
        'file'       => $CSV_USERS,
        'table'      => 'user',
        'columns'    => ['id', 'pseudo', 'email', 'mdp', 'admin', 'created_at'],
        'withHeader' => false,
        'transform'  => function (array $row) {
            if (isset($row[4])) $row[4] = (int)$row[4] ? 1 : 0;
            if (empty($row[5])) $row[5] = date('Y-m-d H:i:s');
            return $row;
        },
    ],

    // ----- CATEGORIES -----
    [
        'file'       => $CSV_CATEGORIES,
        'table'      => 'categorie',
        'columns'    => ['id', 'nom'],
        'withHeader' => false,
        'transform'  => function (array $row) {
            if (isset($row[1])) $row[1] = trim((string)$row[1]);
            return $row;
        },
    ],

    // ----- ARTICLES -----
    [
        'file'       => $CSV_ARTICLES,
        'table'      => 'article',
        'columns'    => ['id', 'titre', 'sujet', 'date_publication', 'user_id', 'types'],
        'withHeader' => false,
        'transform'  => function (array $row) {
            if (isset($row[5])) $row[5] = strtolower(trim((string)$row[5]));
            if (empty($row[3])) $row[3] = date('Y-m-d H:i:s');
            if (isset($row[4])) $row[4] = (int)$row[4];
            return $row;
        },
    ],

    // ----- ARTICLE_CATEGORIE -----
    [
        'file'       => $CSV_ARTICLE_CATEGORIES,
        'table'      => 'article_categorie',
        'columns'    => ['article_id', 'categorie_id'],
        'withHeader' => false,
        'transform'  => function(array $row) use ($conn) {
            $a = isset($row[0]) ? trim((string)$row[0]) : '';
            $c = isset($row[1]) ? trim((string)$row[1]) : '';
            if ($c !== '' && !ctype_digit($c)) {
                $st = $conn->prepare("SELECT id FROM categorie WHERE nom = ?");
                $st->execute([$c]);
                $cid = $st->fetchColumn();
                $c = ($cid !== false) ? (string)$cid : '';
            }
            $a = ($a === '' ? null : (int)$a);
            $c = ($c === '' ? null : (int)$c);
            if ($a === null || $c === null) return ['__SKIP__'];
            return [$a, $c];
        },
    ],

// ----- COMMENTAIRES -----
// CSV réel: id ; description ; annee ; article_id ; user_id
[
    'file'       => $CSV_COMMENTAIRES,
    'table'      => 'commentaire',
    // Colonnes SQL (ordre final dans la table)
    'columns'    => ['id', 'description', 'user_id', 'article_id', 'created_at'],
    'withHeader' => false,
    'transform'  => function (array $row) {
        // $row[0] = id
        // $row[1] = description
        // $row[2] = annee (ex: 2025)
        // $row[3] = article_id
        // $row[4] = user_id

        // Sécurise/trim
        $id          = isset($row[0]) ? (int)trim((string)$row[0]) : null;
        $desc        = isset($row[1]) ? trim((string)$row[1]) : '';
        $annee       = isset($row[2]) ? (int)trim((string)$row[2]) : null;
        $article_id  = isset($row[3]) ? (int)trim((string)$row[3]) : null;
        $user_id     = isset($row[4]) ? (int)trim((string)$row[4]) : null;

        // Vérifs minimales
        if (!$id || !$desc || !$article_id || !$user_id) {
            return ['SKIP']; // ligne incomplète → on ignore
        }

        // Construit une date à partir de l'année (1er janvier minuit)
        $created_at = ($annee && $annee >= 1970 && $annee <= 2100)
            ? sprintf('%04d-01-01 00:00:00', $annee)
            : date('Y-m-d H:i:s');

        // On retourne DANS L’ORDRE des colonnes SQL demandées
        // ['id','description','user_id','article_id','created_at']
        return [$id, $desc, $user_id, $article_id, $created_at];
    },
    'delimiter'  => ';', // ton fichier commentaire utilise le point-virgule
],
];

// ===================== FONCTIONS =====================

function truncateTable(PDO $conn, string $table): void {
    $conn->exec("DELETE FROM $table;");
}

function importCSVtoTable(
    PDO $conn,
    string $csvPath,
    string $table,
    array $columns,
    bool $withHeader,
    callable $transform = null,
    string $delimiter = ',',
    string $enclosure = '"',
    string $escape = '\\'
): int {
    if (!file_exists($csvPath)) {
        echo "⚠ Fichier introuvable : $csvPath (ignoré)<br>";
        return 0;
    }
    $handle = fopen($csvPath, 'r');
    if (!$handle) {
        echo "⚠ Impossible d'ouvrir : $csvPath (ignoré)<br>";
        return 0;
    }

    $placeholders = '(' . implode(',', array_fill(0, count($columns), '?')) . ')';
    $sql = "INSERT INTO $table (" . implode(',', $columns) . ") VALUES $placeholders";
    $stmt = $conn->prepare($sql);

    if ($withHeader) {
        // saute la ligne d’en-tête
        fgetcsv($handle, 0, $delimiter, $enclosure, $escape);
    }

    $count = 0;
    $line  = 0;
    while (($data = fgetcsv($handle, 0, $delimiter, $enclosure, $escape)) !== false) {
        $line++;
        if ($data === [null] || $data === false) continue;

        // Nettoyage & ajustement taille
        $row = array_map('trim', $data);
        $row = array_slice($row, 0, count($columns));
        while (count($row) < count($columns)) $row[] = null;

        if ($transform) {
            $row = $transform($row);
            // ligne marquée comme invalide => on la saute
            if ($row === ['__SKIP__']) {
                echo "⏭  $table ligne $line ignorée (incomplète / invalide).<br>";
                continue;
            }
        }

        try {
            $stmt->execute($row);
            $count++;
        } catch (Throwable $e) {
            echo "❌ Erreur $table ligne $line : " . htmlspecialchars($e->getMessage()) . "<br>";
            echo "   → Données : " . htmlspecialchars(json_encode($row, JSON_UNESCAPED_UNICODE)) . "<br>";
            // on continue malgré l'erreur
        }
    }

    fclose($handle);
    return $count;
}

// ===================== EXÉCUTION =====================
try {
    // Optimisations/contraintes
    $conn->exec("PRAGMA foreign_keys = ON;");
    $conn->exec("PRAGMA journal_mode = WAL;");
    $conn->exec("PRAGMA synchronous = NORMAL;");

    $conn->beginTransaction();

    if ($PURGE_BEFORE_IMPORT) {
        truncateTable($conn, 'article_categorie');
        truncateTable($conn, 'commentaire');
        truncateTable($conn, 'article');
        truncateTable($conn, 'categorie');
        truncateTable($conn, 'user');
    }

    foreach ($IMPORT_PLAN as $job) {
    $delimiter = $job['delimiter'] ?? $DELIMITER; // 👈 utilise le spécifique si présent

    $n = importCSVtoTable(
        $conn,
        $job['file'],
        $job['table'],
        $job['columns'],
        $job['withHeader'],
        $job['transform'],
        $delimiter,   // 👈 ici on passe le bon délimiteur
        $ENCLOSURE,
        $ESCAPE
    );

    echo "✅ Import {$job['table']} : $n ligne(s) insérée(s).<br>";
}

    $conn->commit();
    echo "<br><strong>Import terminé avec succès ✅</strong>";
} catch (Throwable $e) {
    if ($conn->inTransaction()) $conn->rollBack();
    echo "<br><strong>❌ Erreur d'import :</strong> " . htmlspecialchars($e->getMessage());
    exit;
}