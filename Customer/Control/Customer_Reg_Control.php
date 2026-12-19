<?php

include "../Model/db.php";

$fnameError=$lnameError=$emailError=$phoneError=$addressError=
$passwordError=$confirmPasswordError=$termsError=$hasError="";

if (isset($_POST["submit"])) {

    $fname = trim($_POST["fname"] ?? "");
    $lname = trim($_POST["lname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmpassword = $_POST["confirmpassword"] ?? "";
    $terms = $_POST["terms"] ?? "";

    if (empty($fname)) {
        $fnameError = "First name is required.";
        $hasError=1;
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $fname)) {
        $fnameError = "First name must contain only letters and spaces.";
        $hasError=1;
    }


    if (empty($lname)) {
        $lnameError = "Last name is required.";
        $hasError=1;
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $lname)) {
        $lnameError = "Last name must contain only letters and spaces.";
        $hasError=1;
    }


    if (empty($email)) {
        $emailError = "Email is required.";
        $hasError=1;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Invalid email format.";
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
    }



    if (empty($password)) {
        $passwordError = "Password is required.";
        $hasError=1;
    } elseif (strlen($password) < 8) {
        $passwordError = "Password must contain at least 8 characters.";
        $hasError=1;
    }


    if (empty($confirmpassword)) {
        $confirmPasswordError = "Please confirm your password.";
        $hasError=1;
    } elseif ($password != $confirmpassword) {
        $confirmPasswordError = "Passwords do not match.";
        $hasError=1;
    }


    if (empty($terms)) {
        $termsError = "Please accept the Terms and Conditions.";
        $hasError=1;
    }



    if (empty($hasError))
    {
        $mydb = new mydb();
        $connobj = $mydb->openConn();

        if ($mydb->insertUser($connobj, "users", $fname, $lname, $email,
            $phone, $address, password_hash($password, PASSWORD_DEFAULT)))
        {
            $mydb->closeConn($connobj);

            header("Location: Login.php");
            exit();
        }
        else
        {
            if ($connobj->errno == 1062)
            {
                $emailError = "Email already registered.";
            }
            else
            {
                echo "Registration failed.";
            }

            $mydb->closeConn($connobj);
        }
    }

}



?>