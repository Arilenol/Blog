<?php
$page_title = "Connexion";
$css_file = "../../style/connexion.css";
require_once("../Components/header.php");
?>

    <fieldset>
    <h1>Page de Connexion</h1>
    <form action="index.php" method="POST">
        <p>Nom d'utilisateur :</p>
        <input type="text" id="username" name="username" required>
        <br>
        <p for="password">Mot de passe :</p>
        <input type="password" id="password" name="password" required>
        <br>
        <input type ="submit" value="Se connecter" name="login">
    </form>
    <a href="inscription.php"><button>Pas encore inscrit ?</button></a>

</fieldset>
</body>
</html>