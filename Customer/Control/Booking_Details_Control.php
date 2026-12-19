<?php

session_start();

include "../Model/db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "customer") {
    header("Location: Login.php");
    exit();
}

$customer_id = $_SESSION["user_id"];
$booking_id = (int)($_GET["id"] ?? 0);

$deleteError = "";

if (!isset($_SESSION["delete_token"])) {
    $_SESSION["delete_token"] = bin2hex(random_bytes(16));
}

$mydb = new mydb();
$connobj = $mydb->openConn();

$result = $mydb->getBookingDetails($connobj, "bookings",
                                  $booking_id, $customer_id);

if ($result && $result->num_rows == 1) {

    $booking = $result->fetch_assoc();

}
else {
    $mydb->closeConn($connobj);

    header("Location: MyBookings.php");
    exit();
}

if (isset($_POST["delete"])) {

    $token = $_POST["delete_token"] ?? "";

    if (is_string($token) && hash_equals($_SESSION["delete_token"], $token)) {

        if ($mydb->deleteBooking($connobj, "bookings",
            $booking_id, $customer_id) && $connobj->affected_rows == 1)
        {
            $mydb->closeConn($connobj);

            header("Location: MyBookings.php");
            exit();
        }
        else {
            $deleteError = "This booking cannot be deleted.";
        }

    }
    else {
        $deleteError = "Invalid request.";
    }

}

$mydb->closeConn($connobj);

$statusClass = "pending";

if ($booking["status"] == "completed") {
    $statusClass = "completed";
}
elseif ($booking["status"] == "in_progress") {
    $statusClass = "progress";
}
elseif ($booking["status"] == "cancelled") {
    $statusClass = "cancelled";
}

$status = $booking["status"];

$assigned = false;
$started = false;
$completed = false;

if ($status == "assigned" || $status == "in_progress" ||
    $status == "completed" || !empty($booking["assigned_at"])) {

    $assigned = true;
}

if ($status == "in_progress" || $status == "completed" ||
    !empty($booking["started_at"])) {

    $started = true;
}

if ($status == "completed") {

    $completed = true;
}

?>