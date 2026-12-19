
<?php

include "../Control/AdminDashboardControl.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="../CSS/AdminDashboard.css">

</head>

<body>

    <!-- SIDEBAR -->

    <div class="sidebar">

        <div class="logo">

            <h2>🏠 Smart Home</h2>

            <p>Maintenance System</p>

        </div>

        <hr>

        <nav class="menu">

            <a href="AdminDashboard.php" class="active">
                🏠 Dashboard
            </a>

            <a href="UserManagement.php">
                👥 User Management
            </a>

            <a href="BookingManagement.php">
                📋 Booking Management
            </a>

            <a href="ServiceManagement.php">
                🔧 Service Management
            </a>

            <a href="ReportsAnalytics.php">
                📋 Reports &amp; Analytics
            </a>

            <a href="logout.php">
                🚪 Logout
            </a>

        </nav>

    </div>


    <!-- MAIN CONTENT -->

    <div class="main-container">

        <header class="header">

            <h2>Admin Dashboard</h2>

            <div class="profile">

                👤 <?php echo htmlspecialchars($_SESSION["admin_name"]); ?>

            </div>

        </header>


        <!-- WELCOME SECTION -->

        <div class="welcome-section">

            <h2>Welcome Back, Admin!</h2>

            <p>Manage users, bookings and services easily.</p>

        </div>


        <!-- SYSTEM OVERVIEW -->

        <div class="summary-section">

            <h2>System Overview</h2>

            <div class="summary-container">


                <div class="summary-box total">

                    <div class="summary-icon">👥</div>

                    <h3>Total Users</h3>

                    <h2><?php echo $totalUsers; ?></h2>

                </div>


                <div class="summary-box completed">

                    <div class="summary-icon">📋</div>

                    <h3>Total Bookings</h3>

                    <h2><?php echo $totalBookings; ?></h2>

                </div>


                <div class="summary-box progress">

                    <div class="summary-icon">🔧</div>

                    <h3>Total Services</h3>

                    <h2><?php echo $totalServices; ?></h2>

                </div>


                <div class="summary-box cancelled">

                    <div class="summary-icon">📄</div>

                    <h3>Pending Bookings</h3>

                    <h2><?php echo $pendingBookings; ?></h2>

                </div>

            </div>

        </div>


        <!-- RECENT BOOKINGS -->

        <div class="recent-section">

            <h2>Recent Bookings</h2>

            <div class="table-container">

                <table>

                    <thead>

                        <tr>

                            <th>Booking ID</th>
                            <th>Customer Name</th>
                            <th>Service Type</th>
                            <th>Status</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php

                        if (count($recentBookings) > 0) {

                            foreach ($recentBookings as $row) {

                        ?>

                        <tr>

                            <td>
                                #<?php echo $row["booking_id"]; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["name"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["service_name"]); ?>
                            </td>

                            <td>

                                <span class="status">

                                    <?php echo htmlspecialchars($row["status"]); ?>

                                </span>

                            </td>

                        </tr>

                        <?php

                            }

                        } else {

                        ?>

                        <tr>

                            <td colspan="4">
                                No bookings found.
                            </td>

                        </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

            <a href="BookingManagement.php" class="primary-btn">
                View All →
            </a>

        </div>


        <!-- FOOTER -->

        <footer class="footer">

            <p>
                Copyright &copy; 2026 Smart Home Maintenance System.
                All rights reserved.
            </p>

        </footer>

    </div>

</body>

</html>
