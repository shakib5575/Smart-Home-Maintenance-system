<?php

session_start();

include "../Model/db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "customer") {
    header("Location: Login.php");
    exit();
}

$serviceError=$descriptionError=$dateError=$timeError=
$addressError=$hasError="";

date_default_timezone_set("Asia/Dhaka");

if (isset($_POST["submit"])) {

    $service = $_POST["service"] ?? "";
    $description = trim($_POST["description"] ?? "");
    $date = $_POST["date"] ?? "";
    $time = $_POST["time"] ?? "";
    $address = trim($_POST["address"] ?? "");


    if (empty($service)) {
        $serviceError = "Please select a service.";
        $hasError=1;
    } elseif (!in_array($service, ["Plumbing", "Electrical", "AC", "Cleaning", "Appliance"])) {
        $serviceError = "Invalid service selection.";
        $hasError=1;
    }


    if (empty($description)) {
        $descriptionError = "Description cannot be empty.";
        $hasError=1;
    } elseif (mb_strlen($description) < 10) {
        $descriptionError = "Description must contain minimum 10 characters.";
        $hasError=1;
    }


    if (empty($date)) {
        $dateError = "Please select a date.";
        $hasError=1;
    } elseif (strtotime($date) === false || date("Y-m-d", strtotime($date)) != $date) {
        $dateError = "Invalid date.";
        $hasError=1;
    } elseif ($date < date("Y-m-d")) {
        $dateError = "Past date is not allowed.";
        $hasError=1;
    }


    if (empty($time)) {
        $timeError = "Please select a time.";
        $hasError=1;
    } elseif (!preg_match("/^([01][0-9]|2[0-3]):[0-5][0-9]$/", $time)) {
        $timeError = "Invalid time.";
        $hasError=1;
    } elseif (empty($dateError) && $date == date("Y-m-d") && $time < date("H:i")) {
        $timeError = "Past time is not allowed.";
        $hasError=1;
    }


    if (empty($address)) {
        $addressError = "Address cannot be empty.";
        $hasError=1;
    } elseif (mb_strlen($address) < 20) {
        $addressError = "Address must contain minimum 20 characters.";
        $hasError=1;
    }


    if (empty($hasError)) 
    {

        $mydb = new mydb();
        $connobj = $mydb->openConn();

        $customer_id = $_SESSION["user_id"];

        $result = $mydb->getServiceByCode($connobj, "services", $service);

        if ($result && $result->num_rows == 1) {

            $row = $result->fetch_assoc();
            $service_id = $row["service_id"];

            if ($mydb->insertBooking($connobj, "bookings",
                $customer_id, $service_id, $description,
                $date, $time, $address))
            {
                $mydb->closeConn($connobj);

                header("Location: MyBookings.php");
                exit();
            }
            else 
            {
                echo "Booking failed.";
            }

        }
        else 
        {
            $serviceError = "Service not found.";
        }

        $mydb->closeConn($connobj);
    }

}

?>