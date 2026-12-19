<?php
include "../Model/db.php";

$providerError = "";
$mydb = new mydb();
$conobj = $mydb->openConn();

if (isset($_POST["add_provider"])) {
    $name         = trim($_POST["name"] ?? "");
    $service_area = trim($_POST["service_area"] ?? "");
    $availability = $_POST["availability"] ?? "Available";

    if (empty($name) || empty($service_area)) {
        $providerError = "Provider name and service area are required.";
    } else {
        $mydb->insertProvider($conobj, "service_providers", $name, $service_area, $availability);
        header("Location: ../View/service_providers.php");
    }
}

if (isset($_POST["update_availability"])) {
    $mydb->updateProviderAvailability($conobj, "service_providers", $_POST["provider_id"], $_POST["availability"]);
    header("Location: ../View/service_providers.php");
}

$providersResult = $mydb->getAllProviders($conobj, "service_providers");
$mydb->closeConn($conobj);
?>
