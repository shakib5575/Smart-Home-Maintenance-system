<?php

session_start();

include "../Model/db.php";

$emailErr=$passwordErr=$hasErr="";

$email = $_COOKIE["remember_email"] ?? "";

$remember = isset($_COOKIE["remember_email"]);


if (isset($_POST["submit"])) {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $remember = isset($_POST["Remember"]);


    if (empty($email)) {
        $emailErr = "Email is required.";
        $hasErr=1;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format.";
        $hasErr=1;
    }


    if (empty($password)) {
        $passwordErr = "Password is required.";
        $hasErr=1;
    }


    if (empty($hasErr)) {

        $mydb = new mydb();
        $connobj = $mydb->openConn();

        $user = $mydb->checkLogin($connobj, "users", $email, $password);

        $mydb->closeConn($connobj);

        if ($user) {

            if ($user["role"] == "customer" && $user["status"] == "active") {

                session_regenerate_id(true);

                $_SESSION["user_id"] = $user["user_id"];
                $_SESSION["email"] = $user["email"];
                $_SESSION["role"] = $user["role"];


                // Remember Me Cookie

                if ($remember) {

                    setcookie("remember_email", $email,
                        time() + (86400 * 30), "/WebTechProject/", "", false, true);

                }
                else {

                    setcookie("remember_email", "",
                        time() - 3600, "/WebTechProject/", "", false, true);

                }


                header("Location: CustomerDashboard.php");
                exit();

            }
            else {
                $passwordErr = "This account cannot access the customer dashboard.";
            }

        }
        else {
            $passwordErr = "Invalid email or password.";
        }

    }

}

?>