<?php

session_start();

include "../Model/db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "customer") {
    header("Location: Login.php");
    exit();
}

$id = $_SESSION["user_id"];

$mydb = new mydb();
$connobj = $mydb->openConn();

$bookings = $mydb->getMyBookings($connobj, "bookings", $id);

if (!$bookings) {
    die("Unable to load bookings.");
}

$mydb->closeConn($connobj);

?>