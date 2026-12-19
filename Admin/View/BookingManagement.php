
<?php

include "../Control/BookingManagementControl.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Booking Management</title>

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

            <a href="BookingManagement.php" class="active">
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

        <!-- HEADER -->

        <header class="header">

            <h2>Booking Management</h2>

            <div class="profile">👤 Admin</div>

        </header>


        <!-- WELCOME SECTION -->

        <div class="welcome-section">

            <h2>Manage Bookings</h2>

            <p>View and manage all customer bookings.</p>

        </div>


        <!-- MESSAGE -->

        <div id="message"></div>


        <!-- ALL BOOKINGS -->

        <div class="recent-section">

            <h2>All Bookings</h2>

            <div class="table-container">

                <table>

                    <thead>

                        <tr>

                            <th>Booking ID</th>
                            <th>Customer Name</th>
                            <th>Service</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Address</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Update Status</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php

                        if ($result && $result->num_rows > 0) {

                            while ($row = $result->fetch_assoc()) {

                        ?>

                        <tr>

                            <td>
                                <?php echo $row["booking_id"]; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["name"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["service_name"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["booking_date"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["booking_time"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["address"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["description"] ?? ""); ?>
                            </td>


                            <!-- CURRENT STATUS -->

                            <td>

                                <span class="status"
                                      id="status_<?php echo $row['booking_id']; ?>">

                                    <?php echo htmlspecialchars($row["status"]); ?>

                                </span>

                            </td>


                            <!-- UPDATE STATUS -->

                            <td>

                                <select id="booking_<?php echo $row['booking_id']; ?>">

                                    <option value="Pending"
                                        <?php if ($row["status"] == "Pending") echo "selected"; ?>>
                                        Pending
                                    </option>

                                    <option value="Scheduled"
                                        <?php if ($row["status"] == "Scheduled") echo "selected"; ?>>
                                        Scheduled
                                    </option>

                                    <option value="In Progress"
                                        <?php if ($row["status"] == "In Progress") echo "selected"; ?>>
                                        In Progress
                                    </option>

                                    <option value="Completed"
                                        <?php if ($row["status"] == "Completed") echo "selected"; ?>>
                                        Completed
                                    </option>

                                    <option value="Cancelled"
                                        <?php if ($row["status"] == "Cancelled") echo "selected"; ?>>
                                        Cancelled
                                    </option>

                                </select>


                                <button type="button"
                                        class="primary-btn"
                                        onclick="updateBooking(
                                            <?php echo $row['booking_id']; ?>,
                                            document.getElementById('booking_<?php echo $row['booking_id']; ?>').value
                                        )">

                                    Update

                                </button>

                            </td>

                        </tr>

                        <?php

                            }

                        } else {

                        ?>

                        <tr>

                            <td colspan="9">
                                No bookings found.
                            </td>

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


    <!-- JAVASCRIPT FILE -->

    <script src="../JavaScript/booking.js"></script>

</body>

</html>
