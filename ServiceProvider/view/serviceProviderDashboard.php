<?php
include "../control/dashboard_control.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Service Provider Dashboard</title>

    <link rel="stylesheet" href="../CSS_Service_PHP/serviceProviderDashboardd.css">
</head>

<body>

<div class="dashboard-container">

    <!-- SIDEBAR -->
    <div class="sidebar">

        <div class="logo">
            <h2>SHMS</h2>
            <p>Smart Home Maintenance System</p>
        </div>

        <div class="menu">

            <a href="serviceProviderDashboard.php" class="active">
                <span>⌂</span> Dashboard
            </a>

            <a href="assignedJobs.php">
                <span>▣</span> Assigned Jobs
            </a>

            <a href="activeJobs.php">
                <span>▶</span> Active Jobs
            </a>

            <a href="assignedJobs.php">
                <span>▤</span> Job Details
            </a>

            <a href="updateJobStatus.php">
                <span>✎</span> Update Job Status
            </a>

            <a href="completedJobs.php">
                <span>✓</span> Completed Jobs
            </a>

            <a href="serviceProviderProfile.php">
                <span>♟</span> Profile
            </a>

        </div>

        <a href="../control/logout_control.php" class="logout">
            Logout
        </a>

    </div>


    <!-- MAIN CONTENT -->
    <div class="main-content">

        <!-- TOPBAR -->
        <div class="topbar">

            <div>
                <h2>Provider Dashboard</h2>
                <p>Smart Home Maintenance System</p>
            </div>

            <div class="provider-info">

                <div class="profile-icon">
                    SP
                </div>

                <span>
                    <?php echo htmlspecialchars($providerName); ?>
                </span>

            </div>

        </div>


        <!-- WELCOME SECTION -->
        <div class="welcome-section">

            <h1>
                Welcome Back,
                <?php echo htmlspecialchars($providerName); ?>!
            </h1>

            <p>
                Here is an overview of your service activities.
            </p>

        </div>


        <!-- SUMMARY CARDS -->
        <div class="summary-cards">

            <div class="card assigned">

                <div class="card-icon">▣</div>

                <div>
                    <p>Assigned Jobs</p>
                    <h2><?php echo $assignedJobs; ?></h2>
                </div>

            </div>


            <div class="card progress">

                <div class="card-icon">▶</div>

                <div>
                    <p>In Progress</p>
                    <h2><?php echo $activeJobs; ?></h2>
                </div>

            </div>


            <div class="card completed">

                <div class="card-icon">✓</div>

                <div>
                    <p>Completed Jobs</p>
                    <h2><?php echo $completedJobs; ?></h2>
                </div>

            </div>

        </div>


        <!-- JOB OVERVIEW -->
        <div class="overview-card">

            <h3>Job Overview</h3>

            <p class="description">
                Your job activity summary
            </p>


            <div class="overview-content">

                <!-- BAR CHART -->
                <div class="bar-chart">

                    <!-- Assigned Jobs -->
                    <div class="bar-item">

                        <div
                            class="bar assigned-bar"
                            style="height: <?php echo $assignedBarHeight; ?>px;"
                            title="Assigned Jobs: <?php echo $assignedJobs; ?>"
                        ></div>

                        <p>Assigned</p>

                    </div>


                    <!-- Active Jobs -->
                    <div class="bar-item">

                        <div
                            class="bar progress-bar"
                            style="height: <?php echo $activeBarHeight; ?>px;"
                            title="Active Jobs: <?php echo $activeJobs; ?>"
                        ></div>

                        <p>In Progress</p>

                    </div>


                    <!-- Completed Jobs -->
                    <div class="bar-item">

                        <div
                            class="bar completed-bar"
                            style="height: <?php echo $completedBarHeight; ?>px;"
                            title="Completed Jobs: <?php echo $completedJobs; ?>"
                        ></div>

                        <p>Completed</p>

                    </div>

                </div>


                <!-- TOTAL JOBS -->
                <div class="total-jobs">

                    <div class="circle">

                        <h2><?php echo $totalJobs; ?></h2>

                        <p>Total Jobs</p>

                    </div>

                </div>

            </div>

        </div>


        <!-- RECENT ASSIGNED JOBS -->
        <div class="recent-jobs">

            <div class="section-heading">

                <h3>Recent Assigned Jobs</h3>

                <a href="assignedJobs.php">View All</a>

            </div>


            <div class="table-container">

                <table>

                    <thead>

                        <tr>
                            <th>Job ID</th>
                            <th>Service Name</th>
                            <th>Customer ID</th>
                            <th>Status</th>
                        </tr>

                    </thead>


                    <tbody>

                        <?php if ($recentJobs && $recentJobs->num_rows > 0): ?>

                            <?php while ($job = $recentJobs->fetch_assoc()): ?>

                                <?php

                                if ($job["status"] == "Pending") {

                                    $statusClass = "assigned-status";
                                    $statusText = "Assigned";

                                } elseif ($job["status"] == "Completed") {

                                    $statusClass = "completed-status";
                                    $statusText = "Completed";

                                } elseif ($job["status"] == "Cancelled") {

                                    $statusClass = "cancelled-status";
                                    $statusText = "Cancelled";

                                } else {

                                    $statusClass = "progress-status";
                                    $statusText = $job["status"];

                                }

                                ?>

                                <tr>

                                    <td>
                                        #<?php echo (int)$job["job_id"]; ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($job["service_name"]); ?>
                                    </td>

                                    <td>
                                        #<?php echo (int)$job["customer_id"]; ?>
                                    </td>

                                    <td>

                                        <span class="status <?php echo $statusClass; ?>">
                                            <?php echo htmlspecialchars($statusText); ?>
                                        </span>

                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="4" style="text-align:center;">
                                    No assigned jobs found.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


<script src="../JS_Service_PHP/serviceProviderDashboard.js"></script>

</body>
</html>