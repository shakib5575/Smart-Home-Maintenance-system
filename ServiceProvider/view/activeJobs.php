<?php
include "../control/active_jobs_control.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Active Jobs</title>

    <link rel="stylesheet" href="../CSS_Service_PHP/activeJobs.css">

</head>

<body>

<div class="dashboard-container">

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

            <a href="activeJobs.php" class="active">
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
                <h2>Active Jobs</h2>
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

            <h1>Active Jobs</h1>

            <p>Monitor and manage your ongoing service tasks.</p>

        </div>


       

        <div class="summary-cards">

            <div class="summary-card">

                <div class="summary-icon">▶</div>

                <div>

                    <p>Total Active Jobs</p>

                    <h2>
                        <?php echo (int)$totalActive; ?>
                    </h2>

                </div>

            </div>


            <div class="summary-card">

                <div class="summary-icon time-icon">◷</div>

                <div>

                    <p>In Progress</p>

                    <h2>
                        <?php echo (int)$totalProgress; ?>
                    </h2>

                </div>

            </div>

        </div>


        <!-- Active Jobs Section -->

        <div class="jobs-container">

            <div class="section-heading">

                <div>

                    <h3>Ongoing Job List</h3>

                    <p>View your currently active service requests.</p>

                </div>

            </div>


            <!-- Search and Filter -->

            <div class="search-section">

                <input
                    type="text"
                    id="searchJob"
                    placeholder="Search by Job ID, service or customer..."
                >

                <select id="statusFilter">

                    <option value="all">All Status</option>

                    <option value="Accepted">Accepted</option>

                    <option value="In Progress">In Progress</option>

                </select>

                <button type="button" id="searchButton">
                    Search
                </button>

            </div>


            <div id="searchMessage"></div>


            <!-- Database Error -->

            <?php if (!empty($databaseError)): ?>

                <p class="error-message">
                    <?php echo htmlspecialchars($databaseError); ?>
                </p>

            <?php endif; ?>


            <!-- Active Jobs Table -->

            <div class="table-container">

                <table>

                    <thead>

                        <tr>
                            <th>Job ID</th>
                            <th>Service Name</th>
                            <th>Customer</th>
                            <th>Location</th>
                            <th>Start Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>

                    </thead>


                    <tbody id="jobTable">

                        <?php if (count($activeJobs) > 0): ?>

                            <?php foreach ($activeJobs as $job): ?>

                                <?php

                                $jobID = (int)$job["job_id"];

                                $statusClass = ($job["status"] === "In Progress")
                                    ? "progress"
                                    : "accepted";

                                ?>

                                <tr>

                                    <td>
                                        <?php echo $jobID; ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($job["service_name"]); ?>
                                    </td>

                                    <td>
                                        Customer #
                                        <?php
                                        echo htmlspecialchars(
                                            $job["customer_id"] ?? "N/A"
                                        );
                                        ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($job["service_address"]); ?>
                                    </td>

                                    <td>

                                        <?php

                                        echo !empty($job["assigned_date"])
                                            ? htmlspecialchars($job["assigned_date"])
                                            : "Not specified";

                                        ?>

                                    </td>

                                    <td>

                                        <span class="status <?php echo $statusClass; ?>">

                                            <?php echo htmlspecialchars($job["status"]); ?>

                                        </span>

                                    </td>

                                    <td>

                                        <a
                                            class="view-button"
                                            href="jobDetails.php?job_id=<?php echo $jobID; ?>"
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
                    style="<?php echo count($activeJobs) > 0 ? 'display:none;' : 'display:block;'; ?>"
                >

                    No active jobs available.

                </p>

            </div>

        </div>


        <!-- Job Progress Section -->

        <div class="progress-container">

            <h3>Job Progress</h3>

            <p>Overview of your ongoing work.</p>

            <div id="progressList">

                <?php if (count($activeJobs) > 0): ?>

                    <?php foreach ($activeJobs as $job): ?>

                        <?php

                        $progress = (int)($job["progress"] ?? 0);

                        $progress = max(0, min(100, $progress));

                        $jobID = (int)$job["job_id"];

                        ?>

                        <div class="progress-item">

                            <div class="progress-info">

                                <strong>

                                    Job #<?php echo $jobID; ?>

                                    -

                                    <?php echo htmlspecialchars($job["service_name"]); ?>

                                </strong>

                                <span>
                                    <?php echo $progress; ?>%
                                </span>

                            </div>


                            <div class="progress-bar">

                                <div
                                    class="progress-fill"
                                    style="width: <?php echo $progress; ?>%;"
                                ></div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p class="no-progress">
                        No job progress information available.
                    </p>

                <?php endif; ?>

            </div>

        </div>


        <div id="viewMessage"></div>

    </div>

</div>


<script src="../JS_Service_PHP/activeJobs.js"></script>

</body>
</html>