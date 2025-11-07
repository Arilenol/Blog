<?php
session_start();

require_once __DIR__.'/../lib/fonction.php'; 
require_once __DIR__.'/../lib/user.php';
require_once __DIR__.'/../lib/article.php';
require_once __DIR__.'/../lib/categories.php';
require_once __DIR__.'/../lib/commentaire.php';

?>
<!DOCTYPE html>
<html lang="fr" xml:lang ="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? "Blog" ?></title>
    <?php 
 
    $prefix = '';
    $admin = false;
    if (isset($_GET['file']) && $_GET['file'] === 'CRUD') {
        $prefix = '../';
        $admin = true;
    }
    ?>
    <link rel="stylesheet" href="<?= $prefix ?>../style/global.css">
    <?php if(isset($css_file)): ?>
        <link rel="stylesheet" href="<?= $css_file ?>">
    <?php endif; ?>
</head>
<body>
<header>    
    <nav>
        <section class="logo">
            <?php
             $baseUrl = $prefix . 'index.php';
            ?>
            <button onclick="window.location.href='<?= $baseUrl ?>'">Accueil</button>
            <button onclick="window.location.href='<?= $baseUrl ?>?type=Film'">Films</button>
            <button onclick="window.location.href='<?= $baseUrl ?>?type=série'">Séries</button>
            <?php if (isset($_SESSION['username']) && isAdmin($_SESSION['username']) && empty($_GET['file'])): ?>
                <button class="CRUD" onclick="window.location.href='../app/admin/CRUD_accueil.php?file=CRUD'">CRUD</button>
            <?php endif; ?>
        </section>
        
        <section class="auth">
            <?php
            if(!$admin){
                echo '<input type="search" placeholder="Rechercher un article...">';
            }
            ?>

            <?php if (isset($_SESSION['username'])):?>
                 <a href=<?= $prefix."compte.php"?> ><?= htmlspecialchars(getPseudo($_SESSION['username'])) ?></a>
            <?php else : ?>
            <a href=<?= $prefix."connexion.php"?> >Connexion</a> 
            <?php endif; ?>
        </section>
    </nav>
</header>
