<?php

include_once __DIR__ . "/../model/db.php";

$errors = [];
$success = "";

$mydb = new mydb();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Validate Full Name
    $name = trim($_POST["name"] ?? "");

    if ($name == "") {
        $errors["name"] = "Name is required.";
    } elseif (!preg_match("/^[A-Za-z ]+$/", $name)) {
        $errors["name"] = "Name can contain only letters and spaces.";
    }


    // 2. Validate NID
    $nid = trim($_POST["nid"] ?? "");

    if ($nid == "") {
        $errors["nid"] = "NID number is required.";
    } elseif (!ctype_digit($nid)) {
        $errors["nid"] = "NID must contain only numbers.";
    } elseif (!in_array(strlen($nid), [10, 13, 17])) {
        $errors["nid"] = "NID must be 10, 13, or 17 digits.";
    }


    // 3. Validate Date of Birth
    $dob = trim($_POST["dob"] ?? "");

    if ($dob == "") {
        $errors["dob"] = "Date of birth is required.";
    } else {

        $birthDate = DateTime::createFromFormat("!Y-m-d", $dob);
        $dateErrors = DateTime::getLastErrors();

        if (
            !$birthDate ||
            ($dateErrors !== false &&
                ($dateErrors["warning_count"] > 0 ||
                 $dateErrors["error_count"] > 0)) ||
            $birthDate->format("Y-m-d") !== $dob
        ) {
            $errors["dob"] = "Enter a valid date of birth.";
        } else {

            $today = new DateTime("today");

            if ($birthDate > $today) {
                $errors["dob"] = "Date of birth cannot be in the future.";
            } elseif ($birthDate->diff($today)->y < 18) {
                $errors["dob"] = "You must be at least 18 years old.";
            }
        }
    }


    // 4. Validate Experience
    $experience = trim($_POST["experience"] ?? "");

    if ($experience === "") {
        $errors["experience"] = "Experience is required.";
    } elseif (!ctype_digit($experience)) {
        $errors["experience"] = "Experience must be a whole number.";
    } elseif ((int)$experience > 50) {
        $errors["experience"] = "Experience cannot exceed 50 years.";
    }


    // 5. Validate Profile Picture
    $extension = "";
    $temporaryFile = "";

    if (!isset($_FILES["profilePicture"])) {

        $errors["picture"] = "Profile picture is required.";

    } elseif ($_FILES["profilePicture"]["error"] == UPLOAD_ERR_NO_FILE) {

        $errors["picture"] = "Please upload a profile picture.";

    } elseif ($_FILES["profilePicture"]["error"] != UPLOAD_ERR_OK) {

        $errors["picture"] = "There was a problem uploading the picture.";

    } else {

        $fileName = $_FILES["profilePicture"]["name"];
        $temporaryFile = $_FILES["profilePicture"]["tmp_name"];
        $fileSize = $_FILES["profilePicture"]["size"];

        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $allowedExtensions = ["jpg", "jpeg", "png"];
        $allowedMimeTypes = ["image/jpeg", "image/png"];

        if (!in_array($extension, $allowedExtensions)) {

            $errors["picture"] = "Only JPG, JPEG, and PNG files are allowed.";

        } elseif ($fileSize > 2 * 1024 * 1024) {

            $errors["picture"] = "Picture size must not exceed 2 MB.";

        } elseif (!is_uploaded_file($temporaryFile)) {

            $errors["picture"] = "Invalid uploaded file.";

        } else {

            $mimeType = mime_content_type($temporaryFile);
            $imageInfo = getimagesize($temporaryFile);

            if (
                !in_array($mimeType, $allowedMimeTypes) ||
                $imageInfo === false
            ) {
                $errors["picture"] = "Invalid image file.";

            } elseif (
                ($extension == "png" && $mimeType != "image/png") ||
                (in_array($extension, ["jpg", "jpeg"]) &&
                 $mimeType != "image/jpeg")
            ) {
                $errors["picture"] = "File extension does not match the image type.";
            }
        }
    }


    // 6. Validate Email
    $email = trim($_POST["email"] ?? "");

    if ($email == "") {
        $errors["email"] = "Email address is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Enter a valid email address.";
    }


    // 7. Validate Mobile Number
    $mobile = trim($_POST["mobile"] ?? "");

    if ($mobile == "") {
        $errors["mobile"] = "Mobile number is required.";
    } elseif (!preg_match("/^01[3-9][0-9]{8}$/", $mobile)) {
        $errors["mobile"] = "Enter a valid Bangladesh mobile number.";
    }


    // 8. Validate Password
    $password = $_POST["password"] ?? "";

    if ($password == "") {
        $errors["password"] = "Password is required.";
    } elseif (strlen($password) < 9) {
        $errors["password"] = "Password must contain at least 9 characters.";
    } elseif (!preg_match("/[0-9]/", $password)) {
        $errors["password"] = "Password must contain at least one number.";
    } elseif (!preg_match("/[!@#$%^&*(),.:{}|<>]/", $password)) {
        $errors["password"] = "Password must contain at least one special character.";
    }


    // 9. Validate Confirm Password
    $confirmPassword = $_POST["confirmPassword"] ?? "";

    if ($confirmPassword == "") {
        $errors["confirmPassword"] = "Please confirm your password.";
    } elseif ($password !== $confirmPassword) {
        $errors["confirmPassword"] = "Passwords do not match.";
    }


    // 10. Validate Gender
    $gender = $_POST["gender"] ?? "";

    $allowedGenders = ["male", "female", "other"];

    if ($gender == "") {
        $errors["gender"] = "Please select your gender.";
    } elseif (!in_array($gender, $allowedGenders, true)) {
        $errors["gender"] = "Invalid gender selection.";
    }


    // 11. Validate Service Category
    $service = $_POST["service"] ?? "";

    $allowedServices = [
        "plumbing",
        "electricalServices",
        "ac",
        "cleaning",
        "painting",
        "carpentary",
        "repair",
        "other"
    ];

    if ($service == "") {
        $errors["service"] = "Please select a service category.";
    } elseif (!in_array($service, $allowedServices, true)) {
        $errors["service"] = "Invalid service category.";
    }


    // 12. Validate Description
    $description = trim($_POST["description"] ?? "");

    if ($description == "") {
        $errors["description"] = "Professional description is required.";
    }


    // 13. Validate Present Address
    $presentAddress = trim($_POST["presentAddress"] ?? "");

    if ($presentAddress == "") {
        $errors["presentAddress"] = "Present address is required.";
    }


    // 14. Validate Permanent Address
    $permanentAddress = trim($_POST["permanentAddress"] ?? "");

    if ($permanentAddress == "") {
        $errors["permanentAddress"] = "Permanent address is required.";
    }


    // 15. Validate Terms
    if (!isset($_POST["terms"]) || $_POST["terms"] != "accepted") {
        $errors["terms"] = "You must agree to the Terms and Conditions.";
    }


    // 16. Database Connection and Duplicate Checking
    if (empty($errors)) {

        $connobj = $mydb->openConn();

        if (!$connobj) {

            $errors["database"] = "Database connection failed.";

        } else {

            // Check duplicate email
            $existingEmail = $mydb->getProviderByEmail($connobj, $email);

            if ($existingEmail) {
                $errors["email"] = "This email is already registered.";
            }

            // Check duplicate NID
            $existingNID = $mydb->getProviderByNID($connobj, $nid);

            if ($existingNID) {
                $errors["nid"] = "This NID is already registered.";
            }


            // 17. Insert Provider if no errors
            if (empty($errors)) {

                $uploadFolder = __DIR__ . "/../uploads/";

                if (!is_dir($uploadFolder)) {
                    mkdir($uploadFolder, 0755, true);
                }

                $newFileName = uniqid("provider_", true) . "." . $extension;

                $destination = $uploadFolder . $newFileName;

                if (move_uploaded_file($temporaryFile, $destination)) {

                    $profilePicture = "uploads/" . $newFileName;

                    // Hash password
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                    $providerData = [
                        "name" => $name,
                        "profile_picture" => $profilePicture,
                        "email" => $email,
                        "mobile" => $mobile,
                        "dob" => $dob,
                        "nid" => $nid,
                        "gender" => $gender,
                        "password" => $hashedPassword,
                        "service" => $service,
                        "experience" => (int)$experience,
                        "description" => $description,
                        "present_address" => $presentAddress,
                        "permanent_address" => $permanentAddress
                    ];

                    $result = $mydb->insertServiceProvider($connobj, $providerData);

                    if ($result) {

                        $success = "Registration Successful!";

                        // Clear submitted values after successful registration
                        $_POST = [];

                    } else {

                        // Remove uploaded image if database insertion fails
                        if (file_exists($destination)) {
                            unlink($destination);
                        }

                        $errors["database"] = "Registration failed. Please try again.";
                    }

                } else {

                    $errors["picture"] = "Failed to save the profile picture.";
                }
            }

            $mydb->closeConn($connobj);
        }
    }
}

?>