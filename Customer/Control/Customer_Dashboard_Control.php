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


// Customer Information

$result = $mydb->getUserByID($connobj, "users", $id);

if ($result && $result->num_rows == 1) {

    $row = $result->fetch_assoc();

    if ($row["role"] != "customer" || $row["status"] != "active") {
        header("Location: Login.php");
        exit();
    }

    $fname = $row["fname"];
    $lname = $row["lname"];
}
else {
    header("Location: Login.php");
    exit();
}


// Booking Summary

$result = $mydb->getBookingSummary($connobj, $id);

if (!$result) {
    die("Unable to load booking summary.");
}

$row = $result->fetch_assoc();

$total = $row["total"];
$completed = $row["completed"];
$progress = $row["progress"];
$cancelled = $row["cancelled"];


// Recent Bookings

$recentBookings = $mydb->getRecentBookings($connobj, $id);

if (!$recentBookings) {
    die("Unable to load recent bookings.");
}


$mydb->closeConn($connobj);

?>