<?php
$page_title = "Connexion";
$css_file = "../../style/connexion.css";
require_once '../Components/header.php';
// require_once 'sql.php'; 

$compte = false;
$message = '';
$utilisateurs = ['alice', 'bob', 'charlie'];
$username ='';

// Vérification POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkAccount'])) {
    $username = trim($_POST['username']);

    if (in_array($username, $utilisateurs)) {
        $compte = true;
    } else {
        header("Location: inscription.php");
        exit;
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['loginFinal'])){
    $password = $_POST['password'];
    $username = $_POST['username'];
    if ($password === '123'){
        $_SESSION['username'] = $username;
        header("Location: index.php");
        exit;
    } else {
        $message = "mauvais mot de passe";
    }

}
?>

<h1>Connectez-vous ou créez votre compte</h1>
<h2>Si vous êtes un(e) nouveau(elle) fan du blog, commencez par saisir votre adresse e-mail.</h2>

<fieldset>
    <form action="connexion.php" method="POST">
        <p>Nom d'utilisateur :</p>
        <input type="text" id="username" name="username"
               placeholder="Saisissez votre adresse mail ou nom d'utilisateur"
               value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>"
               <?= !$compte ? '' : 'readonly' ?>
               required autofocus>
        <br>

        <?php
        if ($compte) {
            echo '<p>Mot de passe :</p>';
            echo '<input type="password" id="password" name="password" required autofocus>';
            echo '<br>';
            echo '<input type="submit" value="Se connecter" name="loginFinal">';
        } else {
            echo '<input type="submit" value="Continuer" name="checkAccount">';
        }

        if (!empty($message)) {
            echo '<p style="color:red;">' . htmlspecialchars($message) . '</p>';
        }
        ?>
    </form>
</fieldset>
</body>
</html>
