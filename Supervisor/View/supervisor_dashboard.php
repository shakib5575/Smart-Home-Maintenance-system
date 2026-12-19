<?php include "../Control/supervisor_dashboard.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supervisor Dashboard</title>
    <link rel="stylesheet" href="../CSS/supervisor_dashboard.css?v=2">
</head>
<body>

<div class="dashboard-container">

    <div class="sidebar">
        <div class="sidebar-header">
            <h2>Supervisor</h2>
        </div>

        <ul class="sidebar-menu">
            <li><a href="supervisor_dashboard.php" class="active">Dashboard</a></li>
            <li><a href="new_booking_requests.php">Requests</a></li>
            <li><a href="assigned_bookings.php">Bookings</a></li>
            <li><a href="service_providers.php">Providers</a></li>
            <li><a href="supervisorReg.php">Register</a></li>
            <li><a href="../Control/logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="top-header">
            <h1>Supervisor Dashboard</h1>
            <p>Welcome to Dashboard, <strong><?php echo $_SESSION["email"]; ?></strong></p>
        </div>

        <div class="cards-container">
            <div class="card card-blue">
                <h2><?php echo $newRequests; ?></h2>
                <p>Requests</p>
            </div>

            <div class="card card-teal">
                <h2><?php echo $activeJobs; ?></h2>
                <p>Active Jobs</p>
            </div>

            <div class="card card-green">
                <h2><?php echo $completedJobs; ?></h2>
                <p>Completed</p>
            </div>
        </div>

        <div class="search-box">
            <h2>Search Booking</h2>
            <input type="text" id="searchkey" name="searchkey" onkeyup="loaddata()" placeholder="Search by Booking ID (e.g. BK-3051) or Customer Name...">
            <div class="search-result">
                <p id="search_msg" class="search-error"></p>
                <p id="res_booking_id"></p>
                <p id="res_customer"></p>
                <p id="res_service"></p>
                <p id="res_provider"></p>
                <p id="res_status"></p>
            </div>
        </div>
    </div>

</div>

<script src="../JavaScript/supervisorReg.js?v=2"></script>
</body>
</html>
