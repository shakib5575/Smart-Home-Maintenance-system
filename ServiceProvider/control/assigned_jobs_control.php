<?php

if (session_status() === PHP_SESSION_NONE) {

    ini_set("session.use_strict_mode", 1);

    session_set_cookie_params([
        "lifetime" => 0,
        "path" => "/",
        "domain" => "",
        "secure" => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
        "httponly" => true,
        "samesite" => "Lax"
    ]);

    session_start();
}




require_once __DIR__ . "/../model/db.php";


if (
    !isset($_SESSION["provider_id"]) ||
    !isset($_SESSION["name"]) ||
    !isset($_SESSION["email"]) ||
    ($_SESSION["role"] ?? "") !== "service_provider"
) {

    header("Location: ../view/Login.php");
    exit();

}


$providerID = (int)$_SESSION["provider_id"];

$providerName = $_SESSION["name"];

$providerEmail = $_SESSION["email"];



$assignedJobs = [];

$totalJobs = 0;

$pendingJobs = 0;

$databaseError = "";


$mydb = new mydb();

$connobj = $mydb->openConn();


if ($connobj) {

    $result = $mydb->getAssignedJobs(
        $connobj,
        $providerID
    );

    if ($result) {

        while ($row = $result->fetch_assoc()) {

            $assignedJobs[] = $row;

            $totalJobs++;

            if ($row["status"] === "Pending") {

                $pendingJobs++;

            }

        }

    } else {

        $databaseError = "Unable to load assigned jobs.";

    }


    

    $mydb->closeConn($connobj);

} else {

    $databaseError = "Database connection failed.";

}

?>