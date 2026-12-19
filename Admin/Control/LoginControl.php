
<?php

include "../Model/db.php";

session_start();

$emailError = "";
$passwordError = "";
$loginError = "";

if (isset($_POST["login"])) {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    // EMAIL VALIDATION

    if (empty($email)) {

        $emailError = "Email is required.";

    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $emailError = "Invalid email format.";

    }

    // PASSWORD VALIDATION

    if (empty($password)) {

        $passwordError = "Password is required.";

    }

    // CHECK LOGIN

    if (empty($emailError) && empty($passwordError)) {

        $mydb = new mydb();

        $conobj = $mydb->openConn();

        $result = $mydb->checkLogin(
            $conobj,
            "user",
            $email,
            $password
        );

        if ($result !== false) {

            // CHECK ADMIN ROLE AND STATUS

            if ($result["role"] == "Admin" &&
                $result["status"] == "Active") {

                session_regenerate_id(true);

                $_SESSION["admin_id"] = $result["id"];
                $_SESSION["admin_name"] = $result["name"];
                $_SESSION["email"] = $result["email"];
                $_SESSION["role"] = $result["role"];


                // REMEMBER EMAIL USING COOKIE

                if (isset($_POST["remember"])) {

                    setcookie(
                        "admin_email",
                        $email,
                        time() + (30 * 24 * 60 * 60),
                        "/"
                    );

                }
                else {

                    setcookie(
                        "admin_email",
                        "",
                        time() - 3600,
                        "/"
                    );

                }


                $mydb->closeConn($conobj);

                header("Location: ../View/AdminDashboard.php");

                exit();

            }
            else {

                $loginError = "Your account is not authorized as an active Admin.";

            }

        }
        else {

            $loginError = "Incorrect email or password.";

        }

        $mydb->closeConn($conobj);

    }


    // SEND ERROR TO LOGIN PAGE

    if (!empty($emailError) ||
        !empty($passwordError) ||
        !empty($loginError)) {

        $_SESSION["login_errors"] = [

            "email" => $emailError,
            "password" => $passwordError,
            "login" => $loginError

        ];

        header("Location: ../View/Login.php");

        exit();

    }

}
else {

    header("Location: ../View/Login.php");

    exit();

}

?>
