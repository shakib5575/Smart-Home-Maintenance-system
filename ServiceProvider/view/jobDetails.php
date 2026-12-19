<?php
include "../control/job_details_control.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Job Details</title>

    <link rel="stylesheet" href="../CSS_Service_PHP/jobDetails.css">

</head>

<body>

<div class="dashboard-container">

    <!-- Sidebar -->

    <div class="sidebar">

        <div class="logo">

            <h2>SHMS</h2>

            <p>Smart Home Maintenance</p>

        </div>


        <div class="menu">

            <a href="serviceProviderDashboard.php">
                <span>⌂</span> Dashboard
            </a>

            <a href="assignedJobs.php">
                <span>▣</span> Assigned Jobs
            </a>

            <a href="activeJobs.php">
                <span>▶</span> Active Jobs
            </a>

            <a href="updateJobStatus.php">
                <span>✎</span> Update Job Status
            </a>

            <a href="jobDetails.php" class="active">
                <span>▤</span> Job Details
            </a>

            <a href="completedJobs.php">
                <span>✓</span> Completed Jobs
            </a>

            <a href="serviceProviderProfile.php">
                <span>♟</span> Profile
            </a>

        </div>


        <div id="logoutMessage"></div>

        <a href="../control/logout_control.php"
           class="logout"
           id="logoutLink">

            Logout

        </a>

    </div>


    <!-- Main Content -->

    <div class="main-content">


        <!-- Topbar -->

        <div class="topbar">

            <div>

                <h2>Job Details</h2>

                <p>Smart Home Maintenance System</p>

            </div>


            <div class="provider-info">

                <div class="profile-icon">SP</div>

                <span>
                    <?php echo htmlspecialchars($providerName); ?>
                </span>

            </div>

        </div>


        <!-- Page Heading -->

        <div class="page-heading">

            <h1>Job Details</h1>

            <p>
                View complete information about your assigned service request.
            </p>

        </div>


        <?php if ($job): ?>


            <!-- Job Information -->

            <div class="details-container">


                <!-- Details Header -->

                <div class="details-header">

                    <div>

                        <h3>Job Information</h3>

                        <p>Complete service request information</p>

                    </div>


                    <?php

                    $statusClass = "active";

                    if ($job["status"] === "Pending") {

                        $statusClass = "pending";

                    } elseif ($job["status"] === "Completed") {

                        $statusClass = "completed";

                    } elseif ($job["status"] === "Cancelled") {

                        $statusClass = "cancelled";

                    }

                    ?>


                    <span class="status <?php echo $statusClass; ?>">

                        <?php echo htmlspecialchars($job["status"]); ?>

                    </span>

                </div>


                <!-- Service Information -->

                <div class="details-section">

                    <h4>Service Information</h4>


                    <div class="details-grid">


                        <div class="detail-item">

                            <label>Job ID</label>

                            <p>
                                <?php echo (int)$job["job_id"]; ?>
                            </p>

                        </div>


                        <div class="detail-item">

                            <label>Service Name</label>

                            <p>
                                <?php echo htmlspecialchars($job["service_name"]); ?>
                            </p>

                        </div>


                        <div class="detail-item">

                            <label>Service Category</label>

                            <p>
                                <?php echo htmlspecialchars($job["service_category"]); ?>
                            </p>

                        </div>


                        <div class="detail-item">

                            <label>Assigned Date</label>

                            <p>

                                <?php

                                echo !empty($job["assigned_date"])
                                    ? htmlspecialchars($job["assigned_date"])
                                    : "Not available";

                                ?>

                            </p>

                        </div>


                        <div class="detail-item">

                            <label>Appointment Date</label>

                            <p>

                                <?php

                                echo !empty($job["appointment_date"])
                                    ? htmlspecialchars($job["appointment_date"])
                                    : "Not available";

                                ?>

                            </p>

                        </div>


                        <div class="detail-item">

                            <label>Appointment Time</label>

                            <p>

                                <?php

                                echo !empty($job["appointment_time"])
                                    ? htmlspecialchars($job["appointment_time"])
                                    : "Not available";

                                ?>

                            </p>

                        </div>


                    </div>

                </div>


                <!-- Customer Information -->

                <div class="details-section">

                    <h4>Customer Information</h4>


                    <div class="details-grid">


                        <div class="detail-item">

                            <label>Customer Name</label>

                            <p>

                                <?php

                                echo htmlspecialchars(
                                    $job["customer_name"] ?? "Not available"
                                );

                                ?>

                            </p>

                        </div>


                        <div class="detail-item">

                            <label>Phone Number</label>

                            <p>

                                <?php

                                echo htmlspecialchars(
                                    $job["customer_mobile"] ?? "Not available"
                                );

                                ?>

                            </p>

                        </div>


                        <div class="detail-item">

                            <label>Email Address</label>

                            <p>

                                <?php

                                echo htmlspecialchars(
                                    $job["customer_email"] ?? "Not available"
                                );

                                ?>

                            </p>

                        </div>


                        <div class="detail-item">

                            <label>Customer ID</label>

                            <p>

                                <?php

                                echo htmlspecialchars(
                                    $job["customer_id"] ?? "Not available"
                                );

                                ?>

                            </p>

                        </div>


                    </div>

                </div>


                <!-- Service Address -->

                <div class="details-section">

                    <h4>Service Address</h4>


                    <div class="address-box">

                        <p>

                            <?php

                            echo htmlspecialchars(
                                $job["service_address"] ?? "Not available"
                            );

                            ?>

                        </p>

                    </div>

                </div>


                <!-- Service Description -->

                <div class="details-section">

                    <h4>Service Description</h4>


                    <div class="description-box">

                        <p>

                            <?php

                            echo htmlspecialchars(
                                $job["service_description"] ?? "Not available"
                            );

                            ?>

                        </p>

                    </div>

                </div>


                <!-- Progress Information -->

                <div class="details-section">

                    <h4>Current Job Progress</h4>


                    <div class="progress-info">

                        <span>Work Progress</span>

                        <strong>
                            <?php echo $progress; ?>%
                        </strong>

                    </div>


                    <div class="progress-bar">

                        <div
                            class="progress-fill"
                            style="width: <?php echo $progress; ?>%;"
                        ></div>

                    </div>

                </div>


                <!-- Buttons -->

                <div class="button-group">


                    <?php if (
                        $job["status"] !== "Completed" &&
                        $job["status"] !== "Cancelled"
                    ): ?>

                        <a
                            href="updateJobStatus.php?job_id=<?php echo (int)$job["job_id"]; ?>"
                            class="update-btn"
                        >

                            Update Job Status

                        </a>

                    <?php endif; ?>


                    <a href="assignedJobs.php" class="back-btn">

                        Back to Assigned Jobs

                    </a>


                </div>


            </div>


        <?php else: ?>


            <!-- Error Message -->

            <div class="error-container">

                <h3>Job Details Unavailable</h3>


                <p>
                    <?php echo htmlspecialchars($detailsMessage); ?>
                </p>


                <a href="assignedJobs.php" class="back-btn">

                    Back to Assigned Jobs

                </a>

            </div>


        <?php endif; ?>


    </div>

</div>


<script src="../JS_Service_PHP/jobDetails.js"></script>

</body>
</html>