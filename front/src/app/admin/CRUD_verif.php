
<?php
function verif_admin(){
    if(!isset($_SESSION['username']) || $_SESSION['username'] != 'admin@localhost.fr'){
        header("Location: ../index.php");
    }
}
    
?>