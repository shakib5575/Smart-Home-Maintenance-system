<?php

session_start();

include "../Model/db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "customer") {
    header("Location: Login.php");
    exit();
}

$id = $_SESSION["user_id"];


$mydb = new mydb();
$connobj = $mydb->openConn();

$result = $mydb->getUserByID($connobj, "users", $id);

if ($result && $result->num_rows == 1) {

    $row = $result->fetch_assoc();

    if ($row["role"] != "customer" || $row["status"] != "active") {
        $mydb->closeConn($connobj);

        header("Location: Login.php");
        exit();
    }

    $fname = $row["fname"];
    $lname = $row["lname"];
    $email = $row["email"];
    $phone = $row["phone"];
    $address = $row["address"];

}
else {

    $mydb->closeConn($connobj);

    header("Location: Login.php");
    exit();
}

$mydb->closeConn($connobj);


$fnameError=$lnameError=$emailError=$phoneError=
$addressError=$updateError=$hasError="";

if (!isset($_SESSION["profile_token"])) {
    $_SESSION["profile_token"] = bin2hex(random_bytes(16));
}


if (isset($_POST["submit"])) {

    $fname = trim($_POST["fname"] ?? "");
    $lname = trim($_POST["lname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $address = trim($_POST["address"] ?? "");


    if (empty($fname)) {
        $fnameError = "First name is required.";
        $hasError=1;
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $fname)) {
        $fnameError = "First name must contain only letters and spaces.";
        $hasError=1;
    } elseif (!preg_match("/^[A-Z]/", $fname)) {
        $fnameError = "First letter must be uppercase.";
        $hasError=1;
    }


    if (empty($lname)) {
        $lnameError = "Last name is required.";
        $hasError=1;
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $lname)) {
        $lnameError = "Last name must contain only letters and spaces.";
        $hasError=1;
    } elseif (!preg_match("/^[A-Z]/", $lname)) {
        $lnameError = "First letter must be uppercase.";
        $hasError=1;
    }


    if (empty($email)) {
        $emailError = "Email is required.";
        $hasError=1;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Invalid email format.";
        $hasError=1;
    } elseif (!preg_match("/@gmail\.com$/", $email)) {
        $emailError = "Please enter a valid Gmail address.";
        $hasError=1;
    }


    if (empty($phone)) {
        $phoneError = "Phone number is required.";
        $hasError=1;
    } elseif (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        $phoneError = "Enter a valid 11 digit phone number.";
        $hasError=1;
    }


    if (empty($address)) {
        $addressError = "Address is required.";
        $hasError=1;
    } elseif (mb_strlen($address) < 20) {
        $addressError = "Address must contain minimum 20 characters.";
        $hasError=1;
    }


    // Update Profile

    if (empty($hasError)) {

        $token = $_POST["profile_token"] ?? "";

        if (is_string($token) && hash_equals($_SESSION["profile_token"], $token)) {

            $mydb = new mydb();
            $connobj = $mydb->openConn();

            if ($mydb->updateUserByID($connobj, "users", $fname,
                $lname, $email, $phone, $address, $id))
            {
                $_SESSION["email"] = $email;

                $mydb->closeConn($connobj);

                header("Location: MyProfile.php?updated=1");
                exit();
            }
            else {

                if ($connobj->errno == 1062) {
                    $emailError = "Email already registered.";
                }
                else {
                    $updateError = "Profile update failed.";
                }

            }

            $mydb->closeConn($connobj);

        }
        else {
            $updateError = "Invalid request.";
        }

    }

}

?>