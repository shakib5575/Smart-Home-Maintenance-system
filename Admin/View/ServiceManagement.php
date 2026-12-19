
<?php

include "../Control/ServiceManagementControl.php";

$success = $_SESSION["service_success"] ?? "";
$error = $_SESSION["service_error"] ?? "";

unset($_SESSION["service_success"]);
unset($_SESSION["service_error"]);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Service Management</title>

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

            <a href="ServiceManagement.php" class="active">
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

            <h2>Service Management</h2>

            <div class="profile">👤 Admin</div>

        </header>


        <!-- WELCOME SECTION -->

        <div class="welcome-section">

            <h2>Manage Services</h2>

            <p>Add, edit and manage all available services.</p>

        </div>


        <!-- SUCCESS MESSAGE -->

        <?php if ($success != "") { ?>

            <div class="recent-section">

                <p style="color:green">

                    <?php echo htmlspecialchars($success); ?>

                </p>

            </div>

        <?php } ?>


        <!-- ERROR MESSAGE -->

        <?php if ($error != "") { ?>

            <div class="recent-section">

                <p style="color:red">

                    <?php echo htmlspecialchars($error); ?>

                </p>

            </div>

        <?php } ?>


        <!-- ALL SERVICES -->

        <div class="recent-section">

            <h2>All Services</h2>

            <div class="table-container">

                <table>

                    <thead>

                        <tr>

                            <th>Service ID</th>
                            <th>Service Name</th>
                            <th>Description</th>
                            <th>Price (BDT)</th>
                            <th>Status</th>
                            <th>Action</th>
                            <th>Edit</th>
                            <th>Delete</th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php

                        if ($result && $result->num_rows > 0) {

                            while ($row = $result->fetch_assoc()) {

                        ?>

                        <tr>

                            <td>
                                <?php echo $row["service_id"]; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["service_name"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["description"]); ?>
                            </td>

                            <td>
                                <?php echo number_format($row["price"], 2); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["status"]); ?>
                            </td>


                            <!-- ACTIVATE / DEACTIVATE -->

                            <td>

                                <?php if ($row["status"] == "Active") { ?>

                                    <a class="danger-btn"
                                       href="../Control/ServiceManagementControl.php?id=<?php echo $row['service_id']; ?>&status=Inactive">

                                        Deactivate

                                    </a>

                                <?php } else { ?>

                                    <a class="success-btn"
                                       href="../Control/ServiceManagementControl.php?id=<?php echo $row['service_id']; ?>&status=Active">

                                        Activate

                                    </a>

                                <?php } ?>

                            </td>


                            <!-- EDIT -->

                            <td>

                                <a class="primary-btn"
                                   href="ServiceManagement.php?edit=<?php echo $row['service_id']; ?>">

                                    Edit

                                </a>

                            </td>


                            <!-- DELETE -->

                            <td>

                                <a class="danger-btn"
                                   href="../Control/ServiceManagementControl.php?delete=<?php echo $row['service_id']; ?>">

                                    Delete

                                </a>

                            </td>

                        </tr>

                        <?php

                            }

                        } else {

                        ?>

                        <tr>

                            <td colspan="8">
                                No services found.
                            </td>

                        </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>


        <!-- EDIT SERVICE FORM -->

        <?php if ($editService != null) { ?>

        <div class="recent-section">

            <h2>Edit Service</h2>

            <form action="../Control/ServiceManagementControl.php"
                  method="POST">

                <input type="hidden"
                       name="service_id"
                       value="<?php echo $editService['service_id']; ?>">

                <div class="form-group">

                    <label>Service Name</label>

                    <input type="text"
                           name="service_name"
                           value="<?php echo htmlspecialchars($editService['service_name']); ?>"
                           required>

                </div>


                <div class="form-group">

                    <label>Description</label>

                    <input type="text"
                           name="description"
                           value="<?php echo htmlspecialchars($editService['description']); ?>">

                </div>


                <div class="form-group">

                    <label>Price (BDT)</label>

                    <input type="number"
                           name="price"
                           min="0"
                           step="0.01"
                           value="<?php echo $editService['price']; ?>"
                           required>

                </div>


                <button type="submit"
                        name="updateService"
                        class="primary-btn">

                    Update Service

                </button>

                <a href="ServiceManagement.php">
                    Cancel
                </a>

            </form>

        </div>

        <?php } ?>


        <!-- ADD NEW SERVICE -->

        <div class="recent-section">

            <h2>Add New Service</h2>

            <form action="../Control/ServiceManagementControl.php"
                  method="POST">

                <div class="form-group">

                    <label>Service Name</label>

                    <input type="text"
                           name="service_name"
                           placeholder="Enter service name"
                           required>

                </div>


                <div class="form-group">

                    <label>Description</label>

                    <input type="text"
                           name="description"
                           placeholder="Enter service description">

                </div>


                <div class="form-group">

                    <label>Price (BDT)</label>

                    <input type="number"
                           name="price"
                           min="0"
                           step="0.01"
                           placeholder="Enter service price"
                           required>

                </div>


                <button type="submit"
                        name="addService"
                        class="primary-btn">

                    Add Service

                </button>

            </form>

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
