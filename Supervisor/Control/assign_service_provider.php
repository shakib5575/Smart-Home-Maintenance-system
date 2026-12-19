<?php
include "../Model/db.php";

$bookingError = $serviceError = $providerError = $hasError = "";
$selectedBookingId = $selectedService = "";

$mydb = new mydb();
$conobj = $mydb->openConn();

if (isset($_GET["id"])) {
    $selectedBookingId = $_GET["id"];
    $res = $mydb->getBookingById($conobj, "bookings", $selectedBookingId);
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $selectedService = $row["service"];
    }
}

if (isset($_POST["assign"])) {
    $booking_id = trim($_POST["booking_id"] ?? "");
    $service    = trim($_POST["service"] ?? "");
    $provider   = trim($_POST["provider"] ?? "");

    $selectedBookingId = $booking_id;
    $selectedService   = $service;

    if (empty($booking_id)) {
        $bookingError = "Booking ID is required.";
        $hasError = 1;
    }

    if (empty($service)) {
        $serviceError = "Service is required.";
        $hasError = 1;
    }

    if (empty($provider)) {
        $providerError = "Please select a provider.";
        $hasError = 1;
    }

    if (empty($hasError)) {
        $check = $mydb->getBookingById($conobj, "bookings", $booking_id);
        if ($check && $check->num_rows > 0) {
            $ok = $mydb->assignProvider($conobj, "bookings", $booking_id, $provider, "In Progress");
        } else {
            $today = date("Y-m-d");
            $ok = $mydb->insertAssignedBooking($conobj, "bookings", $booking_id, "Walk-in Customer", $service, $provider, $today, "In Progress");
        }

        if ($ok) {
            $mydb->closeConn($conobj);
            header("Location: ../View/assigned_bookings.php");
        } else {
            echo $conobj->error;
        }
    }
}

$providersResult = $mydb->getAvailableProviders($conobj, "service_providers");
$mydb->closeConn($conobj);
?>
