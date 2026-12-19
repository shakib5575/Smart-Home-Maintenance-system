<?php

// Session security settings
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


// Database connection
include_once __DIR__ . "/../model/db.php";

$emailErr = "";
$passwordErr = "";

$email = "";


// Create CSRF token
if (empty($_SESSION["csrf_token"])) {

    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

}


// Process Login Form
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $hasErr = false;


    // 1. Validate CSRF Token
    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {

        $passwordErr = "Invalid form submission. Please try again.";
        $hasErr = true;
    }


    // 2. Validate Email
    if ($email == "") {

        $emailErr = "Email is required.";
        $hasErr = true;

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $emailErr = "Invalid email format.";
        $hasErr = true;
    }


    // 3. Validate Password
    if ($password == "") {

        $passwordErr = "Password is required.";
        $hasErr = true;
    }


    // 4. Authenticate Provider
    if ($hasErr == false) {

        $mydb = new mydb();

        $connobj = $mydb->openConn();

        $provider = $mydb->checkLogin(
            $connobj,
            $email,
            $password
        );

        $mydb->closeConn($connobj);


        if ($provider) {

            
            session_regenerate_id(true);

            
            $_SESSION["provider_id"] = $provider["provider_id"];
            $_SESSION["email"] = $provider["email"];
            $_SESSION["name"] = $provider["name"];
            $_SESSION["role"] = "service_provider";

            
            $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

           
            header("Location: serviceProviderDashboard.php");
            exit();

        } else {

            $passwordErr = "Invalid email or password.";
        }
    }
}

?>