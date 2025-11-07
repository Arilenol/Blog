<?php
declare(strict_types=1);
session_start();

// 1) Vider toutes les données de session
$_SESSION = [];

// 2) Supprimer le cookie de session (très important)
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// 3) Détruire la session serveur
session_destroy();

// 4) (Optionnel) Empêcher le cache
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

// 5) Rediriger (cache-bust pour éviter un header mis en cache)
header('Location: index.php?logged_out=1');
exit;
