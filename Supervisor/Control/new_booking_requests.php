<?php
include "../Model/db.php";

$mydb = new mydb();
$conobj = $mydb->openConn();

if (isset($_POST["delete_request"])) {
    $mydb->deleteBooking($conobj, "bookings", $_POST["booking_id"]);
    header("Location: ../View/new_booking_requests.php");
}

$requestsResult = $mydb->getBookingsByStatus($conobj, "bookings", "New");
$mydb->closeConn($conobj);
?>
