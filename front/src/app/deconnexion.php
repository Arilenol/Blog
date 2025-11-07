<?php
// On démarre l'ancienne session
session_start();

// On la supprime du navigateur
session_unset();
session_destroy();
header("Location: index.php");
exit;
?>
