
<?php

session_start();

if (!isset($_SESSION["admin_id"]) ||
    $_SESSION["role"] != "Admin") {

    header("Location: ../View/Login.php");

    exit();

}

?>
