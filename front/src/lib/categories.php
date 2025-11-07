<?php
require_once 'fonction.php';


if (isset($_GET['file']) && $_GET['file'] === 'CRUD'){
    define('BDCATEGORIE', '../../../categorie.json');
} else {
    define('BDCATEGORIE', '../../categorie.json');
}

/**
 * Récupère la liste complète des catégories disponibles.
 *
 * Cette fonction lit le contenu du fichier JSON contenant les catégories
 * (situé à l’emplacement `../../categorie.json`), puis renvoie un tableau
 * contenant les identifiants et les noms de toutes les catégories.
 *
 * @return array  Un tableau associatif contenant toutes les catégories.
 *                Chaque élément inclut :
 *                - 'id' (int) : l’identifiant de la catégorie
 *                - 'nom' (string) : le nom de la catégorie
 */
function getCategories() : array {

    // Charger le fichier JSON
    $categories = readValuesFrom(BDCATEGORIE);

    $results = [];

    foreach($categories as $cat){
        $results[] = [
            'id' => $cat['id'],
            'nom' => $cat['nom']
        ];
    }

    return $results;
}

/**
 * Récupère les noms des catégories correspondant à une liste d'identifiants.
 *
 * Cette fonction lit le fichier JSON défini par la constante `BDCATEGORIE`
 * pour établir une correspondance entre les IDs et les noms des catégories.
 * Elle renvoie ensuite un tableau contenant uniquement les noms associés
 * aux identifiants fournis.
 *
 * @param array $ids  Tableau contenant les identifiants des catégories à rechercher.
 *
 * @return array  Un tableau contenant les noms des catégories correspondant aux IDs fournis.
 *                Si un ID ne correspond à aucune catégorie, il est ignoré.
 */
function getCategoriesFromIds(array $ids): array {
   
    // Charger le fichier JSON
    $categories = readValuesFrom(BDCATEGORIE);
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

function insertCategorie(string $nomCat) : void {
    // Lire les catégories existantes
    $categories = [];
    if (file_exists(BDCATEGORIE)) {
        $categories = json_decode(file_get_contents(BDCATEGORIE), true);
        if (!is_array($categories)) {
            $categories = [];
        }
    }

    // Générer un nouvel ID unique
    $newId = 1;
    if (!empty($categories)) {
        $ids = array_column($categories, 'id');
        $newId = max($ids) + 1;
    }

    // Ajouter la nouvelle catégorie
    $categories[] = [
        'id' => $newId,
        'nom' => $nomCat
    ];

    // Enregistrer les modifications dans le fichier JSON
    sauvegarderHistorique(BDCATEGORIE, $categories);
}

function deleteCategorie(int $idCat) : void {
    // Lire les catégories existantes
    $categories = [];
    if (file_exists(BDCATEGORIE)) {
        $categories = json_decode(file_get_contents(BDCATEGORIE), true);
        if (!is_array($categories)) {
            $categories = [];
        }
    }

    // Filtrer le tableau pour supprimer la catégorie avec l'ID donné
    $categories = array_filter($categories, function($cat) use ($idCat) {
        return $cat['id'] !== $idCat;
    });

    // Réindexer le tableau pour éviter les clés manquantes
    $categories = array_values($categories);

    // Enregistrer les modifications dans le fichier JSON
    sauvegarderHistorique(BDCATEGORIE, $categories);
}
?>