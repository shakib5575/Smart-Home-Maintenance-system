<?php

session_start();

include "../Model/db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "customer") {
    header("Location: Login.php");
    exit();
}

$mydb = new mydb();
$connobj = $mydb->openConn();

$services = $mydb->getAllServices($connobj, "services");

if (!$services) {
    die("Unable to load services.");
}

$mydb->closeConn($connobj);

?>