<?php
include "../Model/db.php";

$booking_id = "BK-3051";
if (isset($_GET["id"])) {
    $booking_id = $_GET["id"];
}

$customer = $service = $provider = $status = "";

$mydb = new mydb();
$conobj = $mydb->openConn();

if (isset($_POST["update_progress"])) {
    $mydb->updateBookingStatus($conobj, "bookings", $booking_id, $_POST["status"]);
    header("Location: ../View/booking_details.php?id=" . $booking_id);
}

$result = $mydb->getBookingById($conobj, "bookings", $booking_id);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $booking_id = $row["booking_id"];
        $customer   = $row["customer"];
        $service    = $row["service"];
        $provider   = $row["provider"];
        $status     = $row["status"];
    }
}

$mydb->closeConn($conobj);
?>
