<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr" xml:lang ="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? "Blog" ?></title>
    <link rel="stylesheet" href="../../style/global.css">
    <?php if(isset($css_file)): ?>
        <link rel="stylesheet" href="<?= $css_file ?>">
    <?php endif; ?>
</head>
<body>
<header>
    <nav>
        <section class="logo">
            <a href="index.php"><button>Accueil</button></a>
            <a href="index.php"><button>Films</button></a>
            <a href="index.php"><button>Series</button></a>
            <a href="index.php"><button>Tout</button></a>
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
