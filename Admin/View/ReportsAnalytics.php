
<?php

include "../Model/db.php";

session_start();


// ADMIN CHECK

if (!isset($_SESSION["admin_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] != "Admin") {

    header("Location: ../View/Login.php");
    exit();

}


$mydb = new mydb();

$conobj = $mydb->openConn();


// TOTAL USERS

$result = $mydb->getTotalUsers($conobj);
$totalUsers = $result->fetch_assoc()["total"];


// TOTAL CUSTOMERS

$result = $mydb->getTotalCustomers($conobj);
$totalCustomers = $result->fetch_assoc()["total"];


// TOTAL BOOKINGS

$result = $mydb->getTotalBookings($conobj);
$totalBookings = $result->fetch_assoc()["total"];


// BOOKING STATUS

$result = $mydb->getBookingsByStatus($conobj, "Completed");
$completed = $result->fetch_assoc()["total"];

$result = $mydb->getBookingsByStatus($conobj, "In Progress");
$inProgress = $result->fetch_assoc()["total"];

$result = $mydb->getBookingsByStatus($conobj, "Scheduled");
$scheduled = $result->fetch_assoc()["total"];


// SERVICE REPORT

$serviceReport = $mydb->getServiceReport($conobj);


// USER REPORT

$userReport = $mydb->getUserRoleReport($conobj);


$mydb->closeConn($conobj);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reports &amp; Analytics</title>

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

            <a href="AdminDashboard.php">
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

            <a href="ReportsAnalytics.php" class="active">
                📋 Reports &amp; Analytics
            </a>

            <a href="logout.php">
                🚪 Logout
            </a>

        </nav>

    </div>


    <!-- MAIN CONTENT -->

    <div class="main-container">


        <!-- HEADER -->

        <header class="header">

            <h2>Reports &amp; Analytics</h2>

            <div class="profile">👤 Admin</div>

        </header>


        <!-- WELCOME SECTION -->

        <div class="welcome-section">

            <h2>System Reports</h2>

            <p>View basic system statistics.</p>

        </div>


        <!-- BOOKING OVERVIEW -->

        <div class="summary-section">

            <h2>Booking Overview</h2>

            <div class="summary-container">


                <div class="summary-box total">

                    <div class="summary-icon">📋</div>

                    <h3>Total Bookings</h3>

                    <h2><?php echo $totalBookings; ?></h2>

                </div>


                <div class="summary-box completed">

                    <div class="summary-icon">✓</div>

                    <h3>Completed</h3>

                    <h2><?php echo $completed; ?></h2>

                </div>


                <div class="summary-box progress">

                    <div class="summary-icon">⚙</div>

                    <h3>In Progress</h3>

                    <h2><?php echo $inProgress; ?></h2>

                </div>


                <div class="summary-box total">

                    <div class="summary-icon">📅</div>

                    <h3>Scheduled</h3>

                    <h2><?php echo $scheduled; ?></h2>

                </div>


            </div>

        </div>


        <!-- SERVICE REPORT -->

        <div class="recent-section">

            <h2>Service Report</h2>

            <div class="table-container">

                <table>

                    <thead>

                        <tr>

                            <th>Service</th>

                            <th>Total Bookings</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php

                        if ($serviceReport && $serviceReport->num_rows > 0) {

                            while ($row = $serviceReport->fetch_assoc()) {

                        ?>

                        <tr>

                            <td>
                                <?php echo htmlspecialchars($row["service_name"]); ?>
                            </td>

                            <td>
                                <?php echo $row["total"]; ?>
                            </td>

                        </tr>

                        <?php

                            }

                        } else {

                        ?>

                        <tr>

                            <td colspan="2">No service data found.</td>

                        </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>


        <!-- USER REPORT -->

        <div class="recent-section">

            <h2>User Report</h2>

            <p>Total Users: <?php echo $totalUsers; ?></p>

            <p>Total Customers: <?php echo $totalCustomers; ?></p>

            <br>

            <div class="table-container">

                <table>

                    <thead>

                        <tr>

                            <th>Role</th>

                            <th>Total Users</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php

                        if ($userReport && $userReport->num_rows > 0) {

                            while ($row = $userReport->fetch_assoc()) {

                        ?>

                        <tr>

                            <td>
                                <?php echo htmlspecialchars($row["role"]); ?>
                            </td>

                            <td>
                                <?php echo $row["total"]; ?>
                            </td>

                        </tr>

                        <?php

                            }

                        } else {

                        ?>

                        <tr>

                            <td colspan="2">No user data found.</td>

                        </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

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
