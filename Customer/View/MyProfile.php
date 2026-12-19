<?php 
include "../control/My_Profile_Control.php" 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>

    <link rel="stylesheet" href="../CSS/MyProfile.css">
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

            <a href="MyProfile.php" class="active">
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

            <h2>My Profile</h2>

            <div class="profile">
                👤 Customer
            </div>

        </header>


        <!-- Welcome Section -->

        <div class="welcome-section">

            <h2>Personal Information</h2>

            <p>
                View and update your personal information
                to keep your account details up to date.
            </p>

        </div>


        <!-- Profile Section -->

        <div class="profile-section">


            <!-- Profile Header -->

            <div class="profile-header">

                <div class="profile-icon">
                    👤
                </div>

                <div class="profile-info">

                    <h2><?php echo htmlspecialchars($row["fname"] . " " . $row["lname"]); ?></h2>

                    <p>Customer Account</p>

                </div>

            </div>


            <!-- Profile Form -->

            <form action="" method="post" onsubmit="return validationForm()" novalidate>


                <input type="hidden" name="profile_token"
                        value="<?php echo $_SESSION["profile_token"]; ?>">

                    <?php
                    if (isset($_GET["updated"])) {
                        echo "<p style='color:green'>Profile updated successfully.</p>";
                    }
                    ?>

                    <p style="color:red">
                        <?php echo $updateError; ?>
                    </p>


                <h3>Personal Details</h3>

                <div class="form-container">


                    <!-- First Name -->

                    <div class="form-group">

                        <label for="fname">First Name:</label>

                        <input
                            type="text"
                            id="fname"
                            name="fname"
                            value="<?php echo htmlspecialchars($fname); ?>"
                            placeholder="Enter your first name">

                            <p id="fnameErr" style="color:red">
                                <?php echo $fnameError; ?>
                            </p>

                    </div>


                    <!-- Last Name -->

                    <div class="form-group">

                        <label for="lname">Last Name:</label>

                        <input
                            type="text"
                            id="lname"
                            name="lname"
                            value="<?php echo htmlspecialchars($lname); ?>"
                            placeholder="Enter your last name">

                            <p id="lnameErr" style="color:red">
                                <?php echo $lnameError; ?>
                            </p>

                    </div>


                    <!-- Email -->

                    <div class="form-group">

                        <label for="email">Email Address:</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="<?php echo htmlspecialchars($email); ?>"
                            placeholder="Enter your email">

                            <p id="emailErr" style="color:red">
                                <?php echo $emailError; ?>
                            </p>

                    </div>


                    <!-- Phone -->

                    <div class="form-group">

                        <label for="phone">Phone Number:</label>

                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            value="<?php echo htmlspecialchars($phone); ?>"
                            placeholder="Enter your phone number">

                             <p id="phoneErr" style="color:red">
                                <?php echo $phoneError; ?>
                             </p>

                    </div>


                    <!-- Address -->

                    <div class="form-group full-width">

                        <label for="address">Address:</label>

                        <textarea
                            id="address"
                            name="address"
                            rows="3"
                            placeholder="Enter your address"><?php echo htmlspecialchars($address); ?></textarea>

                             <p id="addressErr" style="color:red">
                                <?php echo $addressError; ?>
                             </p>

                    </div>


                </div>


                <!-- Form Button -->

                <div class="form-buttons">

                    <input
                        type="submit" name="submit"
                        value="Update Profile"
                        class="button">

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

     <script src="../JavaScript/MyProfile.js"></script>

</body>
</html>