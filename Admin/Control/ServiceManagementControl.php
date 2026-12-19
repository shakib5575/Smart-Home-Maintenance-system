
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


// ADD SERVICE

if (isset($_POST["addService"])) {

    $name = trim($_POST["service_name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $price = $_POST["price"] ?? "";

    if ($name != "" && $price != "" && is_numeric($price) && $price >= 0) {

        $mydb->insertService(
            $conobj,
            $name,
            $description,
            $price
        );

        $_SESSION["service_success"] = "Service added successfully!";

    } else {

        $_SESSION["service_error"] = "Please enter valid service information.";

    }

    $mydb->closeConn($conobj);

    header("Location: ../View/ServiceManagement.php");
    exit();

}


// UPDATE SERVICE

if (isset($_POST["updateService"])) {

    $id = (int)($_POST["service_id"] ?? 0);
    $name = trim($_POST["service_name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $price = $_POST["price"] ?? "";

    if ($id > 0 && $name != "" && $price != "" &&
        is_numeric($price) && $price >= 0) {

        $mydb->updateService(
            $conobj,
            $id,
            $name,
            $description,
            $price
        );

        $_SESSION["service_success"] = "Service updated successfully!";

    } else {

        $_SESSION["service_error"] = "Please enter valid service information.";

    }

    $mydb->closeConn($conobj);

    header("Location: ../View/ServiceManagement.php");
    exit();

}


// DELETE SERVICE

if (isset($_GET["delete"])) {

    $id = (int)$_GET["delete"];

    if ($id > 0) {

        $mydb->deleteService($conobj, $id);

    }

    $mydb->closeConn($conobj);

    header("Location: ../View/ServiceManagement.php");
    exit();

}


// ACTIVATE / DEACTIVATE SERVICE

if (isset($_GET["id"]) && isset($_GET["status"])) {

    $id = (int)$_GET["id"];
    $status = $_GET["status"];

    if ($id > 0 && ($status == "Active" || $status == "Inactive")) {

        $mydb->updateServiceStatus(
            $conobj,
            $status,
            $id
        );

    }

    $mydb->closeConn($conobj);

    header("Location: ../View/ServiceManagement.php");
    exit();

}


// GET SERVICE FOR EDIT

$editService = null;

if (isset($_GET["edit"])) {

    $id = (int)$_GET["edit"];

    $result = $mydb->getServiceById($conobj, $id);

    if ($result && $result->num_rows > 0) {

        $editService = $result->fetch_assoc();

    }

}


// DISPLAY ALL SERVICES

$result = $mydb->getAllServices($conobj);

?>
