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


$job = null;

$detailsMessage = "";

$progress = 0;


// GET JOB ID
$jobID = $_GET["job_id"] ?? "";



if (
    $jobID === "" ||
    !ctype_digit((string)$jobID) ||
    (int)$jobID <= 0
) {

    $detailsMessage = "Invalid job ID.";

} else {

    // DATABASE CONNECTION
    $mydb = new mydb();

    $connobj = $mydb->openConn();


    if ($connobj) {

        // GET JOB DETAILS
        $job = $mydb->getJobDetails(
            $connobj,
            (int)$jobID,
            $providerID
        );


        $mydb->closeConn($connobj);


        
        if (!$job) {

            $detailsMessage = "Job details not found.";

        }

    } else {

        $detailsMessage = "Database connection failed.";

    }

}



if ($job) {

    $progress = (int)($job["progress"] ?? 0);

    if ($progress < 0) {

        $progress = 0;

    }

    if ($progress > 100) {

        $progress = 100;

    }

}

?>