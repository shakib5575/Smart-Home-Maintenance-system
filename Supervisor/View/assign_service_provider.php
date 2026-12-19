<?php include "../Control/assign_service_provider.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign Service Provider</title>
    <link rel="stylesheet" href="../CSS/assign_service_provider.css">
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
            <h1>Assign Service Provider</h1>
            <p>Assign an available service provider to a booking request</p>
        </div>

        <div class="form-box">
            <form action="" method="post" novalidate>
                <div class="form-group">
                    <label for="booking_id">Booking ID</label>
                    <input type="text" id="booking_id" name="booking_id" value="<?php echo $selectedBookingId; ?>" placeholder="Enter Booking ID">
                    <span id="bookingerror" style="color:red;"><?php echo $bookingError; ?></span>
                </div>

                <div class="form-group">
                    <label for="service">Service</label>
                    <input type="text" id="service" name="service" value="<?php echo $selectedService; ?>" placeholder="Enter Service Type">
                    <span id="serviceerror" style="color:red;"><?php echo $serviceError; ?></span>
                </div>

                <div class="form-group">
                    <label for="provider">Select Provider</label>
                    <select id="provider" name="provider">
                        <option value="">-- Select Provider --</option>
                        <?php
                        if ($providersResult && $providersResult->num_rows > 0) {
                            while ($p = $providersResult->fetch_assoc()) {
                                echo "<option value='" . $p["name"] . "'>" . $p["name"] . " (" . $p["service_area"] . ")</option>";
                            }
                        }
                        ?>
                    </select>
                    <span id="providererror" style="color:red;"><?php echo $providerError; ?></span>
                </div>

                <button type="submit" name="assign" class="btn-submit">Assign Provider</button>
            </form>
        </div>
    </div>

</div>

<script src="../JavaScript/supervisorReg.js"></script>
</body>
</html>
