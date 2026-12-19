<?php
include "../Model/db.php";

$mydb = new mydb();
$conobj = $mydb->openConn();

if (isset($_POST["update_status"])) {
    $mydb->updateBookingStatus($conobj, "bookings", $_POST["booking_id"], $_POST["status"]);
    header("Location: ../View/assigned_bookings.php");
}

if (isset($_POST["delete_booking"])) {
    $mydb->deleteBooking($conobj, "bookings", $_POST["booking_id"]);
    header("Location: ../View/assigned_bookings.php");
}

$bookingsResult = $mydb->getAssignedBookings($conobj, "bookings");
$mydb->closeConn($conobj);
?>
