<?php
declare(strict_types=1);
/* =========================
   Métadonnées + Header
   ========================= */
$page_title = "Commentaire";
$css_file   = "../style/ajouterCommentaire.css";
require_once __DIR__ . '/../lib/commentaire.php';   // ajouterCommentaire(...)
require_once __DIR__ . '/../lib/user.php';          // (optionnel si fallback email->id)
require_once '../Components/header.php';
$message = '';

// --- Auth unifiée ---
$userId = $_SESSION['user']['id'] ?? null;
// rétro-compat éventuelle si tu as encore $_SESSION['username'] (= email)
if (!$userId && !empty($_SESSION['username'])) {
    // Si besoin de résoudre l'id depuis l'email ancien schéma
    if (function_exists('getUserByEmail')) {
        $u = getUserByEmail($conn, (string)$_SESSION['username']);
        if (!empty($u['id'])) { $userId = (int)$u['id']; }
    }
}

if (!$userId) {
    header("Location: connexion.php");
    exit;
}

// --- id article ---
$id = filter_input(INPUT_GET, 'idArticle', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(400);
    $message = "Identifiant d’article manquant ou invalide.";
}

// --- Soumission du formulaire ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
    $texte = trim((string)($_POST['content'] ?? ''));
    if ($texte === '') {
        $message = "Veuillez saisir un commentaire avant de publier.";
    } else {
        $ok = false;
        try {
            $ok = ajouterCommentaire($conn, (int)$id, (int)$userId, $texte);
        } catch (Throwable $e) {
            try {
                // Fallback si ancienne signature (sans userId)
                $ok = ajouterCommentaire($conn, (int)$id, (int)$userId, $texte);
            } catch (Throwable $e2) {
                $ok = false;
            }
        }

        if ($ok) {
            header("Location: article.php?id=" . (int)$id);
            exit;
        } else {
            $message = "Une erreur est survenue lors de l’enregistrement du commentaire.";
        }
    }
}




// helper échappement
if (!function_exists('h')) {
    function h(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
}
?>

<h1>Laisser un commentaire</h1>

<?php if (!empty($message)): ?>
  <p style="color:red;"><?= h($message) ?></p>
<?php endif; ?>

<form method="POST" action="ajouterCommentaire.php?idArticle=<?= (int)$id ?>">
  <div class="form-group">
    <label for="content">Commentaire :</label>
    <textarea
      name="content"
      id="content"
      placeholder="Veuillez saisir un commentaire"
      required
    ></textarea>
  </div>

  <button type="submit">Publier</button>
  <p> Votre commentaire sera relu automatiquement (l'équipe de modération)</p>
</form>
