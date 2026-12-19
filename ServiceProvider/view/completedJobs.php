<?php
include "../control/completed_jobs_control.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Completed Jobs</title>

    <link rel="stylesheet" href="../CSS_Service_PHP/completedJobs.css">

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

            <a href="jobDetails.php">
                <span>▤</span> Job Details
            </a>

            <a href="completedJobs.php" class="active">
                <span>✓</span> Completed Jobs
            </a>

            <a href="serviceProviderProfile.php">
                <span>♟</span> Profile
            </a>

        </div>


        <!-- Logout -->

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

                <h2>Completed Jobs</h2>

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

            <h1>Completed Jobs</h1>

            <p>View your successfully completed jobs.</p>

        </div>


        <!-- Summary Cards -->

        <div class="cards">


            <!-- Total Completed Jobs -->

            <div class="card">

                <h3>Total Completed Jobs</h3>

                <h1 id="totalJobs">
                    <?php echo (int)$totalCompletedJobs; ?>
                </h1>

                <p>All completed jobs</p>

            </div>


            <!-- Monthly Completed Jobs -->

            <div class="card">

                <h3>This Month</h3>

                <h1 id="monthlyJobs">
                    <?php echo (int)$monthlyCompletedJobs; ?>
                </h1>

                <p>Jobs completed this month</p>

            </div>


            <!-- Customer Satisfaction -->

            <div class="card">

                <h3>Customer Satisfaction</h3>

                <h1 id="satisfaction">N/A</h1>

                <p>Average customer satisfaction</p>

            </div>

        </div>


        <!-- Completed Job Section -->

        <div class="job-section">


            <div class="section-heading">

                <h3>Completed Job List</h3>

            </div>


            <!-- Search -->

            <div class="search-area">

                <input
                    type="text"
                    id="searchInput"
                    placeholder="Search by Job ID, Service or Customer"
                >

                <button type="button" id="searchButton">

                    Search

                </button>

            </div>


            <!-- Database Error -->

            <?php if (!empty($databaseError)): ?>

                <p class="error-message">

                    <?php echo htmlspecialchars($databaseError); ?>

                </p>

            <?php endif; ?>


            <!-- Job Table -->

            <div class="table-container">

                <table>

                    <thead>

                        <tr>

                            <th>Job ID</th>

                            <th>Service Name</th>

                            <th>Customer Name</th>

                            <th>Location</th>

                            <th>Completed Date</th>

                            <th>Status</th>

                            <th>Action</th>

                        </tr>

                    </thead>


                    <tbody id="jobTable">

                        <?php if (!empty($completedJobs)): ?>

                            <?php foreach ($completedJobs as $job): ?>

                                <?php

                                $jobID = (int)$job["job_id"];

                                // Current model uses updated_at.
                                // This is not guaranteed to be the actual completion date.
                                $completedDate = "Not specified";

                                if (!empty($job["updated_at"])) {

                                    $timestamp = strtotime($job["updated_at"]);

                                    if ($timestamp !== false) {

                                        $completedDate = date("d M Y", $timestamp);

                                    }

                                }

                                ?>

                                <tr>


                                    <!-- Job ID -->

                                    <td>
                                        <?php echo $jobID; ?>
                                    </td>


                                    <!-- Service Name -->

                                    <td>
                                        <?php echo htmlspecialchars($job["service_name"]); ?>
                                    </td>


                                    <!-- Customer Name -->

                                    <td>
                                        <?php
                                        echo htmlspecialchars(
                                            $job["customer_name"] ?? "N/A"
                                        );
                                        ?>
                                    </td>


                                    <!-- Location -->

                                    <td>
                                        <?php echo htmlspecialchars($job["service_address"]); ?>
                                    </td>


                                    <!-- Completed Date -->

                                    <td>
                                        <?php echo htmlspecialchars($completedDate); ?>
                                    </td>


                                    <!-- Status -->

                                    <td>

                                        <span class="status completed">

                                            Completed

                                        </span>

                                    </td>


                                    <!-- Action -->

                                    <td>

                                        <a
                                            href="jobDetails.php?job_id=<?php echo $jobID; ?>"
                                            class="view-btn"
                                        >

                                            View

                                        </a>

                                    </td>


                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>


            <!-- No Jobs Message -->

            <p
                id="noJobs"
                class="no-jobs"
                style="<?php echo empty($completedJobs) ? 'display:block;' : 'display:none;'; ?>"
            >

                No completed jobs available.

            </p>


            <!-- Search Message -->

            <p id="message"></p>


        </div>

    </div>

</div>


<script src="../JS_Service_PHP/completedJobs.js"></script>

</body>
</html>