
<?php

session_start();

$errors = $_SESSION["registration_errors"] ?? [];

unset($_SESSION["registration_errors"]);

$successMessage = $_SESSION["registration_success"] ?? "";

unset($_SESSION["registration_success"]);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Registration</title>

    <link rel="stylesheet" href="../CSS/registration.css">

</head>

<body>

<table border="1" align="center">

    <tr>

        <td width="40%" align="center">

            <h1>Smart Home</h1>
            <h2>Maintenance System</h2>

            <br><br>

            <p>
                Register as an admin to manage users,
                services and system.
            </p>

        </td>

        <td width="60%">

            <h3>Admin Registration</h3>

            <p>
                Fill in the details below to create
                your admin account.
            </p>

            <form
                action="../Control/RegistrationControl.php"
                method="POST"
                enctype="multipart/form-data"
                onsubmit="return validationForm()"
                novalidate
            >

                <!-- NAME -->

                <label>Full Name <span class="star">*</span></label><br>

                <input type="text" id="name" name="name"
                size="45" placeholder="Enter your full name">

                <div class="error" id="nameError">
                    <?php echo htmlspecialchars($errors["name"] ?? ""); ?>
                </div>

                <br><br>

                <!-- EMAIL -->

                <label>Email Address <span class="star">*</span></label><br>

                <input type="email" id="email" name="email"
                size="45" placeholder="Enter your email address">

                <div class="error" id="emailError">
                    <?php echo htmlspecialchars($errors["email"] ?? ""); ?>
                </div>

                <br>

                <!-- PHONE -->

                <label>Phone Number <span class="star">*</span></label><br>

                <input type="tel" id="phone" name="phone"
                size="45" placeholder="Enter your phone number">

                <div class="error" id="phoneError">
                    <?php echo htmlspecialchars($errors["phone"] ?? ""); ?>
                </div>

                <br>

                <!-- USERNAME -->

                <label>Username <span class="star">*</span></label><br>

                <input type="text" id="username" name="username"
                size="45" placeholder="Create a username">

                <div class="error" id="usernameError">
                    <?php echo htmlspecialchars($errors["username"] ?? ""); ?>
                </div>

                <br>

                <!-- PASSWORD -->

                <label>Password <span class="star">*</span></label><br>

                <input type="password" id="password" name="password"
                size="45" placeholder="Create a password">

                <div class="error" id="passwordError">
                    <?php echo htmlspecialchars($errors["password"] ?? ""); ?>
                </div>

                <br>

                <input type="checkbox" onclick="showPassword()">
                Show Password

                <br><br>

                <!-- CONFIRM PASSWORD -->

                <label>Confirm Password <span class="star">*</span></label><br>

                <input type="password" id="confirmpassword"
                name="confirmpassword" size="45"
                placeholder="Confirm your password">

                <div class="error" id="confirmpasswordError">
                    <?php echo htmlspecialchars($errors["confirmpassword"] ?? ""); ?>
                </div>

                <br>

                <input type="checkbox" onclick="showConfirmPassword()">
                Show Password

                <br><br>

                <!-- SECURITY CODE -->

                <label>Admin Security Code <span class="star">*</span></label><br>

                <input type="text" id="code" name="code"
                size="45" placeholder="Enter admin security code">

                <div class="error" id="codeError">
                    <?php echo htmlspecialchars($errors["code"] ?? ""); ?>
                </div>

                <br>

                <!-- NID PHOTO -->

                <label>NID Card Photo <span class="star">*</span></label><br>

                <input type="file" id="nid" name="nid"
                accept="image/jpeg,image/png">

                <div class="error" id="nidError">
                    <?php echo htmlspecialchars($errors["nid"] ?? ""); ?>
                </div>

                <br>

                <!-- SUBMIT -->

                <input type="submit" name="submit"
                value="Create Admin Account">

                <div id="message">
                    <?php echo htmlspecialchars($successMessage); ?>
                </div>

                <br>

            </form>

            <p>
                Already have an account?
                <a href="Login.php">Login</a>
            </p>

            <a href="HomePage.php">Home</a>

            <br><br>

        </td>

    </tr>

</table>

<script src="../JavaScript/registration.js"></script>

</body>
</html>
