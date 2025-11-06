
<?php
    $page_title = "CRUD_createUser";
    $css_file = "../../style/CRUD_createUser.css";
    require_once __DIR__.'/../../Components/header.php';
    require_once __DIR__.'/../../lib/fonction.php';
    ?>
<?php
require_once 'CRUD_verif.php';

if (!empty($_POST)){
    $auteur = htmlspecialchars($_POST['auteur']);
    $email = htmlspecialchars($_POST['email']);
    $date = date('Y-m-d');
    $nbA = 0;
    //createUser($conn,$auteur,$email,$date,$nbA); pour créer dans la base de données
    header("Location: CRUD_accueil.php");
    exit;
}
if (!empty($_GET['retour'])){
    header("Location: CRUD_accueil.php");
    exit;
}



echo '<form method = "GET" >';
echo '<button type = "submit" name = "retour" value = "retour"><< Accueil</button>';
echo '</form>';
?>
    <form class="createUser" action="#" method="POST">
        <h1>Créer un Utilisateur</h1>

        <input type="text" name="auteur" placeholder="Nom de l'auteur" required>
        <input type = "text" name="email" placeholder="adresse email" required>
        
        <button type="submit">Créer l'utilisateur</button>
    </form>

</body>
</html>
