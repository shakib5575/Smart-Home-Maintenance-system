<?php

include "../control/Booking_Form_Control.php";

$selectedService = "";

if (isset($_GET['service'])) {
    $selectedService = $_GET['service'];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Form</title>

    <link rel="stylesheet" href="../CSS/BookingForm.css">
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

            <a href="BookService.php" class="active">
                🔧 Book a Service
            </a>

            <a href="MyBookings.php">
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

            <h2>Service Booking Form</h2>

            <div class="profile">
                👤 Customer
            </div>

        </header>


        <!-- Welcome Section -->

        <div class="welcome-section">

            <h2>Book Your Home Service</h2>

            <p>
                Please provide the necessary information
                to submit your service booking request.
            </p>

        </div>


        <!-- Booking Form Section -->

        <div class="booking-section">

            <h2>Booking Information</h2>

            <p class="description">
                Fill out the form carefully.
            </p>


            <form action="" method="post" onsubmit="return validationForm()" novalidate>


                <!-- Service Category -->

                <label for="service">Select Service:</label>
                <br>

                <select id="service" name="service" >

                    <option value="">Select a Service</option>

                    <option value="Plumbing"
                    <?php if ($selectedService == "Plumbing") echo "selected"; ?>>
                        Plumbing
                    </option>

                    <option value="Electrical"
                    <?php if ($selectedService == "Electrical") echo "selected"; ?>>
                        Electrical Services
                    </option>

                    <option value="AC"
                    <?php if ($selectedService == "AC") echo "selected"; ?>>
                        AC Servicing
                    </option>

                    <option value="Cleaning"
                    <?php if ($selectedService == "Cleaning") echo "selected"; ?>>
                        Home Cleaning
                    </option>

                    <option value="Appliance"
                    <?php if ($selectedService == "Appliance") echo "selected"; ?>>
                        Appliance Repair
                    </option>

                </select>
                <p id="serviceErr" style="color:red">
                    <?php echo $serviceError; ?>
                </p>

                <br><br>


                <!-- Problem Description -->

                <label for="description">Describe Your Problem:</label>
                <br>

                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    placeholder="Describe the service you need..."
                    ></textarea>
                    <p id="descriptionErr" style="color:red">
                        <?php echo $descriptionError; ?>
                    </p>

                <br><br>


                <!-- Booking Date -->

                <label for="date">Preferred Date:</label>
                <br>

                <input
                    type="date"
                    id="date"
                    name="date"
                    >
                    <p id="dateErr" style="color:red">
                        <?php echo $dateError; ?>
                    </p>

                <br><br>


                <!-- Booking Time -->

                <label for="time">Preferred Time:</label>
                <br>

                <input
                    type="time"
                    id="time"
                    name="time"
                    >
                    <p id="timeErr" style="color:red">
                        <?php echo $timeError; ?>
                    </p>

                <br><br>


                <!-- Service Address -->

                <label for="address">Service Address:</label>
                <br>

                <textarea
                    id="address"
                    name="address"
                    rows="3"
                    placeholder="Enter your service location..."
                    ></textarea>
                    <p id="addressErr" style="color:red">
                        <?php echo $addressError; ?>
                    </p>

                <br><br>


                <!-- Form Buttons -->

                <div class="form-buttons">

                    <a href="BookService.php" class="back-button">
                        Back
                    </a>

                    <input
                        type="submit" name="submit"
                        value="Submit Booking"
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

    <script src="../JavaScript/BookingForm.js"></script>

</body>
</html>