<?php

include "../control/Change_Password_Control.php" 

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>

    <link rel="stylesheet" href="../CSS/ChangePassword.css">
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

            <a href="MyBookings.php">
                📋 My Bookings
            </a>

            <a href="MyProfile.php">
                👤 My Profile
            </a>

            <a href="ChangePassword.php" class="active">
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

            <h2>Change Password</h2>

            <div class="profile">
                👤 Customer
            </div>

        </header>


        <!-- Welcome Section -->

        <div class="welcome-section">

            <h2>Update Your Password</h2>

            <p>
                Keep your account secure by updating
                your password regularly.
            </p>

        </div>


        <!-- Change Password Section -->

        <div class="password-section">

            <div class="password-icon">
                🔒
            </div>

            <h2>Change Password</h2>

            <p class="description">
                Enter your current password and choose a new password.
            </p>


            <!-- Password Form -->

            <form action="" method="post" novalidate>


                <?php
                if (isset($_GET["updated"])) {
                    echo "<p style='color:green'>Password updated successfully.</p>";
                }
                ?>

                <p style="color:red">
                    <?php echo $updateError; ?>
                </p>
                <!-- Current Password -->

                <label for="currentpassword">
                    Current Password:
                </label>

                <input
                    type="password"
                    id="currentpassword"
                    name="currentpassword"
                    placeholder="Enter your current password"
                    >
                    <p style="color:red">
                        <?php echo $currentPasswordError; ?>
                    </p>


                <!-- New Password -->

                <label for="newpassword">
                    New Password:
                </label>

                <input
                    type="password"
                    id="newpassword"
                    name="newpassword"
                    placeholder="Enter your new password"
                    >

                    <p style="color:red">
                        <?php echo $newPasswordError; ?>
                    </p>


                <!-- Confirm Password -->

                <label for="confirmpassword">
                    Confirm New Password:
                </label>

                <input
                    type="password"
                    id="confirmpassword"
                    name="confirmpassword"
                    placeholder="Confirm your new password"
                    >

                    <p style="color:red">
                        <?php echo $confirmPasswordError; ?>
                    </p>


                <!-- Form Buttons -->

                <div class="form-buttons">

                    <input
                        type="submit" name="submit"
                        value="Update Password"
                        class="button">

                    <a href="MyProfile.php" class="back-button">
                        Back to Profile
                    </a>

                </div>


            </form>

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