<?php
include "../control/service_registration_control.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Service Provider Registration</title>

    <link rel="stylesheet" href="../CSS_Service_PHP/service_Provider_Reg.css">
</head>

<body>

    <div class="page-header">
        <h1>Smart Home Maintenance System</h1>
        <h2>Service Provider Registration</h2>
    </div>

    <!-- Success Message -->
    <?php if (!empty($success)): ?>

        <p class="success-message">
            <?php echo htmlspecialchars($success); ?>
        </p>

    <?php endif; ?>


    <!-- Registration Form -->
    <form class="registration-form"
          method="POST"
          action=""
          enctype="multipart/form-data"
          novalidate>

        <fieldset class="form-section1">

            <legend>Personal Information</legend>

            <label for="name">Full Name:</label><br>

            <input type="text"
                   id="name"
                   name="name"
                   placeholder="Enter your full name"
                   value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">

            <br><br>

            <p id="nameError">
                <?php echo htmlspecialchars($errors["name"] ?? ''); ?>
            </p>


            <label for="profilePicture">Profile Picture:</label><br>

            <input type="file"
                   id="profilePicture"
                   name="profilePicture"
                   accept=".jpg,.jpeg,.png">

            <br><br>

            <p id="pictureError">
                <?php echo htmlspecialchars($errors["picture"] ?? ''); ?>
            </p>


            <label for="email">Email:</label><br>

            <input type="email"
                   id="email"
                   name="email"
                   placeholder="Enter your email"
                   value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">

            <br><br>

            <p id="emailError">
                <?php echo htmlspecialchars($errors["email"] ?? ''); ?>
            </p>


            <label for="mobile">Mobile Number:</label><br>

            <input type="tel"
                   id="mobile"
                   name="mobile"
                   placeholder="Enter your mobile number"
                   value="<?php echo htmlspecialchars($_POST['mobile'] ?? ''); ?>">

            <br><br>

            <p id="mobileError">
                <?php echo htmlspecialchars($errors["mobile"] ?? ''); ?>
            </p>


            <label for="dob">Date of Birth:</label><br>

            <input type="date"
                   id="dob"
                   name="dob"
                   value="<?php echo htmlspecialchars($_POST['dob'] ?? ''); ?>">

            <br><br>

            <p id="dobError">
                <?php echo htmlspecialchars($errors["dob"] ?? ''); ?>
            </p>


            <label for="nid">NID Number:</label><br>

            <input type="text"
                   id="nid"
                   name="nid"
                   placeholder="Provide your NID number"
                   value="<?php echo htmlspecialchars($_POST['nid'] ?? ''); ?>">

            <br><br>

            <p id="nidError">
                <?php echo htmlspecialchars($errors["nid"] ?? ''); ?>
            </p>


            <label>Gender:</label><br>

            <input type="radio"
                   id="male"
                   name="gender"
                   value="male"
                   <?php echo (($_POST['gender'] ?? '') == 'male') ? 'checked' : ''; ?>>

            <label for="male">Male</label>


            <input type="radio"
                   id="female"
                   name="gender"
                   value="female"
                   <?php echo (($_POST['gender'] ?? '') == 'female') ? 'checked' : ''; ?>>

            <label for="female">Female</label>


            <input type="radio"
                   id="other"
                   name="gender"
                   value="other"
                   <?php echo (($_POST['gender'] ?? '') == 'other') ? 'checked' : ''; ?>>

            <label for="other">Other</label>

            <br><br>

            <p id="genderError">
                <?php echo htmlspecialchars($errors["gender"] ?? ''); ?>
            </p>


            <label for="password">Password:</label><br>

            <input type="password"
                   id="password"
                   name="password">

            <br><br>

            <p id="passwordError">
                <?php echo htmlspecialchars($errors["password"] ?? ''); ?>
            </p>


            <label for="confirmPassword">Confirm Password:</label><br>

            <input type="password"
                   id="confirmPassword"
                   name="confirmPassword">

            <br><br>

            <p id="confirmPasswordError">
                <?php echo htmlspecialchars($errors["confirmPassword"] ?? ''); ?>
            </p>

        </fieldset>


        <br>


        <fieldset class="form-section2">

            <legend>Professional Information</legend>

            <label for="service">Service Category:</label>

            <p id="serviceError">
                <?php echo htmlspecialchars($errors["service"] ?? ''); ?>
            </p>

            <select id="service" name="service">

                <option value="">Select a service</option>

                <option value="plumbing"
                    <?php echo (($_POST['service'] ?? '') == 'plumbing') ? 'selected' : ''; ?>>
                    Plumbing
                </option>

                <option value="electricalServices"
                    <?php echo (($_POST['service'] ?? '') == 'electricalServices') ? 'selected' : ''; ?>>
                    Electrical Services
                </option>

                <option value="ac"
                    <?php echo (($_POST['service'] ?? '') == 'ac') ? 'selected' : ''; ?>>
                    AC Repair and Servicing
                </option>

                <option value="cleaning"
                    <?php echo (($_POST['service'] ?? '') == 'cleaning') ? 'selected' : ''; ?>>
                    Home Cleaning
                </option>

                <option value="painting"
                    <?php echo (($_POST['service'] ?? '') == 'painting') ? 'selected' : ''; ?>>
                    Painting
                </option>

                <option value="carpentary"
                    <?php echo (($_POST['service'] ?? '') == 'carpentary') ? 'selected' : ''; ?>>
                    Carpentry
                </option>

                <option value="repair"
                    <?php echo (($_POST['service'] ?? '') == 'repair') ? 'selected' : ''; ?>>
                    Appliance Repairing
                </option>

                <option value="other"
                    <?php echo (($_POST['service'] ?? '') == 'other') ? 'selected' : ''; ?>>
                    Other
                </option>

            </select>

            <br><br>


            <label for="experience">Years Of Experience:</label><br>

            <p id="experienceError">
                <?php echo htmlspecialchars($errors["experience"] ?? ''); ?>
            </p>

            <input type="number"
                   id="experience"
                   name="experience"
                   value="<?php echo htmlspecialchars($_POST['experience'] ?? ''); ?>">

            <br><br>


            <label for="description">Describe your skills:</label><br>

            <p id="descriptionError">
                <?php echo htmlspecialchars($errors["description"] ?? ''); ?>
            </p>

            <textarea id="description"
                      name="description"
                      placeholder="Describe your experience and skills"
                      rows="4"
                      cols="40"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>

            <br><br>

        </fieldset>


        <br>


        <fieldset class="form-section3">

            <legend>Address Information</legend>

            <label for="presentAddress">Present Address:</label><br>

            <textarea id="presentAddress"
                      name="presentAddress"
                      rows="3"
                      cols="30"
                      placeholder="Enter your present address"><?php echo htmlspecialchars($_POST['presentAddress'] ?? ''); ?></textarea>

            <br><br>

            <p id="presentAddressError">
                <?php echo htmlspecialchars($errors["presentAddress"] ?? ''); ?>
            </p>


            <label for="permanentAddress">Permanent Address:</label><br>

            <textarea id="permanentAddress"
                      name="permanentAddress"
                      rows="3"
                      cols="30"
                      placeholder="Enter your permanent address"><?php echo htmlspecialchars($_POST['permanentAddress'] ?? ''); ?></textarea>

            <br><br>

            <p id="permanentAddressError">
                <?php echo htmlspecialchars($errors["permanentAddress"] ?? ''); ?>
            </p>

        </fieldset>


        <br>


        <div class="checkbox">

            <input type="checkbox"
                   id="terms"
                   name="terms"
                   value="accepted"
                   <?php echo isset($_POST['terms']) ? 'checked' : ''; ?>>

            <label for="terms">
                I agree to the terms and conditions
            </label>

            <br><br>

        </div>

        <p id="termsError">
            <?php echo htmlspecialchars($errors["terms"] ?? ''); ?>
        </p>


        <div class="btn-grp">

            <button type="submit" id="registerBtn">
                Register
            </button>

            <button type="reset" id="clearBtn">
                Clear form
            </button>

        </div>

    </form>


    <p>
        Already Registered?
        <a href="Login.php">Login here</a>
    </p>


    <script src="../JS_Service_PHP/serviceProviderRegistration.js"></script>

</body>
</html>