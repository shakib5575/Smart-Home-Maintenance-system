
<?php

include "../Control/userManagementControl.php";

$errors = $_SESSION["user_errors"] ?? [];
unset($_SESSION["user_errors"]);

$success = $_SESSION["user_success"] ?? "";
unset($_SESSION["user_success"]);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>User Management</title>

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

            <a href="UserManagement.php" class="active">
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

        <!-- HEADER -->

        <header class="header">

            <h2>User Management</h2>

            <div class="profile">👤 Admin</div>

        </header>


        <!-- WELCOME SECTION -->

        <div class="welcome-section">

            <h2>Manage Users</h2>

            <p>View registered users and their account status.</p>

        </div>


        <!-- SUCCESS MESSAGE -->

        <?php if (!empty($success)) { ?>

            <div class="recent-section">

                <p style="color:green">
                    <?php echo htmlspecialchars($success); ?>
                </p>

            </div>

        <?php } ?>


        <!-- ERROR MESSAGE -->

        <?php if (!empty($errors["general"])) { ?>

            <div class="recent-section">

                <p style="color:red">
                    <?php echo htmlspecialchars($errors["general"]); ?>
                </p>

            </div>

        <?php } ?>


        <!-- ALL USERS -->

        <div class="recent-section">

            <h2>All Users</h2>

            <div class="table-container">

                <table>

                    <thead>

                        <tr>

                            <th>User ID</th>
                            <th>Name</th>
                            <th>Role</th>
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
                                <?php echo $row["id"]; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["name"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["role"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["status"]); ?>
                            </td>


                            <!-- ACTIVATE / DEACTIVATE -->

                            <td>

                                <?php if ($row["role"] == "Admin") { ?>

                                    —

                                <?php } elseif ($row["status"] == "Active") { ?>

                                    <a href="../Control/userManagementControl.php?id=<?php echo $row['id']; ?>&status=Inactive"
                                       class="danger-btn">
                                        Deactivate
                                    </a>

                                <?php } else { ?>

                                    <a href="../Control/userManagementControl.php?id=<?php echo $row['id']; ?>&status=Active"
                                       class="success-btn">
                                        Activate
                                    </a>

                                <?php } ?>

                            </td>


                            <!-- EDIT -->

                            <td>

                                <?php if ($row["role"] != "Admin") { ?>

                                    <a href="UserManagement.php?edit=<?php echo $row['id']; ?>"
                                       class="primary-btn">
                                        Edit
                                    </a>

                                <?php } else { ?>

                                    —

                                <?php } ?>

                            </td>


                            <!-- DELETE -->

                            <td>

                                <?php if ($row["role"] != "Admin") { ?>

                                    <a href="../Control/userManagementControl.php?delete=<?php echo $row['id']; ?>"
                                       class="danger-btn">
                                        Delete
                                    </a>

                                <?php } else { ?>

                                    —

                                <?php } ?>

                            </td>

                        </tr>

                        <?php

                            }

                        } else {

                        ?>

                        <tr>

                            <td colspan="7">No users found.</td>

                        </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>


        <!-- EDIT USER FORM -->

        <?php if ($editUser != null) { ?>

        <div class="recent-section">

            <h2>Edit User</h2>

            <form action="../Control/userManagementControl.php"
                  method="POST">

                <input type="hidden"
                       name="id"
                       value="<?php echo $editUser['id']; ?>">

                <label>Full Name</label><br>

                <input type="text"
                       name="name"
                       value="<?php echo htmlspecialchars($editUser['name']); ?>">

                <br><br>


                <label>Username</label><br>

                <input type="text"
                       name="username"
                       value="<?php echo htmlspecialchars($editUser['username']); ?>">

                <br><br>


                <label>Email</label><br>

                <input type="email"
                       name="email"
                       value="<?php echo htmlspecialchars($editUser['email']); ?>">

                <br><br>


                <label>Phone Number</label><br>

                <input type="text"
                       name="phone"
                       value="<?php echo htmlspecialchars($editUser['phone']); ?>">

                <br><br>


                <label>Role</label><br>

                <select name="role">

                    <option value="Customer"
                        <?php if ($editUser["role"] == "Customer") echo "selected"; ?>>
                        Customer
                    </option>

                    <option value="Supervisor"
                        <?php if ($editUser["role"] == "Supervisor") echo "selected"; ?>>
                        Supervisor
                    </option>

                    <option value="Service Provider"
                        <?php if ($editUser["role"] == "Service Provider") echo "selected"; ?>>
                        Service Provider
                    </option>

                </select>

                <br><br>


                <button type="submit"
                        name="updateUser"
                        class="primary-btn">
                    Update User
                </button>

                <a href="UserManagement.php">Cancel</a>

            </form>

        </div>

        <?php } ?>


        <!-- ADD NEW USER -->

        <div class="recent-section">

            <h2>Add New User</h2>

            <form id="addUserForm"
                  action="../Control/userManagementControl.php"
                  method="POST">

                <table id="addUserTable">

                    <tr>

                        <td>

                            <label>Full Name</label>

                            <input type="text" name="name">

                            <span class="error">
                                <?php echo htmlspecialchars($errors["name"] ?? ""); ?>
                            </span>

                        </td>

                        <td>

                            <label>Username</label>

                            <input type="text" name="username">

                            <span class="error">
                                <?php echo htmlspecialchars($errors["username"] ?? ""); ?>
                            </span>

                        </td>

                    </tr>


                    <tr>

                        <td>

                            <label>Email</label>

                            <input type="email" name="email">

                            <span class="error">
                                <?php echo htmlspecialchars($errors["email"] ?? ""); ?>
                            </span>

                        </td>

                        <td>

                            <label>Password</label>

                            <input type="password" name="password">

                            <span class="error">
                                <?php echo htmlspecialchars($errors["password"] ?? ""); ?>
                            </span>

                        </td>

                    </tr>


                    <tr>

                        <td>

                            <label>Phone Number</label>

                            <input type="text" name="phone">

                            <span class="error">
                                <?php echo htmlspecialchars($errors["phone"] ?? ""); ?>
                            </span>

                        </td>

                        <td>

                            <label>Role</label>

                            <select name="role">

                                <option value="">Select Role</option>

                                <option value="Customer">
                                    Customer
                                </option>

                                <option value="Supervisor">
                                    Supervisor
                                </option>

                                <option value="Service Provider">
                                    Service Provider
                                </option>

                            </select>

                            <span class="error">
                                <?php echo htmlspecialchars($errors["role"] ?? ""); ?>
                            </span>

                        </td>

                    </tr>

                </table>


                <button type="submit"
                        name="addUser"
                        class="primary-btn">
                    Add User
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
