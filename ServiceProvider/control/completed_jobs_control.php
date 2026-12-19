<?php

// START SESSION SECURELY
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


// INCLUDE DATABASE MODEL
require_once __DIR__ . "/../model/db.php";


// CHECK LOGIN SESSION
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


// INITIALIZE VARIABLES
$completedJobs = [];

$totalCompletedJobs = 0;
$monthlyCompletedJobs = 0;

$databaseError = "";


// DATABASE CONNECTION
$mydb = new mydb();

$connobj = $mydb->openConn();


// GET COMPLETED JOBS
if ($connobj) {

    // Retrieve all completed jobs
    $result = $mydb->getCompletedJobs(
        $connobj,
        $providerID
    );

    if ($result !== false) {

        $completedJobs = $result;

        $totalCompletedJobs = count($completedJobs);

    } else {

        $databaseError = "Unable to load completed jobs.";

    }


    // Retrieve completed jobs for the current month
    $monthlyResult = $mydb->getMonthlyCompletedJobs(
        $connobj,
        $providerID
    );

    if ($monthlyResult !== false) {

        $monthlyCompletedJobs = (int)$monthlyResult;

    } else {

        $databaseError = "Unable to load monthly completed jobs.";

    }


    // CLOSE DATABASE CONNECTION
    $mydb->closeConn($connobj);

} else {

    $databaseError = "Database connection failed.";

}

?>