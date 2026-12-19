
<?php

include "../Model/db.php";

session_start();


// ADMIN CHECK

if (!isset($_SESSION["admin_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] != "Admin") {

    header("Location: ../View/Login.php");
    exit();

}


$mydb = new mydb();

$conobj = $mydb->openConn();


// TOTAL USERS

$result = $mydb->getTotalUsers($conobj);
$totalUsers = $result->fetch_assoc()["total"];


// TOTAL BOOKINGS

$result = $mydb->getTotalBookings($conobj);
$totalBookings = $result->fetch_assoc()["total"];


// TOTAL SERVICES

$result = $mydb->getAllServices($conobj);
$totalServices = $result->num_rows;


// PENDING BOOKINGS

$result = $mydb->getBookingsByStatus($conobj, "Pending");
$pendingBookings = $result->fetch_assoc()["total"];


// RECENT BOOKINGS

$result = $mydb->getAllBookings($conobj);

$recentBookings = [];

$count = 0;

while ($row = $result->fetch_assoc()) {

    if ($count < 3) {

        $recentBookings[] = $row;

        $count++;

    } else {

        break;

    }

}


$mydb->closeConn($conobj);

?>
