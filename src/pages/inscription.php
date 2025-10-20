<?php
$page_title = "Inscription";
$css_file = "../../style/connexion.css";
require_once("../Components/header.php");
?>
<fieldset>
    <h1>Page d'inscription</h1>
    <form action="register_process.php" method="POST">
        <p>Nom d'utilisateur :</p>
        <input type="text" id="username" name="username" required>
        <br>
        <p for="password">Mot de passe :</p>
        <input type="password" id="password" name="password" required>
        <br>
        <input type="submit" value="S'inscrire" name="register">
    </form>
</fieldset>

    
</body>
</html>