<?php include "../Control/assigned_bookings.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assigned Bookings</title>
    <link rel="stylesheet" href="../CSS/assigned_bookings.css">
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
            <h1>Assigned Bookings</h1>
            <p>Active assigned jobs currently being handled by service providers</p>
        </div>

        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Customer</th>
                        <th>Service</th>
                        <th>Provider</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($bookingsResult && $bookingsResult->num_rows > 0) {
                        while ($row = $bookingsResult->fetch_assoc()) {
                            $badgeClass = "badge-progress";
                            if ($row["status"] == "Completed" || $row["status"] == "On Site") {
                                $badgeClass = "badge-onsite";
                            }
                    ?>
                            <tr>
                                <td><?php echo $row["booking_id"]; ?></td>
                                <td><?php echo $row["customer"]; ?></td>
                                <td><?php echo $row["service"]; ?></td>
                                <td><?php echo $row["provider"]; ?></td>
                                <td><span class="<?php echo $badgeClass; ?>"><?php echo $row["status"]; ?></span></td>
                                <td>
                                    <a href="booking_details.php?id=<?php echo $row["booking_id"]; ?>" class="btn-view">View Details</a>
                                    <form action="" method="post" style="display:inline;">
                                        <input type="hidden" name="booking_id" value="<?php echo $row["booking_id"]; ?>">
                                        <button type="submit" name="delete_booking" class="btn-view" style="background-color:#c0392b;border:none;cursor:pointer;">Delete</button>
                                    </form>
                                </td>
                            </tr>
                    <?php
                        }
                    } else {
                        echo "<tr><td colspan='6'>No assigned bookings found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="../JavaScript/supervisorReg.js"></script>
</body>
</html>
