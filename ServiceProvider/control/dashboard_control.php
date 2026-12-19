<?php

// Start session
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

    header("Location: Login.php");
    exit();

}

$providerID = (int)$_SESSION["provider_id"];

$providerName = $_SESSION["name"];

$providerEmail = $_SESSION["email"];


// Database connection
$mydb = new mydb();

$connobj = $mydb->openConn();

$dashboardCounts = $mydb->getDashboardCounts(
    $connobj,
    $providerID
);

$recentJobs = $mydb->getAssignedJobs(
    $connobj,
    $providerID
);


$mydb->closeConn($connobj);

$assignedJobs = (int)($dashboardCounts["pending_jobs"] ?? 0);

$activeJobs = (int)($dashboardCounts["active_jobs"] ?? 0);

$completedJobs = (int)($dashboardCounts["completed_jobs"] ?? 0);

$totalJobs = (int)($dashboardCounts["total_jobs"] ?? 0);

if ($totalJobs > 0) {

    $assignedPercent = ($assignedJobs / $totalJobs) * 100;

    $activePercent = ($activeJobs / $totalJobs) * 100;

    $completedPercent = ($completedJobs / $totalJobs) * 100;

} else {

    $assignedPercent = 0;

    $activePercent = 0;

    $completedPercent = 0;

}


$assignedBarHeight = max(5, ($assignedPercent / 100) * 170);

$activeBarHeight = max(5, ($activePercent / 100) * 170);

$completedBarHeight = max(5, ($completedPercent / 100) * 170);

$assignedBarHeight = min(170, $assignedBarHeight);

$activeBarHeight = min(170, $activeBarHeight);

$completedBarHeight = min(170, $completedBarHeight);

?>