<?php

session_start();

include "../Model/db.php";

header("Content-Type: application/json");

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "customer") {

    http_response_code(401);
    echo json_encode(["error" => "Login required."]);
    exit();

}

$id = $_SESSION["user_id"];

$search = trim($_GET["search"] ?? "");
$status = $_GET["status"] ?? "";

$search = ltrim($search, "#");

if (!in_array($status, ["", "pending", "assigned",
    "in_progress", "completed", "cancelled"], true)) {

    http_response_code(400);
    echo json_encode(["error" => "Invalid status."]);
    exit();

}

$mydb = new mydb();
$connobj = $mydb->openConn();

$result = $mydb->filterBookings($connobj, "bookings",
                               $id, $search, $status);

$bookings = array();

if ($result) {

    while ($row = $result->fetch_assoc()) {

        $bookings[] = [

            "booking_id" => $row["booking_id"],
            "service_name" => $row["service_name"],
            "booking_date" => date("d M Y", strtotime($row["created_at"])),
            "service_date" => date("d M Y", strtotime($row["preferred_date"])),
            "provider_name" => $row["provider_name"] ?? "Not Assigned",
            "status" => $row["status"]

        ];

    }

}
else {

    http_response_code(500);
    $mydb->closeConn($connobj);

    echo json_encode(["error" => "Unable to load bookings."]);
    exit();

}

$mydb->closeConn($connobj);

echo json_encode($bookings);

?>