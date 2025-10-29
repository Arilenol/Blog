<?php
$page_title = "Connexion";
$css_file = "../../style/connexion.css";
require_once '../Components/header.php';
?>

<h1>Connecter vous ou créer votre compte</h1>
<h2>Si vous êtes un(e) nouveau(elle) fan du blog, commencez par saisir votre adresse e-mail.</h2>
<fieldset>
    <form action="index.php" method="POST">
        <p>Nom d'utilisateur :</p>
        <input type="text" id="username" name="username" placeholder="Saisissez votre adresse mail ou nom d'utilisateur" required>
        <br>
        <input type="submit" value = "Continuer" name = "login">
        <?php
            if (isset($compte)){
                echo '<p for="password">Mot de passe :</p>';
                echo '<input type="password" id="password" name="password" required>';
                echo '<input type ="submit" value="Se connecter" name="login">';
            } else {
                
            }
        ?>
        <br>
    </form>
    <!-- <a href="inscription.php"><button>Pas encore inscrit ?</button></a> -->

</fieldset>
</body>
</html>
