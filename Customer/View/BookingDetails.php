<?php 
include "../Control/Booking_Details_Control.php"; 
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Details</title>

    <link rel="stylesheet" href="../CSS/BookingDetails.css?v=2">
</head>
<body>

    <!-- Sidebar Section -->

    <div class="sidebar">

        <div class="logo">
            <h2>🏠 Smart Home</h2>
            <p>Maintenance System</p>
        </div>

        <hr>

        <nav class="menu">

            <a href="CustomerDashboard.php">
                🏠 Dashboard
            </a>

            <a href="BookService.php">
                🔧 Book a Service
            </a>

            <a href="MyBookings.php" class="active">
                📋 My Bookings
            </a>

            <a href="MyProfile.php">
                👤 My Profile
            </a>

            <a href="ChangePassword.php">
                🔒 Change Password
            </a>

            <a href="logout.php">
                🚪 Logout
            </a>

        </nav>

    </div>


    <!-- Main Content Section -->

    <div class="main-container">


        <!-- Header Section -->

        <header class="header">

            <h2>Booking Details</h2>

            <div class="profile">
                👤 Customer
            </div>

        </header>


        <!-- Welcome Section -->

        <div class="welcome-section">

            <h2>Track Your Service Booking</h2>

            <p>
                View your booking information and
                check the current service progress.
            </p>

        </div>


        <!-- Booking Information Section -->

        <div class="booking-section">

            <div class="section-heading">

                <h2>Booking Information</h2>

                <span class="status <?php echo $statusClass; ?>">
                    <?php echo ucwords(str_replace("_", " ", $booking["status"])); ?>
                </span>

            </div>


            <div class="details-container">

                <div class="details-box">

                    <h3>Booking ID</h3>
                    <p>#<?php echo $booking["booking_id"]; ?></p>

                </div>


                <div class="details-box">

                    <h3>Service Category</h3>
                    <p><?php echo htmlspecialchars($booking["service_name"]); ?></p>

                </div>


                <div class="details-box">

                    <h3>Booking Date</h3>

                    <p><?php echo date("d M Y", strtotime($booking["created_at"])); ?></p>

                </div>


                <div class="details-box">

                    <h3>Preferred Service Date</h3>

                    <p><?php echo date("d M Y", strtotime($booking["preferred_date"])); ?></p>

                </div>


                <div class="details-box">

                    <h3>Preferred Time</h3>

                    <p><?php echo date("h:i A", strtotime($booking["preferred_time"])); ?></p>

                </div>


                <div class="details-box">

                    <h3>Service Provider</h3>

                    <p>
                        <?php

                        if (empty($booking["provider_name"])) {
                            echo "Not Assigned";
                        }
                        else {
                            echo htmlspecialchars($booking["provider_name"]);
                        }

                        ?>
                    </p>

                </div>

            </div>


            <!-- Problem Description -->

            <div class="description-box">

                 <h3>Problem Description</h3>

                    <p>
                        <?php echo htmlspecialchars($booking["description"]); ?>
                    </p>

            </div>


            <!-- Service Address -->

            <div class="description-box">

                 <h3>Service Address</h3>

                <p>
                    <?php echo htmlspecialchars($booking["address"]); ?>
                </p>

            </div>

        </div>


        <!-- Booking Tracking Section -->

        <div class="tracking-container">

                <!-- Step 1 -->

                <div class="tracking-step completed-step">

                    <div class="tracking-icon">✓</div>

                    <div class="tracking-info">

                        <h3>Booking Submitted</h3>

                        <p>Your booking request has been submitted successfully.</p>

                        <span>
                            <?php echo date("d M Y", strtotime($booking["created_at"])); ?>
                        </span>

                    </div>

                </div>


                <!-- Step 2 -->

                <div class="tracking-step <?php if ($assigned) echo "completed-step"; ?>">

                    <div class="tracking-icon">

                        <?php if ($assigned) echo "✓"; else echo "2"; ?>

                    </div>

                    <div class="tracking-info">

                        <h3>Provider Assigned</h3>

                        <p>

                            <?php
                            if ($assigned) {
                                echo "A service provider has been assigned.";
                            }
                            else {
                                echo "Waiting for supervisor to assign a provider.";
                            }
                            ?>

                        </p>

                        <span>

                            <?php
                            if (!empty($booking["assigned_at"])) {
                                echo date("d M Y", strtotime($booking["assigned_at"]));
                            }
                            elseif ($assigned) {
                                echo "Assigned";
                            }
                            else {
                                echo "Waiting";
                            }
                            ?>

                        </span>

                    </div>

                </div>


                <!-- Step 3 -->

                <div class="tracking-step <?php
                    if ($completed) echo "completed-step";
                    elseif ($status == "in_progress") echo "current-step";
                    elseif ($started) echo "completed-step";
                ?>">

                    <div class="tracking-icon">

                        <?php
                        if ($status == "in_progress") echo "⚙";
                        elseif ($started) echo "✓";
                        else echo "3";
                        ?>

                    </div>

                    <div class="tracking-info">

                        <h3>Service In Progress</h3>

                        <p>

                            <?php
                            if ($started) {
                                echo "Your service has started.";
                            }
                            else {
                                echo "Your service has not started yet.";
                            }
                            ?>

                        </p>

                        <span>

                            <?php
                            if (!empty($booking["started_at"])) {
                                echo date("d M Y", strtotime($booking["started_at"]));
                            }
                            elseif ($started) {
                                echo "Started";
                            }
                            else {
                                echo "Waiting";
                            }
                            ?>

                        </span>

                    </div>

                </div>


                <!-- Step 4 -->

                <div class="tracking-step <?php if ($completed) echo "completed-step"; ?>">

                    <div class="tracking-icon">

                        <?php if ($completed) echo "✓"; else echo "4"; ?>

                    </div>

                    <div class="tracking-info">

                        <h3>Service Completed</h3>

                        <p>

                            <?php
                            if ($completed) {
                                echo "Your service has been completed successfully.";
                            }
                            else {
                                echo "Your service is not completed yet.";
                            }
                            ?>

                        </p>

                        <span>

                            <?php
                            if (!empty($booking["completed_at"]) && $completed) {
                                echo date("d M Y", strtotime($booking["completed_at"]));
                            }
                            elseif ($completed) {
                                echo "Completed";
                            }
                            else {
                                echo "Waiting";
                            }
                            ?>

                        </span>

                    </div>

                </div>

            </div>

            <?php
            if ($status == "cancelled") {
                echo "<p style='color:red'>This booking has been cancelled.</p>";
            }
        ?>


        <!-- Back Button -->

        <div class="back-section">

            <a href="MyBookings.php" class="back-button">
                ← Back to My Bookings
            </a>

            <?php
            if ($booking["status"] == "pending" &&
                empty($booking["supervisor_id"]) &&
                empty($booking["provider_id"])) {
            ?>

                <form method="post" style="display:inline-block;"
                    onsubmit="return confirm('Are you sure you want to delete this booking?')">

                    <input type="hidden" name="delete_token"
                        value="<?php echo $_SESSION["delete_token"]; ?>">

                    <input type="submit" name="delete"
                        value="Delete Booking" class="delete-button">

                </form>

            <?php
            }
            ?>

            <p style="color:red">
                <?php echo $deleteError; ?>
            </p>

        </div>


        <!-- Footer Section -->

        <footer class="footer">

            <p>
                Copyright &copy; 2026
                Smart Home Maintenance System.
                All rights reserved.
            </p>

        </footer>


    </div>

</body>
</html>