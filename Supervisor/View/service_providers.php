<?php include "../Control/service_providers.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Providers</title>
    <link rel="stylesheet" href="../CSS/service_providers.css">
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
            <li><a href="assigned_bookings.php">Bookings</a></li>
            <li><a href="service_providers.php" class="active">Providers</a></li>
            <li><a href="supervisorReg.php">Register</a></li>
            <li><a href="../Control/logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="top-header">
            <h1>Service Providers</h1>
            <p>Add new service providers and manage their availability</p>
        </div>

        <div class="table-box" style="margin-bottom:20px;">
            <form action="" method="post">
                <input type="text" name="name" placeholder="Provider Name" style="padding:8px;border:1px solid #ccc;border-radius:5px;margin-right:8px;">
                <input type="text" name="service_area" placeholder="Service (e.g. Plumbing)" style="padding:8px;border:1px solid #ccc;border-radius:5px;margin-right:8px;">
                <select name="availability" style="padding:8px;border:1px solid #ccc;border-radius:5px;margin-right:8px;">
                    <option value="Available">Available</option>
                    <option value="Busy">Busy</option>
                </select>
                <button type="submit" name="add_provider" style="background:#2176d2;color:#fff;border:none;padding:8px 16px;border-radius:5px;cursor:pointer;">Add Provider</button>
                <span style="color:red;margin-left:10px;"><?php echo $providerError; ?></span>
            </form>
        </div>

        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>Provider</th>
                        <th>Service Area</th>
                        <th>Availability</th>
                        <th>Update</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($providersResult && $providersResult->num_rows > 0) {
                        while ($row = $providersResult->fetch_assoc()) {
                            $availClass = "badge-busy";
                            if ($row["availability"] == "Available") {
                                $availClass = "badge-available";
                            }
                    ?>
                            <tr>
                                <td><?php echo $row["name"]; ?></td>
                                <td><?php echo $row["service_area"]; ?></td>
                                <td><span class="<?php echo $availClass; ?>"><?php echo $row["availability"]; ?></span></td>
                                <td>
                                    <form action="" method="post">
                                        <input type="hidden" name="provider_id" value="<?php echo $row["id"]; ?>">
                                        <select name="availability" style="padding:5px;border-radius:4px;border:1px solid #ccc;">
                                            <option value="Available" <?php if ($row["availability"] == "Available") { echo "selected"; } ?>>Available</option>
                                            <option value="Busy" <?php if ($row["availability"] == "Busy") { echo "selected"; } ?>>Busy</option>
                                        </select>
                                        <button type="submit" name="update_availability" style="background:#2176d2;color:#fff;border:none;padding:5px 10px;border-radius:4px;cursor:pointer;">Save</button>
                                    </form>
                                </td>
                            </tr>
                    <?php
                        }
                    } else {
                        echo "<tr><td colspan='4'>No service providers found.</td></tr>";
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
