<?php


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



if (
    !isset($_SESSION["provider_id"]) ||
    !isset($_SESSION["name"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "service_provider"
) {
    header("Location: ../view/Login.php");
    exit();
}


include_once __DIR__ . "/../model/db.php";

$mydb = new mydb();

$connobj = $mydb->openConn();



$providerID = (int) $_SESSION["provider_id"];

$providerName = $_SESSION["name"];

$successMessage = "";
$errorMessage = "";

$isEditing = false;


if (empty($_SESSION["csrf_token"])) {

    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

}

$csrfToken = $_SESSION["csrf_token"];

$provider = $mydb->getProviderByID(
    $connobj,
    $providerID
);

if (!$provider) {

    $mydb->closeConn($connobj);

    die("Service provider information not found.");

}



$formValues = [
    "name" => $provider["name"],
    "mobile" => $provider["mobile"],
    "service" => $provider["service"],
    "experience" => $provider["experience"],
    "description" => $provider["description"],
    "present_address" => $provider["present_address"],
    "permanent_address" => $provider["permanent_address"]
];

if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["save"])
) {

    $isEditing = true;

    $submittedToken = $_POST["csrf_token"] ?? "";

    if (
        empty($submittedToken) ||
        !hash_equals($_SESSION["csrf_token"], $submittedToken)
    ) {

        $errorMessage = "Invalid request. Please refresh the page and try again.";

    }

    else {

        // Collect form information
        $name = trim($_POST["fullName"] ?? "");
        $mobile = trim($_POST["mobile"] ?? "");
        $service = trim($_POST["service"] ?? "");
        $experience = trim($_POST["experience"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $presentAddress = trim($_POST["presentAddress"] ?? "");
        $permanentAddress = trim($_POST["permanentAddress"] ?? "");



        $formValues = [
            "name" => $name,
            "mobile" => $mobile,
            "service" => $service,
            "experience" => $experience,
            "description" => $description,
            "present_address" => $presentAddress,
            "permanent_address" => $permanentAddress
        ];

        $profilePicture = $provider["profile_picture"];

        $newUploadedFile = "";

        $oldProfilePicture = $provider["profile_picture"];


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

        if (
            $name === "" ||
            strlen($name) < 2 ||
            strlen($name) > 100 ||
            !preg_match("/^[a-zA-Z ]+$/", $name)
        ) {

            $errorMessage = "Please enter a valid name.";

        } elseif (!preg_match("/^01[3-9][0-9]{8}$/", $mobile)) {

            $errorMessage = "Please enter a valid Bangladesh mobile number.";


        } elseif (!in_array($service, $allowedServices, true)) {

            $errorMessage = "Please select a valid service category.";


        } elseif (
            $experience === "" ||
            !ctype_digit((string) $experience) ||
            (int) $experience < 0 ||
            (int) $experience > 50
        ) {

            $errorMessage = "Experience must be between 0 and 50 years.";

        } elseif (
            $description === "" ||
            strlen($description) > 2000
        ) {

            $errorMessage = "Please enter a valid skills description. Maximum 2000 characters.";


        } elseif (
            $presentAddress === "" ||
            strlen($presentAddress) > 1000 ||
            $permanentAddress === "" ||
            strlen($permanentAddress) > 1000
        ) {

            $errorMessage = "Please enter both addresses. Maximum 1000 characters each.";

        }

        if (
            $errorMessage === "" &&
            isset($_FILES["profileUpload"]) &&
            $_FILES["profileUpload"]["error"] !== UPLOAD_ERR_NO_FILE
        ) {

            if ($_FILES["profileUpload"]["error"] !== UPLOAD_ERR_OK) {

                $errorMessage = "Error uploading profile picture.";

            }

            elseif ($_FILES["profileUpload"]["size"] > 2 * 1024 * 1024) {

                $errorMessage = "Profile picture must not exceed 2 MB.";

            }

            elseif (!is_uploaded_file($_FILES["profileUpload"]["tmp_name"])) {

                $errorMessage = "Invalid image upload.";

            }

            else {
                $imageInfo = getimagesize(
                    $_FILES["profileUpload"]["tmp_name"]
                );

                if ($imageInfo === false) {

                    $errorMessage = "Please upload a valid image.";

                }

                else {

            
                    $allowedTypes = [
                        "image/jpeg" => "jpg",
                        "image/png" => "png"
                    ];

                    $imageType = $imageInfo["mime"];

                    if (!isset($allowedTypes[$imageType])) {

                        $errorMessage = "Only JPG and PNG images are allowed.";

                    }

                    else {

                        $extension = $allowedTypes[$imageType];

                        $uploadDirectory = __DIR__ . "/../uploads/";


                        if (!is_dir($uploadDirectory)) {

                            $errorMessage = "Upload directory does not exist.";

                        }

                        else {

                            // Generate unique filename
                            $newFileName = uniqid("provider_", true) . "." . $extension;

                            $uploadPath = $uploadDirectory . $newFileName;


                            // Move uploaded image
                            if (
                                move_uploaded_file(
                                    $_FILES["profileUpload"]["tmp_name"],
                                    $uploadPath
                                )
                            ) {

                                $profilePicture = "uploads/" . $newFileName;

                                $newUploadedFile = $uploadPath;

                            }

                            else {

                                $errorMessage = "Unable to upload profile picture.";

                            }
                        }
                    }
                }
            }
        }


        if ($errorMessage === "") {

            $data = [

                "name" => $name,

                "mobile" => $mobile,

                "service" => $service,

                "experience" => (int) $experience,

                "description" => $description,

                "present_address" => $presentAddress,

                "permanent_address" => $permanentAddress,

                "profile_picture" => $profilePicture

            ];


            $result = $mydb->updateProvider(
                $connobj,
                $data,
                $providerID
            );


            if ($result) {

                $successMessage = "Profile updated successfully.";

                $_SESSION["name"] = $name;

                $providerName = $name;


                // Refresh provider information
                $provider = $mydb->getProviderByID(
                    $connobj,
                    $providerID
                );

                if ($provider) {

                    $formValues = [
                        "name" => $provider["name"],
                        "mobile" => $provider["mobile"],
                        "service" => $provider["service"],
                        "experience" => $provider["experience"],
                        "description" => $provider["description"],
                        "present_address" => $provider["present_address"],
                        "permanent_address" => $provider["permanent_address"]
                    ];

                }
                if (
                    $newUploadedFile !== "" &&
                    !empty($oldProfilePicture) &&
                    strpos($oldProfilePicture, "uploads/") === 0
                ) {

                    $oldFileName = basename($oldProfilePicture);

                    $oldFilePath = __DIR__ . "/../uploads/" . $oldFileName;

                    if (
                        file_exists($oldFilePath) &&
                        is_file($oldFilePath)
                    ) {

                        unlink($oldFilePath);

                    }
                }


                
                $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

                $csrfToken = $_SESSION["csrf_token"];

                $isEditing = false;

            }

            else {

                
                if (
                    $newUploadedFile !== "" &&
                    file_exists($newUploadedFile)
                ) {

                    unlink($newUploadedFile);

                }

                $errorMessage = "Unable to update profile. Please try again.";

            }
        }
    }
}



$mydb->closeConn($connobj);

?>