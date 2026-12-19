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


// Check Login

if (!isset($_SESSION["provider_id"])) {

    header("Location: ../view/Login.php");
    exit();

}



if (
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "service_provider"
) {

    header("Location: ../view/Login.php");
    exit();

}


// Provider Information

$providerID = (int)$_SESSION["provider_id"];

$providerName = $_SESSION["name"] ?? "Service Provider";




$jobs = [];

$successMessage = "";
$errorMessage = "";


// Generate CSRF Token

if (empty($_SESSION["csrf_token"])) {

    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

}

$csrfToken = $_SESSION["csrf_token"];


include_once __DIR__ . "/../model/db.php";

$mydb = new mydb();

$connobj = $mydb->openConn();


if ($connobj) {


    
    $jobs = $mydb->getJobsForStatusUpdate(
        $connobj,
        $providerID
    );


    

    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update"])) {


        

        $submittedToken = $_POST["csrf_token"] ?? "";

        if (
            !is_string($submittedToken) ||
            !hash_equals($csrfToken, $submittedToken)
        ) {

            $errorMessage = "Invalid form request. Please refresh the page and try again.";

        }


       

        else {

            $jobID = $_POST["jobID"] ?? "";

            $status = $_POST["jobStatus"] ?? "";

            $progress = $_POST["progress"] ?? "";

            $description = trim($_POST["description"] ?? "");


            if (
                $jobID === "" ||
                !ctype_digit((string)$jobID) ||
                (int)$jobID <= 0
            ) {

                $errorMessage = "Please select a valid Job ID.";

            }



            elseif (
                !in_array(
                    $status,
                    ["In Progress", "Completed"],
                    true
                )
            ) {

                $errorMessage = "Please select a valid job status.";

            }


            // Progress Validation

            elseif (
                $progress === "" ||
                !ctype_digit((string)$progress) ||
                (int)$progress < 0 ||
                (int)$progress > 100
            ) {

                $errorMessage = "Progress must be between 0 and 100.";

            }


        

            elseif ($description === "") {

                $errorMessage = "Please enter the work description.";

            }

            elseif (strlen($description) > 2000) {

                $errorMessage = "Work description cannot exceed 2000 characters.";

            }


            else {


               
                $job = $mydb->getJobDetails(
                    $connobj,
                    (int)$jobID,
                    $providerID
                );


                if (!$job) {

                    $errorMessage = "Job not found or you are not authorized to update it.";

                }



                elseif (
                    !in_array(
                        $job["status"],
                        ["Pending", "Accepted", "In Progress"],
                        true
                    )
                ) {

                    $errorMessage = "This job cannot be updated.";

                }


                else {


                    if ($status === "Completed") {

                        $progress = 100;

                    }


                    $result = $mydb->updateJobStatus(
                        $connobj,
                        (int)$jobID,
                        $providerID,
                        $status,
                        (int)$progress,
                        $description
                    );


                    if ($result) {

                        $successMessage = "Job status updated successfully.";



                        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

                        $csrfToken = $_SESSION["csrf_token"];


                        s

                        $jobs = $mydb->getJobsForStatusUpdate(
                            $connobj,
                            $providerID
                        );

                    }

                    else {

                        $errorMessage = "Unable to update job status. Please try again.";

                    }

                }

            }

        }

    }


    // Close Database Connection

    $mydb->closeConn($connobj);

}

?>