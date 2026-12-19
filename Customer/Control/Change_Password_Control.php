<?php

session_start();

include "../Model/db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "customer") {
    header("Location: Login.php");
    exit();
}

$id = $_SESSION["user_id"];

$currentPasswordError=$newPasswordError=$confirmPasswordError=
$updateError=$hasError="";


if (isset($_POST["submit"])) {

    $currentpassword = $_POST["currentpassword"] ?? "";
    $newpassword = $_POST["newpassword"] ?? "";
    $confirmpassword = $_POST["confirmpassword"] ?? "";


    if (empty($currentpassword)) {
        $currentPasswordError = "Current password is required.";
        $hasError=1;
    }


    if (empty($newpassword)) {
        $newPasswordError = "New password is required.";
        $hasError=1;
    } elseif (strlen($newpassword) < 8) {
        $newPasswordError = "Password must contain at least 8 characters.";
        $hasError=1;
    } elseif (!preg_match("/[@#$%!]/", $newpassword)) {
        $newPasswordError = "Password must contain a special character.";
        $hasError=1;
    } elseif ($newpassword === $currentpassword) {
        $newPasswordError = "New password cannot be the same as current password.";
        $hasError=1;
    }


    if (empty($confirmpassword)) {
        $confirmPasswordError = "Please confirm your new password.";
        $hasError=1;
    } elseif ($newpassword !== $confirmpassword) {
        $confirmPasswordError = "Passwords do not match.";
        $hasError=1;
    }


    // Database Password Verification and Update

    if (empty($hasError)) {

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

            if (password_verify($currentpassword, $row["password"])) {

                $password = password_hash($newpassword, PASSWORD_DEFAULT);

                if ($mydb->updatePasswordByID($connobj, "users",
                    $password, $id))
                {
                    $mydb->closeConn($connobj);

                    header("Location: ChangePassword.php?updated=1");
                    exit();
                }
                else {
                    $updateError = "Password update failed.";
                }

            }
            else {
                $currentPasswordError = "Current password is incorrect.";
            }

        }
        else {
            $updateError = "User not found.";
        }

        $mydb->closeConn($connobj);

    }

}

?>