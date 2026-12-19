<?php
include "../control/assigned_jobs_control.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Assigned Jobs</title>

    <link rel="stylesheet" href="../CSS_Service_PHP/assignedJobs.css">

</head>

<body>

<div class="dashboard-container">

    <!-- SIDEBAR -->

    <div class="sidebar">

        <div class="logo">
            <h2>SHMS</h2>
            <p>Smart Home Maintenance</p>
        </div>

        <div class="menu">

            <a href="serviceProviderDashboard.php">
                <span>⌂</span> Dashboard
            </a>

            <a href="assignedJobs.php" class="active">
                <span>▣</span> Assigned Jobs
            </a>

            <a href="activeJobs.php">
                <span>▶</span> Active Jobs
            </a>

            <a href="jobDetails.php">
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

        <div id="logoutMessage"></div>

        <a href="../control/logout_control.php"
           class="logout"
           id="logoutLink">
            Logout
        </a>

    </div>

    <div class="main-content">

        <div class="topbar">

            <div>
                <h2>Assigned Jobs</h2>
                <p>Smart Home Maintenance System</p>
            </div>

            <div class="provider-info">

                <div class="profile-icon">SP</div>

                <span>
                    <?php echo htmlspecialchars($providerName); ?>
                </span>

            </div>

        </div>

        <div class="page-heading">

            <h1>Assigned Jobs</h1>

            <p>
                View and manage the service jobs assigned to you.
            </p>

        </div>
        <div class="job-summary">

            <div class="summary-card">

                <div class="summary-icon">▣</div>

                <div>
                    <p>Total Assigned Jobs</p>

                    <h2>
                        <?php echo (int)$totalJobs; ?>
                    </h2>
                </div>

            </div>


            <div class="summary-card">

                <div class="summary-icon pending-icon">◷</div>

                <div>
                    <p>Pending Jobs</p>

                    <h2>
                        <?php echo (int)$pendingJobs; ?>
                    </h2>
                </div>

            </div>

        </div>

        <div class="jobs-container">

            <div class="section-heading">

                <h3>Assigned Job List</h3>

                <p>
                    View the details of your assigned service requests.
                </p>

            </div>

            <div class="search-section">

                <input
                    type="text"
                    id="searchJob"
                    placeholder="Search by Job ID, service or customer..."
                >

                <select id="statusFilter">

                    <option value="all">All Status</option>
                    <option value="Pending">Pending</option>

                </select>

                <button type="button" id="searchButton">
                    Search
                </button>

            </div>


            <!-- SEARCH MESSAGE -->

            <div id="searchMessage"></div>


            <!-- ASSIGNED JOBS TABLE -->

            <div class="table-container">

                <table>

                    <thead>

                        <tr>
                            <th>Job ID</th>
                            <th>Service Name</th>
                            <th>Customer</th>
                            <th>Location</th>
                            <th>Request Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>

                    </thead>


                    <tbody id="jobTable">

                        <?php if (!empty($assignedJobs)): ?>

                            <?php foreach ($assignedJobs as $job): ?>

                                <?php

                                // Determine job status class

                                if ($job["status"] == "Pending") {

                                    $statusClass = "pending";

                                } elseif ($job["status"] == "Completed") {

                                    $statusClass = "completed";

                                } elseif ($job["status"] == "Cancelled") {

                                    $statusClass = "cancelled";

                                } else {

                                    $statusClass = "active";

                                }

                                ?>

                                <tr>

                                    <!-- Job ID -->

                                    <td>
                                        #<?php echo (int)$job["job_id"]; ?>
                                    </td>


                                    <!-- Service Name -->

                                    <td>
                                        <?php
                                        echo htmlspecialchars($job["service_name"]);
                                        ?>
                                    </td>


                                    <!-- Customer ID -->

                                    <td>
                                        Customer #<?php
                                        echo htmlspecialchars(
                                            $job["customer_id"] ?? "N/A"
                                        );
                                        ?>
                                    </td>


                                    <!-- Location -->

                                    <td>
                                        <?php
                                        echo htmlspecialchars($job["service_address"]);
                                        ?>
                                    </td>


                                    <!-- Request Date -->

                                    <td>

                                        <?php

                                        echo !empty($job["assigned_date"])
                                            ? htmlspecialchars($job["assigned_date"])
                                            : "Not specified";

                                        ?>

                                    </td>


                                    <!-- Status -->

                                    <td>

                                        <span class="status <?php echo $statusClass; ?>">

                                            <?php
                                            echo htmlspecialchars($job["status"]);
                                            ?>

                                        </span>

                                    </td>


                                    <!-- Action -->

                                    <td>

                                        <a
                                            class="view-button"
                                            href="jobDetails.php?job_id=<?php echo (int)$job["job_id"]; ?>"
                                        >
                                            View
                                        </a>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>

                </table>


                <p
                    id="noJobs"
                    class="no-jobs"
                    style="<?php echo !empty($assignedJobs) ? 'display:none;' : 'display:block;'; ?>"
                >
                    No assigned jobs available.
                </p>

            </div>

        </div>


        <div id="viewMessage"></div>

    </div>

</div>


<script src="../JS_Service_PHP/assignedJobs.js"></script>

</body>

</html>