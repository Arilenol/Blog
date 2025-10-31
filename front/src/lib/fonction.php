<?php
function lireHistorique() : array {
    $fichier = '../../testbdd.json';
    if (file_exists($fichier)) {
        $contenu = file_get_contents($fichier);
        return json_decode($contenu, true) ?? [];
    }
    return [];
}
?>
