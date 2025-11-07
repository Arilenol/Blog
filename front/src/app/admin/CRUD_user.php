<?php
    $page_title = "CRUD_user";
    $css_file = "../../style/CRUD_user.css";
    require_once __DIR__.'/../../Components/header.php';
    require_once __DIR__.'/../../lib/fonction.php';
    ?>
<?php
require_once 'CRUD_verif.php';
verif_admin();


$id = isset($_GET['id']) ? (int) $_GET['id'] : -1;

if (!empty($_GET['retour'])){
    unset($_SESSION['option']);
    header("Location: CRUD_accueil.php?file=CRUD");
    exit;
}
if(!isset($_SESSION['option'])){
    $_SESSION['option'] = 'afficher';
}else{
    if (!empty($_POST['option'])){
        if ($_POST['option'] === 'modifier'){
            $_SESSION['option'] = 'modifier';

        } elseif ($_POST['option'] === 'validerModif'){
            $nouvAuteur = htmlspecialchars($_POST['Auteur']);
            $nouvEmail = htmlspecialchars($_POST['email']);
            $nouvPassword = htmlspecialchars($_POST['password']);
            $nouvDate = htmlspecialchars($_POST['date']);
            $format = 'Y-m-d';
            //vérification du format de la date
            $d = DateTime::createFromFormat($format, $nouvDate);
            if ($d && $d->format($format) === $nouvDate) {
                if($id === -1){
                    echo '<div class= "error">Un problème est survenu</div>';
                }else{
                    modifUser($nouvAuteur,$nouvEmail,$nouvPassword,$nouvDate,$id);
                    $_SESSION['option'] = 'afficher';
                }
                
            } else {
                echo '<div class= "error">Format de date invalide. Utilisez AAAA-MM-JJ.</div>';
                $_SESSION['option'] = 'modifier';
            }
            

        }elseif ($_POST['option'] === 'annuler'){
            $_SESSION['option'] = 'afficher';
        }elseif ($_POST['option'] === 'validerSuppression'){
            deleteUser($id);
            unset($_SESSION['option']);
            header("Location: CRUD_accueil.php?file=CRUD");
            exit;
        }elseif($_POST['option'] === 'supprimer'){
            $_SESSION['option'] = 'supprimer';
        }
    }
}


echo '<form method = "GET" >';
echo '<button type = "submit" name = "retour" value = "retour"><< Retour</button>';
echo '</form>';


if($id === -1){
    echo '<div class= "error">Un problème est survenu</div>';
} else {
    $user = getUser($id);
    
    if ($user === null) {
            echo '<div class= "error">Utilisateur non trouvé</div>';
    }else{
        $auteur = $user['auteur'];
        $nbArticles = $user['nbArticles'];
        $email = $user['email'];
        $password = $user['password'];
        $date = $user['dateCreation'];
    }
    echo '<div class ="affichage">';
    if($_SESSION['option'] === 'afficher'){
        echo '<h1 name = "Auteur" >Profil de l\'auteur : '.$auteur.'</h1><br>';
        echo '<h3 name = "email" >adresse email : '.$email.'</h3><br>';
        echo '<h3 name = "password">mot de passe : '.$password.'</h3><br>';
        echo '<h3 name = "date" >date de création : '.$date.'</h3>';
        echo '<h3 name = "nbArticles">'.$nbArticles.' articles écrits</h3><br>';
        echo '<form method = "POST" >';
        echo '<button type = "submit" name = "option" value = "modifier">Modifier l\'utilisateur</button>';
        echo '<button type = "submit" name = "option" value = "supprimer">Supprimer</button></form>';
    }else if ($_SESSION['option'] === 'modifier'){
        echo '<form method = "POST" >';
        echo '<textarea name = "Auteur" >'.$auteur.'</textarea><br>';
        echo '<textarea name = "email" >'.$email.'</textarea><br>';
        echo '<textarea name = "password">'.$password.'</textarea><br>';
        echo '<textarea name = "date" >'.$date.'</textarea><br>';
        echo '<h3 name = "nbArticles">'.$nbArticles.' articles écrits</h3><br>';
        
        echo '<button type = "submit" name = "option" value = "validerModif">Valider les modifications</button>';
        echo '<button type = "submit" name = "option" value = "annuler">Annuler</button></form>';

    }else if ($_SESSION['option'] === 'supprimer'){
        echo '<h1 name = "Auteur" >Profil de l\'auteur : '.$auteur.'</h1><br>';
        echo '<h3 name = "email" >adresse email : '.$email.'</h3><br>';
        echo '<h3 name = "password">mot de passe : '.$password.'</h3><br>';
        echo '<h3 name = "date" >date de création : '.$date.'</h3>';
        echo '<h3 name = "nbArticles">'.$nbArticles.' articles écrits</h3><br>';
        echo '<form method = "POST" >';
        echo '<button type = "submit" name = "option" value = "annuler">Annuler</button>';
        echo '<button type = "submit" name = "option" value = "validerSuppression">Supprimer le compte</button></form>';
    }
    echo '</div>';
}
?>

</body>
</html>
