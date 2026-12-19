<?php

// START SESSION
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


//  DATABASE MODEL
require_once __DIR__ . "/../model/db.php";


//  LOGIN SESSION
if (
    !isset($_SESSION["provider_id"]) ||
    !isset($_SESSION["name"]) ||
    !isset($_SESSION["email"]) ||
    ($_SESSION["role"] ?? "") !== "service_provider"
) {

    header("Location: ../view/Login.php");
    exit();
}


// GET PROVIDER INFORMATION
$providerID = (int)$_SESSION["provider_id"];
$providerName = $_SESSION["name"];

$activeJobs = [];

$totalActive = 0;
$totalProgress = 0;

$databaseError = "";


// DATABASE CONNECTION
$mydb = new mydb();

$connobj = $mydb->openConn();

if ($connobj) {

    $result = $mydb->getAssignedJobs($connobj, $providerID);

    if ($result) {

        while ($row = $result->fetch_assoc()) {

            if (
                $row["status"] === "Accepted" ||
                $row["status"] === "In Progress"
            ) {

                $activeJobs[] = $row;

                $totalActive++;

                if ($row["status"] === "In Progress") {

                    $totalProgress++;

                }

            }

        }

    } else {

        $databaseError = "Unable to load active jobs.";

    }

    $mydb->closeConn($connobj);

} else {

    $databaseError = "Database connection failed.";

}

?>