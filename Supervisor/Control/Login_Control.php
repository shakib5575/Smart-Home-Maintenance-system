<?php
include "../Model/db.php";

session_start();

$emailErr = $passwordErr = $hasErr = "";

if (isset($_POST["submit"])) {
    if (empty($_POST["email"])) {
        $emailErr = "Email is required.";
        $hasErr = 1;
    } elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format.";
        $hasErr = 1;
    }

    if (empty($_POST["password"])) {
        $passwordErr = "Password is required.";
        $hasErr = 1;
    }

    if (empty($hasErr)) {
        $mydb = new mydb();
        $conobj = $mydb->openConn();

        $result = $mydb->checkLogin($conobj, "supervisor", $_POST["email"], $_POST["password"]);
        if ($result === true) {
            $_SESSION["email"] = $_POST["email"];

            if (isset($_POST["Remember"])) {
                setcookie("remember_email", $_POST["email"], time() + 3600, "/");
            }

            $mydb->closeConn($conobj);
            header("Location: ../View/supervisor_dashboard.php");
        } else {
            $passwordErr = "Invalid email or password.";
            $mydb->closeConn($conobj);
        }
    }
}
?>
