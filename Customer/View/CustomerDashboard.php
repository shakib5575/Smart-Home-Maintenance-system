<?php 

include "../Control/Customer_Dashboard_Control.php"; 

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard</title>

    <link rel="stylesheet" href="../CSS/CustomerDashboard.css">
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

            <a href="CustomerDashboard.php" class="active">
                🏠 Dashboard
            </a>

            <a href="BookService.php">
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

            <h2>Customer Dashboard</h2>

            <div class="profile">
                👤 <?php echo htmlspecialchars($fname . " " . $lname); ?>
            </div>

        </header>


        <!-- Welcome Section -->

        <div class="welcome-section">

            <h2>Welcome Back, <?php echo htmlspecialchars($fname); ?>!</h2>

            <p>
                Manage your home service bookings
                and track your service requests easily.
            </p>

        </div>


        <!-- Booking Summary Section -->

        <div class="summary-section">

            <h2>Booking Overview</h2>

            <div class="summary-container">


                <div class="summary-box total">

                    <div class="summary-icon">
                        📋
                    </div>

                    <h3>Total Bookings</h3>

                    <h2><?php echo $total; ?></h2>

                </div>


                <div class="summary-box completed">

                    <div class="summary-icon">
                        ✓
                    </div>

                    <h3>Completed</h3>

                    <h2><?php echo $completed; ?></h2>

                </div>


                <div class="summary-box progress">

                    <div class="summary-icon">
                        ⚙
                    </div>

                    <h3>In Progress</h3>

                    <h2><?php echo $progress; ?></h2>

                </div>


                <div class="summary-box cancelled">

                    <div class="summary-icon">
                        ✕
                    </div>

                    <h3>Cancelled</h3>

                    <h2><?php echo $cancelled; ?></h2>

                </div>


            </div>

        </div>


        <!-- Recent Bookings Section -->

        <div class="recent-section">

            <div class="section-heading">

                <h2>Recent Bookings</h2>

                <a href="MyBookings.php">View All →</a>

            </div>


            <div class="table-container">

                <table>

                    <thead>

                        <tr>
                            <th>Booking ID</th>
                            <th>Service</th>
                            <th>Booking Date</th>
                            <th>Status</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php
                        if ($recentBookings->num_rows > 0) {

                            while ($row = $recentBookings->fetch_assoc()) {

                                $statusClass = "pending-status";

                                if ($row["status"] == "completed") {
                                    $statusClass = "completed-status";
                                }
                                elseif ($row["status"] == "in_progress") {
                                    $statusClass = "progress-status";
                                }
                                elseif ($row["status"] == "cancelled") {
                                    $statusClass = "cancelled-status";
                                }
                        ?>

                            <tr>

                                <td>
                                    #<?php echo $row["booking_id"]; ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["service_name"]); ?>
                                </td>

                                <td>
                                    <?php echo date("d M Y", strtotime($row["created_at"])); ?>
                                </td>

                                <td>
                                    <span class="status <?php echo $statusClass; ?>">
                                        <?php echo ucwords(str_replace("_", " ", $row["status"])); ?>
                                    </span>
                                </td>

                            </tr>

                        <?php
                            }
                        }
                        else {
                        ?>

                            <tr>
                                <td colspan="4">No bookings found.</td>
                            </tr>

                        <?php
                        }
                        ?>

                    </tbody>

                </table>

            </div>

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