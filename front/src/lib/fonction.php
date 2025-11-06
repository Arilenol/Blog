<?php

function lireHistorique($chemin): array
{
    if (file_exists($chemin)) {
        $contenu = file_get_contents($chemin);
        return json_decode($contenu, true) ?? [];
    }
    return [];
}

function sauvegarderHistorique(string $chemin, array $data): bool
{
    $fp = fopen($chemin, 'c+');
    if (!$fp) return false;
    if (flock($fp, LOCK_EX)) {
        ftruncate($fp, 0);
        rewind($fp);
        $ok = fwrite($fp, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
        fflush($fp);
        flock($fp, LOCK_UN);
        fclose($fp);
        return $ok;
    }
    fclose($fp);
    return false;
}



function getNewId(String $chemin)
{
    $data = lireHistorique($chemin);

    if (empty($data)) {
        return 1;
    }

    // Récupère tous les IDs
    $ids = array_column($data, 'id');
    return max($ids) + 1;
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

