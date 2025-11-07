<?php
$page_title = "Inscription";
$css_file   = "../style/connexion.css";
require_once '../Components/header.php';
require_once '../lib/user.php';

$usersFile = '../../testbdAuteur.json';

// Préremplissage depuis la redirection de connexion
$email  = isset($_GET['email']) ? htmlspecialchars($_GET['email']) : '';

// Gestion POST
$message = '';
$pseudo  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['inscriptionFinale'])) {
    // Récupération des champs
    $email  = trim($_POST['email'] ?? '');
    $pseudo = trim($_POST['pseudo'] ?? '');
    $pwd    = (string)($_POST['password'] ?? '');
    var_dump($pseudo, $email,$pwd);
    // Validations simples
    if ($email === '' || $pseudo === '' || $pwd === '') {
        $message = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Adresse e-mail invalide.";
    } elseif (emailExists($email, $usersFile)) {
        $message = "Cette adresse e-mail est déjà utilisée.";
    } else {
        if (ajouterUser($pseudo, $email, $pwd)) {
            // Connexion directe après inscription
            $_SESSION['username'] = $email;
            header("Location: index.php");
            exit;
        } else {
            $message = "Erreur lors de la création du compte. Réessaie.";
        }
    }
}
?>

<fieldset>
    <h1>Page d'inscription</h1>

    <!-- // Poste sur cette même page pour exécuter le code ci-dessus -->
    <form action="inscription.php" method="POST">
        <p>Adresse e-mail :</p>
        <input type="email" id="email" name="email"
               placeholder="Saisissez votre adresse e-mail"
               value="<?= htmlspecialchars($email) ?>" required>
        <br>

        <p>Pseudo :</p>
        <input type="text" id="pseudo" name="pseudo" placeholder = "Saississez un pseudo"
               value="<?= htmlspecialchars($pseudo) ?>" required>
        <br>

        <p>Mot de passe :</p>
        <input type="password" id="password" name="password" required>
        <br>

        <input type="submit" value="Créer compte" name="inscriptionFinale">

        <?php if (!empty($message)): ?>
            <p style="color:red;"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>
    </form>
</fieldset>
</body>
