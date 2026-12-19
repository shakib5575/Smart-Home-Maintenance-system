<?php
include "../Model/db.php";

if (isset($_GET["searchkey"])) {
    $mydb = new mydb();
    $conobj = $mydb->openConn();
    $result = $mydb->searchBooking($conobj, "bookings", $_GET["searchkey"]);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo json_encode($row);
    } else {
        echo "no data found";
    }

    $mydb->closeConn($conobj);
}
?>
