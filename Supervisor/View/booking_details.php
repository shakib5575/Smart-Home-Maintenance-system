<?php include "../Control/booking_details.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Details & Progress</title>
    <link rel="stylesheet" href="../CSS/booking_details.css">
</head>
<body>

<div class="dashboard-container">

    <div class="sidebar">
        <div class="sidebar-header">
            <h2>Supervisor</h2>
        </div>

        <ul class="sidebar-menu">
            <li><a href="supervisor_dashboard.php">Dashboard</a></li>
            <li><a href="new_booking_requests.php">Requests</a></li>
            <li><a href="assigned_bookings.php" class="active">Bookings</a></li>
            <li><a href="service_providers.php">Providers</a></li>
            <li><a href="supervisorReg.php">Register</a></li>
            <li><a href="../Control/logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="top-header">
            <h1>Booking Details &amp; Progress</h1>
            <p>Review assigned job details and track completion progress</p>
        </div>

        <div class="details-card">
            <div class="info-section">
                <h2>Job Information</h2>
                <div class="info-row">
                    <span class="label">Booking ID:</span>
                    <span class="value bold"><?php echo $booking_id; ?></span>
                </div>
                <div class="info-row">
                    <span class="label">Customer:</span>
                    <span class="value"><?php echo $customer; ?></span>
                </div>
                <div class="info-row">
                    <span class="label">Service:</span>
                    <span class="value"><?php echo $service; ?></span>
                </div>
                <div class="info-row">
                    <span class="label">Provider:</span>
                    <span class="value"><?php echo $provider; ?></span>
                </div>
                <div class="info-row">
                    <span class="label">Status:</span>
                    <span class="badge-progress"><?php echo $status; ?></span>
                </div>

                <form action="" method="post" style="margin-top:15px;">
                    <select name="status" style="padding:7px;border-radius:5px;border:1px solid #ccc;">
                        <option value="In Progress" <?php if ($status == "In Progress") { echo "selected"; } ?>>In Progress</option>
                        <option value="On Site" <?php if ($status == "On Site") { echo "selected"; } ?>>On Site</option>
                        <option value="Completed" <?php if ($status == "Completed") { echo "selected"; } ?>>Completed</option>
                    </select>
                    <button type="submit" name="update_progress" class="btn-back" style="border:none;cursor:pointer;">Update Status</button>
                </form>

                <a href="assigned_bookings.php" class="btn-back">Back to Bookings</a>
            </div>

            <div class="progress-section">
                <h2>Progress</h2>
                <?php
                $step2Class = "active";
                $step2Icon = "&#9679;";
                $step3Class = "pending";
                $step3Icon = "";
                if ($status == "Completed") {
                    $step2Class = "done";
                    $step2Icon = "&#10003;";
                    $step3Class = "done";
                    $step3Icon = "&#10003;";
                }
                ?>
                <ul class="progress-list">
                    <li class="step done">
                        <span class="circle">&#10003;</span>
                        <span class="step-text">Assigned</span>
                    </li>
                    <li class="step <?php echo $step2Class; ?>">
                        <span class="circle"><?php echo $step2Icon; ?></span>
                        <span class="step-text">In Progress</span>
                    </li>
                    <li class="step <?php echo $step3Class; ?>">
                        <span class="circle"><?php echo $step3Icon; ?></span>
                        <span class="step-text">Completed</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

</div>

<script src="../JavaScript/supervisorReg.js"></script>
</body>
</html>
