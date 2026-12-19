<?php
session_start();
if (!isset($_SESSION["email"])) {
    header("Location: ../View/Login.php");
    exit();
}

include "../Model/db.php";

$newRequests = $activeJobs = $completedJobs = 0;

$mydb = new mydb();
$conobj = $mydb->openConn();

$res1 = $mydb->countByStatus($conobj, "bookings", "New");
if ($res1 && $res1->num_rows > 0) {
    $row1 = $res1->fetch_assoc();
    $newRequests = $row1["total"];
}

$res2 = $mydb->countByStatus($conobj, "bookings", "In Progress");
if ($res2 && $res2->num_rows > 0) {
    $row2 = $res2->fetch_assoc();
    $activeJobs = $row2["total"];
}

$res3 = $mydb->countByStatus($conobj, "bookings", "Completed");
if ($res3 && $res3->num_rows > 0) {
    $row3 = $res3->fetch_assoc();
    $completedJobs = $row3["total"];
}

$mydb->closeConn($conobj);
?>
