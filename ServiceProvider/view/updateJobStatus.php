<?php
include "../control/update_job_status_control.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Update Job Status</title>

    <link rel="stylesheet" href="../CSS_Service_PHP/updateJobStatus.css">
</head>

<body>

<div class="dashboard-container">
    <div class="sidebar">

        <div class="logo">
            <h2>SmartHome</h2>
            <p>Service Provider</p>
        </div>

        <div class="menu">

            <a href="serviceProviderDashboard.php">Dashboard</a>

            <a href="assignedJobs.php">Assigned Jobs</a>

            <a href="activeJobs.php">Active Jobs</a>

            <a href="jobDetails.php">Job Details</a>

            <a href="updateJobStatus.php" class="active">
                Update Job Status
            </a>

            <a href="completedJobs.php">Completed Jobs</a>

            <a href="serviceProviderProfile.php">Profile</a>

        </div>

        <!-- Logout Confirmation -->
        <div id="logoutMessage"></div>

        <a href="../control/logout_control.php"
           class="logout"
           id="logoutLink">
            Logout
        </a>

    </div>

    <div class="main-content">

        <!-- Topbar -->
        <div class="topbar">

            <h3>Update Job Status</h3>

            <span>
                <?php echo htmlspecialchars($providerName, ENT_QUOTES, 'UTF-8'); ?>
            </span>

        </div>
        <div class="content">

            <div class="page-heading">

                <h1>Update Job Status</h1>

                <p>
                    Update the progress and current status of your assigned jobs.
                </p>

            </div>


            <!-- Update -->
            <div class="form-container">

                <h2>Job Information</h2>

                <form id="updateForm" method="POST" action="">

                    <?php if (!empty($csrfToken)) { ?>

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">

                    <?php } ?>
                    <div class="form-group">

                        <label for="jobID">Job ID</label>

                        <select id="jobID" name="jobID" required>

                            <option value="">-- Select Job ID --</option>

                            <?php foreach ($jobs as $job) { ?>

                                <option
                                    value="<?php echo (int)$job['job_id']; ?>"

                                    data-service="<?php echo htmlspecialchars($job['service_name'], ENT_QUOTES, 'UTF-8'); ?>"

                                    data-customer="<?php echo htmlspecialchars($job['customer_name'] ?? 'N/A', ENT_QUOTES, 'UTF-8'); ?>"

                                    data-progress="<?php echo (int)$job['progress']; ?>"

                                    data-status="<?php echo htmlspecialchars($job['status'], ENT_QUOTES, 'UTF-8'); ?>"

                                    <?php
                                    if (
                                        isset($_POST["jobID"]) &&
                                        (int)$_POST["jobID"] === (int)$job["job_id"]
                                    ) {
                                        echo "selected";
                                    }
                                    ?>
                                >

                                    <?php echo "Job #" . (int)$job["job_id"]; ?>

                                </option>

                            <?php } ?>

                        </select>

                    </div>

                    <div class="form-group">

                        <label for="serviceName">Service Name</label>

                        <input
                            type="text"
                            id="serviceName"
                            placeholder="Service name"
                            readonly>

                    </div>
                    <div class="form-group">

                        <label for="customerName">Customer Name</label>

                        <input
                            type="text"
                            id="customerName"
                            placeholder="Customer name"
                            readonly>

                    </div>

                    <div class="form-group">

                        <label for="jobStatus">Job Status</label>

                        <select id="jobStatus" name="jobStatus" required>

                            <option value="">-- Select Status --</option>

                            <option
                                value="In Progress"
                                <?php
                                if (
                                    isset($_POST["jobStatus"]) &&
                                    $_POST["jobStatus"] === "In Progress"
                                ) {
                                    echo "selected";
                                }
                                ?>
                            >
                                In Progress
                            </option>

                            <option
                                value="Completed"
                                <?php
                                if (
                                    isset($_POST["jobStatus"]) &&
                                    $_POST["jobStatus"] === "Completed"
                                ) {
                                    echo "selected";
                                }
                                ?>
                            >
                                Completed
                            </option>

                        </select>

                    </div>


                    <!-- Progress -->
                    <div class="form-group">

                        <label for="progress">Progress (%)</label>

                        <input
                            type="number"
                            id="progress"
                            name="progress"
                            min="0"
                            max="100"
                            placeholder="Enter progress percentage"
                            value="<?php
                                echo htmlspecialchars(
                                    $_POST["progress"] ?? "",
                                    ENT_QUOTES,
                                    'UTF-8'
                                );
                            ?>"
                            required>

                    </div>


                    
                    <div class="form-group">

                        <label for="description">Work Description</label>

                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            placeholder="Describe the current work progress..."
                            required><?php
                                echo htmlspecialchars(
                                    $_POST["description"] ?? "",
                                    ENT_QUOTES,
                                    'UTF-8'
                                );
                            ?></textarea>

                    </div>


                    <!-- Success -->
                    <?php if (!empty($successMessage)) { ?>

                        <div class="success-message">
                            <?php
                            echo htmlspecialchars(
                                $successMessage,
                                ENT_QUOTES,
                                'UTF-8'
                            );
                            ?>
                        </div>

                    <?php } ?>


                    <!-- Error-->
                    <?php if (!empty($errorMessage)) { ?>

                        <div class="error-message">
                            <?php
                            echo htmlspecialchars(
                                $errorMessage,
                                ENT_QUOTES,
                                'UTF-8'
                            );
                            ?>
                        </div>

                    <?php } ?>


                    <!-- Buttons -->
                    <div class="button-group">

                        <button
                            type="submit"
                            name="update"
                            class="update-btn"
                            <?php echo empty($jobs) ? "disabled" : ""; ?>
                        >
                            Update Status
                        </button>

                        <button
                            type="reset"
                            class="reset-btn"
                            <?php echo empty($jobs) ? "disabled" : ""; ?>
                        >
                            Reset
                        </button>

                    </div>

                </form>


               
                <?php if (empty($jobs)) { ?>

                    <p class="no-jobs">
                        No jobs available for status updates.
                    </p>

                <?php } ?>

            </div>

        </div>

    </div>

</div>


<script src="../JS_Service_PHP/updateJobStatus.js"></script>

</body>
</html>