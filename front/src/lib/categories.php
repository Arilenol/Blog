<?php
require_once 'fonction.php';

define('BDCATEGORIE', '../../categorie.json');

function getCategories() {


    // Décoder le JSON en tableau associatif
    $categories = lireHistorique('../../categorie.json');

    $results = [];

    foreach($categories as $cat){
        $results[] = [
            'id' => $cat['id'],
            'nom' => $cat['nom']
        ];
    };

    return $results;
}

function getCategoriesFromIds(array $ids): array {
   
    $categories = lireHistorique(BDCATEGORIE);
    $map = [];
    foreach ($categories as $cat) {
        $map[$cat['id']] = $cat['nom'];
    }

    // Récupération des noms correspondant aux IDs fournis
    $noms = [];
    foreach ($ids as $id) {
        if (isset($map[$id])) {
            $noms[] = $map[$id];
        }
    }

    return $noms;
}
?>