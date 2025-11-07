<?php
/*
 
Fonctions catégories — SQLite (PDO)
Tables: categorie(id,nom), article_categorie(article_id,categorie_id)*/


function getCategories(PDO $conn): array {
    $st = $conn->query("SELECT id, nom FROM categorie ORDER BY nom ASC");
    return $st->fetchAll(PDO::FETCH_ASSOC);
}

/*
 
Retourne uniquement les noms des catégories pour une liste d’IDs.
Si $ids est vide → [].*/

function getCategoriesFromIds(PDO $conn, array $ids): array {
    $ids = array_values(array_filter(array_map('intval', $ids), fn($v) => $v > 0));
    if (empty($ids)) return [];

    $in  = implode(',', array_fill(0, count($ids), '?'));
    $sql = "SELECT nom FROM categorie WHERE id IN ($in) ORDER BY nom ASC";
    $st  = $conn->prepare($sql);
    $st->execute($ids);

    // on renvoie un simple tableau de noms
    return array_map(fn($row) => $row['nom'], $st->fetchAll(PDO::FETCH_ASSOC));
}