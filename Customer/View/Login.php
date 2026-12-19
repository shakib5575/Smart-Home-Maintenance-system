<?php include "../control/Login_control.php" ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>

    <link rel="stylesheet" href="../CSS/login.css">
</head>
<body>
    <div class="container"> 

        <div class="left">
            <h1>
                Smart Home Maintenance System
            </h1>
            <p>Welcome back! We are so happy to have you here.It's great to see you again.We hope you had a safe and enjoyable time away. </p>
        </div>

        <div class="right">
            <form action="" method="post" novalidate>
                <h2>Login Here</h2>
                <label for="email">Email Address:</label>
                <br>

                <input type="email" id="email" name="email"
                    value="<?php echo htmlspecialchars($email); ?>"
                    placeholder="Enter your email">
                <span style="color:red"><?php echo $emailErr;?></span>
                <br><br>
                
                <label for="password">Password:</label>
                <br>
                <input type="password" id="password" name="password" placeholder="Enter your password">
                <span style="color:red"><?php echo $passwordErr;?></span>

                <br><br>

                <div class="remember">
                     <input type="checkbox" id="Remember" name="Remember"
                     <?php if ($remember) echo "checked"; ?>>
                    <label for="Remember">Remember me</label>
                </div>
                <br>

                <input type="submit" name="submit" value="Login" class="button">
                <br><br>

                <div class="links">
                    <a href="CustomerReg.php">Don't have an account?</a>
                    <a href="">Forgot password?</a>
                </div>
            </form>
        </div>
    </div>
    
</body>
</html>
