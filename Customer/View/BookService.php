<?php include "../Control/Book_Service_Control.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Service</title>

    <link rel="stylesheet" href="../CSS/BookService.css">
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

            <a href="BookService.php" class="active">
                🔧 Book a Service
            </a>

            <a href="MyBookings.php">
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

            <h2>Book a Service</h2>

            <div class="profile">
                👤 Customer
            </div>

        </header>


        <!-- Welcome Section -->

        <div class="welcome-section">

            <h2>What Service Do You Need?</h2>

            <p>
                Choose a home maintenance service
                from the categories below.
            </p>

        </div>


        <!-- Services Section -->

        <div class="service-container">

            <?php

            if ($services->num_rows > 0) {

                while ($row = $services->fetch_assoc()) {

                    $icon = "🔧";

                    if ($row["service_code"] == "Plumbing") {
                        $icon = "🚰";
                    }
                    elseif ($row["service_code"] == "Electrical") {
                        $icon = "⚡";
                    }
                    elseif ($row["service_code"] == "AC") {
                        $icon = "❄️";
                    }
                    elseif ($row["service_code"] == "Cleaning") {
                        $icon = "🧹";
                    }
                    elseif ($row["service_code"] == "Appliance") {
                        $icon = "🛠️";
                    }

            ?>

                <div class="service-box">

                    <div class="service-icon">
                        <?php echo $icon; ?>
                    </div>

                    <h3>
                        <?php echo htmlspecialchars($row["service_name"]); ?>
                    </h3>

                    <p>
                        <?php echo htmlspecialchars($row["description"]); ?>
                    </p>

                    <a href="BookingForm.php?service=<?php echo urlencode($row["service_code"]); ?>">
                        Book Now →
                    </a>

                </div>

            <?php
                }
            }
            else {
            ?>

                <p>No services available.</p>

            <?php
            }
            ?>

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