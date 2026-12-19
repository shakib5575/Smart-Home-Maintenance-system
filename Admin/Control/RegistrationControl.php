
<?php

include "../Model/db.php";

session_start();

$nameError = $emailError = $phoneError = "";
$usernameError = $passwordError = "";
$confirmPasswordError = $codeError = $nidError = "";

$hasError = 0;


// GET FORM DATA

if (isset($_POST["submit"])) {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirmpassword"] ?? "";
    $code = $_POST["code"] ?? "";


    // NAME VALIDATION

    if (empty($name)) {

        $nameError = "Full name is required.";
        $hasError = 1;

    }
    elseif ($name[0] != strtoupper($name[0])) {

        $nameError = "First letter must be capital.";
        $hasError = 1;

    }


    // EMAIL VALIDATION

    if (empty($email)) {

        $emailError = "Email is required.";
        $hasError = 1;

    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)
            || !preg_match("/\.com$/i", $email)) {

        $emailError = "Invalid email format. Email must end with .com.";
        $hasError = 1;

    }


    // PHONE VALIDATION

    if (empty($phone)) {

        $phoneError = "Phone number is required.";
        $hasError = 1;

    }
    elseif (!preg_match("/^\+8801[0-9]{9}$/", $phone)) {

        $phoneError = "Use +8801XXXXXXXXX format.";
        $hasError = 1;

    }


    // USERNAME VALIDATION

    if (empty($username)) {

        $usernameError = "Username is required.";
        $hasError = 1;

    }
    elseif ($username[0] != "@") {

        $usernameError = "Username must start with @.";
        $hasError = 1;

    }


    // PASSWORD VALIDATION

    if (empty($password)) {

        $passwordError = "Password is required.";
        $hasError = 1;

    }
    elseif (strlen($password) < 8) {

        $passwordError = "Password must contain at least 8 characters.";
        $hasError = 1;

    }
    elseif (!preg_match("/[0-9]/", $password)) {

        $passwordError = "Password must contain a number.";
        $hasError = 1;

    }
    elseif (!preg_match("/[^A-Za-z0-9]/", $password)) {

        $passwordError = "Password must contain a special character.";
        $hasError = 1;

    }


    // CONFIRM PASSWORD

    if (empty($confirmPassword)) {

        $confirmPasswordError = "Please confirm your password.";
        $hasError = 1;

    }
    elseif ($password != $confirmPassword) {

        $confirmPasswordError = "Passwords do not match.";
        $hasError = 1;

    }


    // SECURITY CODE

    if (empty($code)) {

        $codeError = "Security code is required.";
        $hasError = 1;

    }
    elseif ($code != "347812") {

        $codeError = "Invalid security code.";
        $hasError = 1;

    }


    // NID PHOTO VALIDATION

    if (!isset($_FILES["nid"]) ||
        $_FILES["nid"]["error"] == 4) {

        $nidError = "Please upload your NID photo.";
        $hasError = 1;

    }
    elseif ($_FILES["nid"]["error"] != 0) {

        $nidError = "File upload failed.";
        $hasError = 1;

    }
    else {

        $imageInfo = getimagesize($_FILES["nid"]["tmp_name"]);

        if ($imageInfo === false) {

            $nidError = "Only image files are allowed.";
            $hasError = 1;

        }
        elseif (!in_array($imageInfo["mime"],
            ["image/jpeg", "image/png"])) {

            $nidError = "Only JPG and PNG images are allowed.";
            $hasError = 1;

        }
        elseif ($_FILES["nid"]["size"] > 2 * 1024 * 1024) {

            $nidError = "Image size must be below 2 MB.";
            $hasError = 1;

        }

    }


    // DATABASE WORK

    if ($hasError == 0) {

        $mydb = new mydb();

        $conobj = $mydb->openConn();


        // CHECK EMAIL

        $result = $mydb->getUserByEmail(
            $conobj,
            "user",
            $email
        );

        if ($result && $result->num_rows > 0) {

            $emailError = "Email already exists.";
            $hasError = 1;

        }


        // CHECK USERNAME

        $result = $mydb->getUserByUsername(
            $conobj,
            "user",
            $username
        );

        if ($result && $result->num_rows > 0) {

            $usernameError = "Username already exists.";
            $hasError = 1;

        }


        // UPLOAD AND INSERT

        if ($hasError == 0) {

            $folder = __DIR__ . "/../uploads/";

            if (!is_dir($folder)) {

                mkdir($folder, 0777, true);

            }

            // Use a generated filename

            $extension = ($imageInfo["mime"] == "image/png")
                         ? ".png" : ".jpg";

            $filename = time() . "_" . uniqid() . $extension;

            $uploadPath = $folder . $filename;

            $filePath = "../uploads/" . $filename;


            if (move_uploaded_file(
                $_FILES["nid"]["tmp_name"],
                $uploadPath
            )) {

                // ADMIN INFORMATION

                $role = "Admin";
                $status = "Active";

                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );


                // INSERT USER

                $insertResult = $mydb->insertUser(
                    $conobj,
                    "user",
                    $name,
                    $username,
                    $email,
                    $hashedPassword,
                    $phone,
                    $role,
                    $status,
                    $filePath
                );


                if ($insertResult) {

                    $mydb->closeConn($conobj);

                    $_SESSION["registration_success"] =
                    "Admin Account Successfully Created!";

                    header("Location: ../View/Registration.php");

                    exit();

                }
                else {

                    unlink($uploadPath);

                    $nidError = "Registration failed. Please try again.";

                    $hasError = 1;

                }

            }
            else {

                $nidError = "Unable to upload NID photo.";

                $hasError = 1;

            }

        }


        $mydb->closeConn($conobj);

    }


    // SEND ERROR TO REGISTRATION PAGE

    if ($hasError == 1) {

        $_SESSION["registration_errors"] = [

            "name" => $nameError,
            "email" => $emailError,
            "phone" => $phoneError,
            "username" => $usernameError,
            "password" => $passwordError,
            "confirmpassword" => $confirmPasswordError,
            "code" => $codeError,
            "nid" => $nidError

        ];

        header("Location: ../View/Registration.php");

        exit();

    }

}
else {

    header("Location: ../View/Registration.php");

    exit();

}

?>
