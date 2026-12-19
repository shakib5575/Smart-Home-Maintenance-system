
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


// AJAX BOOKING STATUS UPDATE

if (isset($_GET["id"]) && isset($_GET["status"])) {

    header("Content-Type: application/json");

    $id = (int)$_GET["id"];
    $status = $_GET["status"];

    $allowedStatus = [
        "Pending",
        "Scheduled",
        "In Progress",
        "Completed",
        "Cancelled"
    ];

    if ($id > 0 && in_array($status, $allowedStatus, true)) {

        $result = $mydb->updateBookingStatus(
            $conobj,
            $status,
            $id
        );

        if ($result) {

            echo json_encode([
                "success" => true,
                "message" => "Booking status updated successfully.",
                "status" => $status
            ]);

        } else {

            echo json_encode([
                "success" => false,
                "message" => "Booking update failed."
            ]);

        }

    } else {

        echo json_encode([
            "success" => false,
            "message" => "Invalid booking information."
        ]);

    }

    $mydb->closeConn($conobj);

    exit();

}


// DISPLAY ALL BOOKINGS

$result = $mydb->getAllBookings($conobj);

?>
