<?php include "../control/Customer_Reg_Control.php" ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>

    <link rel="stylesheet" href="../CSS/registration.css">
</head>
<body>

    <div class="container">

        <form  action="" method="post" onsubmit="return validationForm()" novalidate>
            <h2>Registration Form</h2>
            <p>Fill out the form carefully for registration</p>

            <label for="fname">First Name:</label>
            <br>
            <input type="text" id="fname" name="fname" placeholder="Enter your first name">
            <p id="fnameErr" style="color:red">
                <?php echo $fnameError; ?>
            </p>
            

            <label for="lname">Last Name:</label>
            <br>
            <input type="text" id="lname" name="lname" placeholder="Enter your last name">
            <p id="lnameErr" style="color:red">
                <?php echo $lnameError; ?>
            </p>
            

            <label for="email">Email Address:</label>
            <br>
            <input type="email" id="email" name="email" placeholder="Example@gmail.com">
            <p id="emailErr" style="color:red">
                <?php echo $emailError; ?>
            </p>


            <label for="phone">Phone Number:</label>
            <br>
            <input type="tel" id="phone" name="phone" placeholder="01XXXXXXXXX">
            <p id="phoneErr" style="color:red">
                <?php echo $phoneError; ?>
            </p>

            <label>Address:</label>
            <br>
            <textarea id="address" name="address" rows="3" cols="30" placeholder="Enter your address"></textarea>
            <p id="addressErr" style="color:red">
                <?php echo $addressError; ?>
            </p>

            <label for="password">Password:</label>
            <br>
            <input type="password" id="password" name="password" placeholder="password ">
            <p id="passwordErr" style="color:red">
                <?php echo $passwordError; ?>
            </p>

            <label for="password">Confirm Password:</label>
            <br>
            <input type="password" id="confirmpassword" name="confirmpassword" placeholder="Repeat your password">
            <p id="confirmPasswordErr" style="color:red">
                <?php echo $confirmPasswordError; ?>
            </p>

            <div class="remember">
                <input type="checkbox" id="terms" name="terms">
                <label for="terms"> I agree to the Terms and Conditions </label>
                
            </div>
            <p id="termsErr" style="color:red">
                <?php echo $termsError; ?>
            </p>
            

            <input type="submit" name="submit" value="SIGN UP" class="button">
            

            <br>
            <hr>
            <p>Already have an account?</p>
            <div class="links">
                <a href="Login.php">Login Here</a>
                <a href="homepage.php">Back to Home</a>
            </div>

        </form>
    </div>

    <script src="../JavaScript/CustomerReg.js"></script>
</body>
</html>