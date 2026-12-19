
<?php

session_start();

$errors = $_SESSION["login_errors"] ?? [];

unset($_SESSION["login_errors"]);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Page</title>

    <link rel="stylesheet" href="../CSS/Login.css">

</head>

<body>

    <div class="container">


        <!-- LEFT SECTION -->

        <div class="left">

            <h1>
                Smart Home Maintenance System
            </h1>

            <p>
                Welcome back! We are so happy to have you here.
                It's great to see you again.
                We hope you had a safe and enjoyable time away.
            </p>

        </div>


        <!-- RIGHT SECTION -->

        <div class="right">

            <form action="../Control/LoginControl.php"
                  method="POST"
                  novalidate>

                <h2>Login Here</h2>


                <!-- EMAIL -->

                <label for="email">
                    Email Address:
                </label>

                <br>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    value="<?php echo htmlspecialchars($_COOKIE["admin_email"] ?? ""); ?>"
                >

                <span style="color:red">
                    <?php echo htmlspecialchars($errors["email"] ?? ""); ?>
                </span>

                <br><br>


                <!-- PASSWORD -->

                <label for="password">
                    Password:
                </label>

                <br>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                >

                <span style="color:red">
                    <?php echo htmlspecialchars($errors["password"] ?? ""); ?>
                </span>

                <br><br>


                <!-- LOGIN ERROR -->

                <span style="color:red">
                    <?php echo htmlspecialchars($errors["login"] ?? ""); ?>
                </span>

                <br>


                <!-- REMEMBER ME -->

                <div class="remember">

                    <input
                        type="checkbox"
                        name="remember"
                        value="yes"
                        <?php
                        if (isset($_COOKIE["admin_email"])) {
                            echo "checked";
                        }
                        ?>
                    >

                    Remember Me

                </div>


                <!-- LOGIN BUTTON -->

                <button type="submit"
                        name="login"
                        class="button">

                    Login

                </button>


                <!-- LINKS -->

                <div class="links">

                    <a href="Registration.php">
                        Create Admin Account
                    </a>

                    <a href="HomePage.php">
                        Home
                    </a>

                </div>

            </form>

        </div>

    </div>

</body>

</html>
