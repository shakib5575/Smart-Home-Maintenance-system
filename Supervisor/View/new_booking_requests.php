<?php include "../Control/new_booking_requests.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Booking Requests</title>
    <link rel="stylesheet" href="../CSS/new_booking_requests.css">
</head>
<body>

<div class="dashboard-container">

    <div class="sidebar">
        <div class="sidebar-header">
            <h2>Supervisor</h2>
        </div>

        <ul class="sidebar-menu">
            <li><a href="supervisor_dashboard.php">Dashboard</a></li>
            <li><a href="new_booking_requests.php" class="active">Requests</a></li>
            <li><a href="assigned_bookings.php">Bookings</a></li>
            <li><a href="service_providers.php">Providers</a></li>
            <li><a href="supervisorReg.php">Register</a></li>
            <li><a href="../Control/logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="top-header">
            <h1>New Booking Requests</h1>
            <p>Pending customer requests awaiting supervisor review</p>
        </div>

        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>Request ID</th>
                        <th>Customer</th>
                        <th>Service</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($requestsResult && $requestsResult->num_rows > 0) {
                        while ($row = $requestsResult->fetch_assoc()) {
                    ?>
                            <tr>
                                <td><?php echo $row["booking_id"]; ?></td>
                                <td><?php echo $row["customer"]; ?></td>
                                <td><?php echo $row["service"]; ?></td>
                                <td><?php echo $row["booking_date"]; ?></td>
                                <td><span class="badge-new"><?php echo $row["status"]; ?></span></td>
                                <td>
                                    <a href="assign_service_provider.php?id=<?php echo $row["booking_id"]; ?>" class="btn-assign">Assign</a>
                                    <form action="" method="post" style="display:inline;">
                                        <input type="hidden" name="booking_id" value="<?php echo $row["booking_id"]; ?>">
                                        <button type="submit" name="delete_request" class="btn-assign" style="background-color:#c0392b;border:none;cursor:pointer;">Delete</button>
                                    </form>
                                </td>
                            </tr>
                    <?php
                        }
                    } else {
                        echo "<tr><td colspan='6'>No new booking requests found.</td></tr>";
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
