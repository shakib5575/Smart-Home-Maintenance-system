<?php
include "../Model/db.php";

$usernameError = $emailError = $passwordError = $confirmPasswordError =
$fullNameError = $genderError = $dobError = $phoneError = $addressError =
$serviceTypeError = $experienceError = $serviceAreaError = $portfolioError =
$photoError = $nidError = $confirmError = $hasError = "";

if (isset($_POST["submit"])) {

    $username         = trim($_POST["username"] ?? "");
    $email            = trim($_POST["email"] ?? "");
    $password         = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";
    $full_name        = trim($_POST["full_name"] ?? "");
    $gender           = $_POST["gender"] ?? "";
    $dob              = $_POST["dob"] ?? "";
    $phone            = trim($_POST["phone"] ?? "");
    $address          = trim($_POST["address"] ?? "");
    $service_type     = $_POST["service_type"] ?? "";
    $experience       = $_POST["experience"] ?? "";
    $service_area     = trim($_POST["service_area"] ?? "");
    $portfolio        = trim($_POST["portfolio"] ?? "");
    $confirm          = $_POST["confirm"] ?? "";

    if (empty($username)) {
        $usernameError = "Username is required.";
        $hasError = 1;
    }

    if (empty($email)) {
        $emailError = "Email is required.";
        $hasError = 1;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Invalid email format.";
        $hasError = 1;
    }

    if (empty($password)) {
        $passwordError = "Password is required.";
        $hasError = 1;
    } elseif (strlen($password) < 8) {
        $passwordError = "Password must contain at least 8 characters.";
        $hasError = 1;
    }

    if (empty($confirm_password)) {
        $confirmPasswordError = "Confirm password is required.";
        $hasError = 1;
    } elseif ($password !== $confirm_password) {
        $confirmPasswordError = "Passwords do not match.";
        $hasError = 1;
    }

    if (empty($full_name)) {
        $fullNameError = "Full name is required.";
        $hasError = 1;
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $full_name)) {
        $fullNameError = "Name must contain only letters and spaces.";
        $hasError = 1;
    }

    if (empty($gender)) {
        $genderError = "Please select your gender.";
        $hasError = 1;
    }

    if (empty($dob)) {
        $dobError = "Date of birth is required.";
        $hasError = 1;
    }

    if (empty($phone)) {
        $phoneError = "Phone number is required.";
        $hasError = 1;
    } elseif (!preg_match("/^[0-9]{11}$/", $phone)) {
        $phoneError = "Phone number must contain exactly 11 digits.";
        $hasError = 1;
    }

    if (empty($address)) {
        $addressError = "Address is required.";
        $hasError = 1;
    }

    if (empty($service_type)) {
        $serviceTypeError = "Please select your service type.";
        $hasError = 1;
    }

    if (empty($experience)) {
        $experienceError = "Please select your experience.";
        $hasError = 1;
    }

    if (empty($service_area)) {
        $serviceAreaError = "Service area is required.";
        $hasError = 1;
    }

    if (!empty($portfolio) && !filter_var($portfolio, FILTER_VALIDATE_URL)) {
        $portfolioError = "Invalid URL format.";
        $hasError = 1;
    }

    if (empty($_FILES["profile_photo"]["name"])) {
        $photoError = "Please enter a file.";
        $hasError = 1;
    } else {
        $photoFilename = "../uploads/" . time() . $_FILES["profile_photo"]["name"];
        move_uploaded_file($_FILES["profile_photo"]["tmp_name"], $photoFilename);
    }

    if (empty($_FILES["nid_certificate"]["name"])) {
        $nidError = "Please enter a file.";
        $hasError = 1;
    } else {
        $nidFilename = "../uploads/" . time() . $_FILES["nid_certificate"]["name"];
        move_uploaded_file($_FILES["nid_certificate"]["tmp_name"], $nidFilename);
    }

    if (empty($confirm)) {
        $confirmError = "Please agree to the terms.";
        $hasError = 1;
    }

    if (empty($hasError)) {
        $mydb = new mydb();
        $connobj = $mydb->openConn();
        if ($mydb->insertSupervisor(
            $connobj,
            "supervisor",
            $username,
            $email,
            password_hash($password, PASSWORD_DEFAULT),
            $full_name,
            $gender,
            $dob,
            $phone,
            $address,
            $service_type,
            $experience,
            $service_area,
            $portfolio,
            $photoFilename,
            $nidFilename
        )) {
            $reqId = "REQ-" . rand(1030, 9999);
            $today = date("Y-m-d");
            $mydb->insertBooking($connobj, "bookings", $reqId, $full_name, $service_type, $today, "New");

            $mydb->closeConn($connobj);
            header("Location: ../View/new_booking_requests.php");
        } else {
            echo $connobj->error;
        }
    }
}
?>
