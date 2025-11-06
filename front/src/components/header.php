<?php
session_start();
require_once '../lib/fonction.php';
?>
<!DOCTYPE html>
<html lang="fr" xml:lang ="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? "Blog" ?></title>
    <?php
    if (isAdmin()){
        echo '<link rel="stylesheet" href="../../style/global.css">';
    }else{
        echo '<link rel="stylesheet" href="../style/global.css">';
    }
    ?>
    <?php if(isset($css_file)): ?>
        <link rel="stylesheet" href="<?= $css_file ?>">
    <?php endif; ?>
</head>
<body>
<header>
    <nav>
        <section class="logo">
            <button link onclick=window.location.href='index.php'>Accueil</button>
            <button link onclick=window.location.href='index.php?categorie=Film'>Films</button>
            <button link onclick=window.location.href='index.php?categorie=série'>Séries</button>
        </section>
        
        <section class="auth">
            <input type="search" placeholder="Rechercher un article...">

            <?php if (isset($_SESSION['username'])):?>
                 <a href="compte.php"><?= htmlspecialchars($_SESSION['username']) ?></a>
            <?php else : ?>
            <a href="connexion.php">Connexion</a> |
            <?php endif; ?>
        </section>
    </nav>
</header>
