<?php 
include "../Control/My_Bookings_Control.php"; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings</title>

    <link rel="stylesheet" href="../CSS/MyBookings.css?v2">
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

            <h2>My Bookings</h2>

            <div class="profile">
                👤 Customer
            </div>

        </header>


        <!-- Welcome Section -->

        <div class="welcome-section">

            <h2>My Service Bookings</h2>

            <p>
                View and manage all your home service
                booking requests in one place.
            </p>

        </div>


        <!-- Booking Table Section -->

        <div class="booking-section">

            <div class="section-heading">

                <h2>All Bookings</h2>

                <a href="BookService.php">
                    + New Booking
                </a>

            </div>

            <div class="filter-container">

                <input type="text"
                    id="search"
                    placeholder="Search by booking ID or service..."
                    oninput="filterBookings()">


                <select id="statusFilter" onchange="filterBookings()">

                    <option value="">All Status</option>

                    <option value="pending">Pending</option>

                    <option value="assigned">Assigned</option>

                    <option value="in_progress">In Progress</option>

                    <option value="completed">Completed</option>

                    <option value="cancelled">Cancelled</option>

                </select>

            </div>


            <div class="table-container">

                <table>

                    <thead>

                        <tr>
                            <th>Booking ID</th>
                            <th>Service</th>
                            <th>Booking Date</th>
                            <th>Service Date</th>
                            <th>Provider</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>

                    </thead>


                    <tbody id="bookingBody">

                        <?php

                        if ($bookings->num_rows > 0) {

                            while ($row = $bookings->fetch_assoc()) {

                                $statusClass = "pending";

                                if ($row["status"] == "completed") {
                                    $statusClass = "completed";
                                }
                                elseif ($row["status"] == "in_progress") {
                                    $statusClass = "progress";
                                }
                                elseif ($row["status"] == "cancelled") {
                                    $statusClass = "cancelled";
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
                                    <?php echo date("d M Y", strtotime($row["preferred_date"])); ?>
                                </td>

                                <td>
                                    <?php

                                    if (empty($row["provider_name"])) {
                                        echo "Not Assigned";
                                    }
                                    else {
                                        echo htmlspecialchars($row["provider_name"]);
                                    }

                                    ?>
                                </td>

                                <td>
                                    <span class="status <?php echo $statusClass; ?>">

                                        <?php echo ucwords(str_replace("_", " ", $row["status"])); ?>

                                    </span>
                                </td>

                                <td>
                                    <a href="BookingDetails.php?id=<?php echo $row["booking_id"]; ?>"
                                    class="view-btn">
                                        View
                                    </a>
                                </td>

                            </tr>

                        <?php
                            }
                        }
                        else {
                        ?>

                            <tr>
                                <td colspan="7">No bookings found.</td>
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

    <script src="../JavaScript/MyBookings.js"></script>

</body>
</html>