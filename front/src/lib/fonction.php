<?php

/**
 * Lit et décode le contenu d’un fichier JSON.
 *
 * Cette fonction vérifie si le fichier existe, lit son contenu, puis le décode
 * en tableau associatif. Si le fichier n’existe pas ou si le JSON est invalide,
 * elle renvoie un tableau vide.
 *
 * @param string $chemin  Le chemin du fichier JSON à lire.
 *
 * @return array  Le contenu du fichier sous forme de tableau associatif,
 *                ou un tableau vide si le fichier est introuvable ou invalide.
 */
function readValuesFrom(string $chemin): array
{
    // vérifie si le chemin a au bout un fichier
    if (file_exists($chemin)) {
        $contenu = file_get_contents($chemin);
        return json_decode($contenu, true) ?? [];
    }
    return [];
}

/**
 * Sauvegarde des données dans un fichier JSON en toute sécurité.
 *
 * Cette fonction ouvre (ou crée) le fichier spécifié, verrouille son accès
 * pour éviter les écritures concurrentes, puis écrit le contenu JSON formaté.
 * Elle renvoie true si la sauvegarde a réussi, sinon false.
 *
 * @param string $chemin  Le chemin du fichier JSON à écrire.
 * @param array  $data    Les données à sauvegarder dans le fichier.
 *
 * @return bool  Retourne true si la sauvegarde est effectuée avec succès,
 *               sinon false (échec d’ouverture, d’écriture ou de verrouillage).
 */
function sauvegarderHistorique(string $chemin, array $data): bool
{
    //ouvre ou crée au chemin spécifié
    $fp = fopen($chemin, 'c+');

    if (!$fp){
        return false;
    }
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

/**
 * Génère un nouvel identifiant numérique pour un enregistrement JSON.
 *
 * Cette fonction lit le contenu du fichier JSON spécifié, extrait tous les identifiants existants
 * et renvoie le plus grand incrémenté de 1. Si le fichier est vide, elle retourne 1.
 *
 * @param string $chemin  Le chemin du fichier JSON contenant les données avec des IDs.
 *
 * @return int  Le nouvel identifiant disponible à utiliser.
 */
function getNewId(String $chemin) : int
{
    // Charger le fichier JSON
    $data = readValuesFrom($chemin);

    if (empty($data)) {
        return 1;
    }

    // Récupère tous les IDs
    $ids = array_column($data, 'id');
    return max($ids) + 1;
}

?>
