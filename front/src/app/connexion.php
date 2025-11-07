<?php
$page_title = "Connexion";
$css_file = "../style/connexion.css";

require_once '../Components/header.php';
require_once __DIR__ . '/../lib/user.php';    

$compte = false;
$message = '';
$username = '';

// Étape 1 : vérification de l'email
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkAccount'])) {
    $username = strtolower(trim((string)($_POST['username'] ?? '')));

    if ($username === '') {
        $message = "Merci de saisir une adresse e-mail.";
    } else {
        $user = getUserByEmail($conn, $username); 
        if ($user) {
            $compte = true; 
        } else {
            header("Location: inscription.php?email=" . urlencode($username));
            exit;
        }
    }
}

// Étape 2 : saisie et vérification du mot de passe
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['loginFinal'])) {
    $password = (string)($_POST['password'] ?? '');
    $username = strtolower(trim((string)($_POST['username'] ?? '')));

    if ($username === '' || $password === '') {
        $message = "Email et mot de passe sont requis.";
        $compte = true;
    } else {
        $user = getUserByEmail($conn, $username);
        if (!$user) {
            header("Location: inscription.php?email=" . urlencode($username));
            exit;
        }
        if (!checkPasswordByEmail($conn, $username, $password)) {
            $message = "mauvais mot de passe";
            $compte = true;
        } else {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id'     => (int)$user['id'],
                'email'  => $user['email'],
                'pseudo' => $user['pseudo'],
            ];
            header("Location: index.php");
            exit;
        }
    }
}
?>

<h1>Connectez-vous ou créez votre compte</h1>
<h2>Si vous êtes un(e) nouveau(elle) fan du blog, commencez par saisir votre adresse e-mail.</h2>

<fieldset>
    <form action="connexion.php" method="POST">
        <p>Adresse Mail :</p>
        <input type="text" id="username" name="username"
               placeholder="Saisissez votre adresse mail ou nom d'utilisateur"
               value="<?= isset($_POST['username']) ? htmlspecialchars((string)$_POST['username'], ENT_QUOTES) : '' ?>"
               <?= !$compte ? '' : 'readonly' ?>
               required autofocus>
        <br>

        <?php
        if ($compte) {
            echo '<input type="hidden" name="username" value="' . htmlspecialchars($username, ENT_QUOTES) . '">';
            echo '<p>Mot de passe :</p>';
            echo '<input type="password" id="password" name="password" required autofocus>';
            echo '<br>';
            echo '<input type="submit" value="Se connecter" name="loginFinal">';
        } else {
            echo '<input type="submit" value="Continuer" name="checkAccount">';
        }

        if (!empty($message)) {
            echo '<p style="color:red;">' . htmlspecialchars($message, ENT_QUOTES) . '</p>';
        }
        ?>
    </form>
</fieldset>
</body>
</html>
