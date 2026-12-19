<?php include "../Control/supervisorReg.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Supervisor Registration</title>
    <link rel="stylesheet" type="text/css" href="../CSS/supervisorReg.css">
</head>
<body>

<div class="navbar">
    <a href="supervisor_dashboard.php">Dashboard</a>
    <a href="supervisorReg.php">Supervisor Register</a>
    <a href="new_booking_requests.php">Requests</a>
    <a href="assigned_bookings.php">Bookings</a>
    <a href="service_providers.php">Providers</a>
</div>

<div class="box">
    <h1>Supervisor Registration</h1>
    <h2>Smart Home Service Management System</h2>

    <form action="" method="post" enctype="multipart/form-data" novalidate>

        <fieldset>
            <legend>Account Details</legend>

            <label for="username">Username:</label>
            <input type="text" id="username" name="username" placeholder="Enter username" onkeyup="usernameCheck()">
            <span id="usernameerror"><?php echo $usernameError; ?></span>
            <br><br>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" placeholder="Enter email" onkeyup="emailCheck()">
            <span id="emailerror"><?php echo $emailError; ?></span>
            <br><br>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" placeholder="Enter password" onkeyup="passwordCheck()">
            <span id="passworderror"><?php echo $passwordError; ?></span>
            <br><br>

            <label for="confirm_password">Confirm Password:</label>
            <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm password" onkeyup="confirmPasswordCheck()">
            <span id="confirmpassworderror"><?php echo $confirmPasswordError; ?></span>
        </fieldset>

        <fieldset>
            <legend>Personal Details</legend>

            <label for="full_name">Full Name:</label>
            <input type="text" id="full_name" name="full_name" placeholder="Enter full name" onkeyup="nameCheck()">
            <span id="nameerror" class="nameError"><?php echo $fullNameError; ?></span>
            <br><br>

            <label>Gender:</label>
            <input type="radio" id="male" name="gender" value="Male"> Male
            <input type="radio" id="female" name="gender" value="Female"> Female
            <span><?php echo $genderError; ?></span>
            <br><br>

            <label for="dob">Date of Birth:</label>
            <input type="date" id="dob" name="dob">
            <span><?php echo $dobError; ?></span>
            <br><br>

            <label for="phone">Phone:</label>
            <input type="tel" id="phone" name="phone" placeholder="Enter 11-digit phone" onkeyup="phoneCheck()">
            <span id="phoneerror"><?php echo $phoneError; ?></span>
            <br><br>

            <label for="address">Address:</label>
            <input type="text" id="address" name="address" placeholder="Enter address">
            <span><?php echo $addressError; ?></span>
        </fieldset>

        <fieldset>
            <legend>Service Details</legend>

            <label for="service_type">Service Type:</label>
            <select id="service_type" name="service_type">
                <option value="">-- Select --</option>
                <option value="Plumbing">Plumbing</option>
                <option value="Electrical Work">Electrical Work</option>
                <option value="AC Servicing">AC Servicing</option>
                <option value="Cleaning">Cleaning</option>
                <option value="Carpentry">Carpentry</option>
                <option value="Painting">Painting</option>
                <option value="Pest Control">Pest Control</option>
                <option value="Other Maintenance">Other Maintenance</option>
            </select>
            <span><?php echo $serviceTypeError; ?></span>
            <br><br>

            <label for="experience">Experience:</label>
            <select id="experience" name="experience">
                <option value="">-- Select --</option>
                <option value="0 Year">0 Year</option>
                <option value="1 Year">1 Year</option>
                <option value="2 Years">2 Years</option>
                <option value="3+ Years">3+ Years</option>
            </select>
            <span><?php echo $experienceError; ?></span>
            <br><br>

            <label for="service_area">Service Area:</label>
            <input type="text" id="service_area" name="service_area" placeholder="Enter service area">
            <span><?php echo $serviceAreaError; ?></span>
            <br><br>

            <label for="portfolio">Portfolio Link:</label>
            <input type="url" id="portfolio" name="portfolio" placeholder="https://...">
            <span><?php echo $portfolioError; ?></span>
        </fieldset>

        <fieldset>
            <legend>Documents</legend>

            <label for="profile_photo">Profile Photo:</label>
            <input type="file" id="profile_photo" name="profile_photo">
            <span><?php echo $photoError; ?></span>
            <br><br>

            <label for="nid_certificate">NID / Certificate:</label>
            <input type="file" id="nid_certificate" name="nid_certificate">
            <span><?php echo $nidError; ?></span>
        </fieldset>

        <fieldset>
            <legend>Confirmation</legend>
            <input type="checkbox" id="confirm" name="confirm" value="yes">
            I confirm that the information is accurate and I agree to the terms and conditions.
            <span><?php echo $confirmError; ?></span>
        </fieldset>

        <input type="submit" name="submit" value="Register">
        <input type="reset" value="Clear Form">

    </form>
</div>

<script src="../JavaScript/supervisorReg.js?v=3"></script>
</body>
</html>
