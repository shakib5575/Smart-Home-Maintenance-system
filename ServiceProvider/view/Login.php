<?php

include "../control/Login_control.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Page</title>

    <link rel="stylesheet" href="../CSS_Service_PHP/login.css">

</head>

<body>

    <div class="container">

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


        <div class="right">

            <form action="" method="POST" novalidate>

                <h2>Login Here</h2>


                <!-- CSRF Protection -->
                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>"
                >


                <!-- Email -->
                <label for="email">
                    Email Address:
                </label>

                <br>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    value="<?php echo htmlspecialchars($email); ?>"
                >

                <span style="color:red">
                    <?php echo htmlspecialchars($emailErr); ?>
                </span>

                <br><br>


                <!-- Password -->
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
                    <?php echo htmlspecialchars($passwordErr); ?>
                </span>

                <br><br>


                <!-- Remember Me -->
                <div class="remember">

                    <input
                        type="checkbox"
                        id="Remember"
                        name="Remember"
                        value="yes"
                    >

                    <label for="Remember">
                        Remember me
                    </label>

                </div>

                <br>


                <!-- Login Button -->
                <input
                    type="submit"
                    name="submit"
                    value="Login"
                    class="button"
                >

                <br><br>


                <!-- Links -->
                <div class="links">

                    <a href="CustomerReg.php">
                        Don't have an account?
                    </a>

                    <a href="">
                        Forgot password?
                    </a>

                </div>

            </form>

        </div>

    </div>

</body>

</html>