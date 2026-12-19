<?php

include "../control/service_provider_profile_control.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Service Provider Profile</title>

    <link rel="stylesheet" href="../CSS_Service_PHP/serviceProviderProfile.css">

</head>


<body>

<div class="dashboard-container">


    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="logo">

            <h2>SHMS</h2>

            <p>Service Provider Panel</p>

        </div>


        <nav class="menu">

            <a href="serviceProviderDashboard.php">
                <span>▦</span> Dashboard
            </a>

            <a href="assignedJobs.php">
                <span>📋</span> Assigned Jobs
            </a>

            <a href="activeJobs.php">
                <span>⚙</span> Active Jobs
            </a>

            <a href="jobDetails.php">
                <span>📄</span> Job Details
            </a>

            <a href="updateJobStatus.php">
                <span>🔄</span> Update Job Status
            </a>

            <a href="completedJobs.php">
                <span>✔</span> Completed Jobs
            </a>

            <a href="serviceProviderProfile.php" class="active">
                <span>👤</span> My Profile
            </a>

        </nav>


        <!-- Logout Confirmation -->

        <div id="logoutMessage"></div>


        <a href="../control/logout_control.php" class="logout">

            <span>↪</span> Logout

        </a>

    </aside>


    <main class="main-content">


        <!-- TOPBAR -->

        <div class="topbar">

            <div>

                <h2>My Profile</h2>

            </div>


            <div class="provider-info">

                <div class="profile-icon">

                    <?php echo htmlspecialchars(
                        strtoupper(substr($providerName, 0, 1)),
                        ENT_QUOTES,
                        'UTF-8'
                    ); ?>

                </div>


                <span>

                    <?php echo htmlspecialchars(
                        $providerName,
                        ENT_QUOTES,
                        'UTF-8'
                    ); ?>

                </span>

            </div>

        </div>



        <!-- PAGE HEADING -->

        <div class="page-heading">

            <h1>My Profile</h1>

            <p>View and update your service provider information.</p>

        </div>


        <?php if ($successMessage !== "") { ?>

            <div class="success-message">

                <?php echo htmlspecialchars(
                    $successMessage,
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>

            </div>

        <?php } ?>


        <?php if ($errorMessage !== "") { ?>

            <div class="error-message">

                <?php echo htmlspecialchars(
                    $errorMessage,
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>

            </div>

        <?php } ?>



        <!-- PROFILE FORM -->

        <form
            id="profileForm"
            action=""
            method="POST"
            enctype="multipart/form-data"
        >

            <!-- CSRF TOKEN -->

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars(
                    $csrfToken,
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>"
            >


            <div class="profile-container">


                <!-- PROFILE CARD -->

                <div class="profile-card">


                    <!-- PROFILE PICTURE -->

                    <div class="profile-picture">

                        <?php if (!empty($provider["profile_picture"])) { ?>

                            <img
                                src="../<?php echo htmlspecialchars(
                                    $provider["profile_picture"],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ); ?>"
                                id="profileImage"
                                alt="Profile Picture"
                            >

                            <span id="defaultImage" style="display:none;">
                                SP
                            </span>

                        <?php } else { ?>

                            <img
                                src=""
                                id="profileImage"
                                alt="Profile Picture"
                                style="display:none;"
                            >

                            <span id="defaultImage">
                                SP
                            </span>

                        <?php } ?>

                    </div>


                    <h2 id="profileName">

                        <?php echo htmlspecialchars(
                            $formValues["name"],
                            ENT_QUOTES,
                            'UTF-8'
                        ); ?>

                    </h2>


                    <p>Service Provider</p>


                    <!-- PROFILE PICTURE UPLOAD -->

                    <input
                        type="file"
                        id="profileUpload"
                        name="profileUpload"
                        accept=".jpg,.jpeg,.png"
                        disabled
                    >
                    <label
                        for="profileUpload"
                        class="upload-btn"
                    >

                        Change Profile Picture

                    </label>

                </div>

                <!-- PROFILE DETAILS -->

                <div class="details-card">
                    <!-- PERSONAL INFORMATION -->

                    <h3>Personal Information</h3>


                    <div class="form-grid">

                        <!-- FULL NAME -->

                        <div class="form-group">

                            <label for="fullName">
                                Full Name
                            </label>

                            <input
                                type="text"
                                id="fullName"
                                name="fullName"
                                value="<?php echo htmlspecialchars(
                                    $formValues["name"],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ); ?>"
                                maxlength="100"
                                <?php echo $isEditing ? "" : "disabled"; ?>
                                required
                            >

                        </div>



                        <!-- EMAIL -->

                        <div class="form-group">

                            <label for="email">
                                Email Address
                            </label>

                            <input
                                type="email"
                                id="email"
                                value="<?php echo htmlspecialchars(
                                    $provider["email"],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ); ?>"
                                disabled
                            >

                        </div>

                        <!-- MOBILE -->

                        <div class="form-group">

                            <label for="mobile">
                                Mobile Number
                            </label>

                            <input
                                type="text"
                                id="mobile"
                                name="mobile"
                                value="<?php echo htmlspecialchars(
                                    $formValues["mobile"],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ); ?>"
                                maxlength="11"
                                <?php echo $isEditing ? "" : "disabled"; ?>
                                required
                            >

                        </div>

                        <!-- DATE OF BIRTH -->

                        <div class="form-group">

                            <label for="dob"> Date of Birth</label>

                            <input
                                type="date"
                                id="dob"
                                value="<?php echo htmlspecialchars(
                                    $provider["dob"],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ); ?>"
                                disabled
                            >

                        </div>

                        <!-- NID -->

                        <div class="form-group">

                            <label for="nid">
                                NID Number
                            </label>

                            <input
                                type="text"
                                id="nid"
                                value="<?php echo htmlspecialchars(
                                    $provider["nid"],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ); ?>"
                                disabled
                            >

                        </div>

                        <!-- GENDER -->

                        <div class="form-group">

                            <label for="gender">
                                Gender
                            </label>

                            <select id="gender" disabled>

                                <option value="male"
                                    <?php echo $provider["gender"] === "male" ? "selected" : ""; ?>>

                                    Male

                                </option>

                                <option value="female"
                                    <?php echo $provider["gender"] === "female" ? "selected" : ""; ?>>

                                    Female

                                </option>

                                <option value="other"
                                    <?php echo $provider["gender"] === "other" ? "selected" : ""; ?>>

                                    Other

                                </option>

                            </select>

                        </div>

                    </div>

                    <!-- PROFESSIONAL INFORMATION -->

                    <h3 class="professional-heading">
                        Professional Information
                    </h3>

                    <div class="form-grid">


                        <!-- SERVICE CATEGORY -->

                        <div class="form-group">

                            <label for="service">
                                Service Category
                            </label>

                            <select
                                id="service"
                                name="service"
                                <?php echo $isEditing ? "" : "disabled"; ?>
                                required
                            >

                                <option value="">
                                    Select Service
                                </option>

                                <option value="plumbing"
                                    <?php echo $formValues["service"] === "plumbing" ? "selected" : ""; ?>>

                                    Plumbing

                                </option>

                                <option value="electricalServices"
                                    <?php echo $formValues["service"] === "electricalServices" ? "selected" : ""; ?>>

                                    Electrical Services

                                </option>

                                <option value="ac"
                                    <?php echo $formValues["service"] === "ac" ? "selected" : ""; ?>>

                                    AC Services

                                </option>

                                <option value="cleaning"
                                    <?php echo $formValues["service"] === "cleaning" ? "selected" : ""; ?>>

                                    Cleaning

                                </option>

                                <option value="painting"
                                    <?php echo $formValues["service"] === "painting" ? "selected" : ""; ?>>

                                    Painting

                                </option>

                                <option value="carpentary"
                                    <?php echo $formValues["service"] === "carpentary" ? "selected" : ""; ?>>

                                    Carpentry

                                </option>

                                <option value="repair"
                                    <?php echo $formValues["service"] === "repair" ? "selected" : ""; ?>>

                                    Repair

                                </option>

                                <option value="other"
                                    <?php echo $formValues["service"] === "other" ? "selected" : ""; ?>>

                                    Other

                                </option>

                            </select>

                        </div>

                        <!-- EXPERIENCE -->

                        <div class="form-group">

                            <label for="experience">
                                Years of Experience
                            </label>

                            <input
                                type="number"
                                id="experience"
                                name="experience"
                                min="0"
                                max="50"
                                value="<?php echo htmlspecialchars(
                                    (string) $formValues["experience"],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ); ?>"
                                <?php echo $isEditing ? "" : "disabled"; ?>
                                required
                            >

                        </div>

                        <!-- DESCRIPTION -->

                        <div class="form-group full-width">

                            <label for="description">
                                Skills Description
                            </label>

                            <textarea
                                id="description"
                                name="description"
                                maxlength="2000"
                                <?php echo $isEditing ? "" : "disabled"; ?>
                                required
                            ><?php echo htmlspecialchars(
                                $formValues["description"],
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?></textarea>

                        </div>

                        <!-- PRESENT ADDRESS -->

                        <div class="form-group full-width">

                            <label for="presentAddress">
                                Present Address
                            </label>

                            <textarea
                                id="presentAddress"
                                name="presentAddress"
                                maxlength="1000"
                                <?php echo $isEditing ? "" : "disabled"; ?>
                                required
                            ><?php echo htmlspecialchars(
                                $formValues["present_address"],
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?></textarea>

                        </div>

                        <!-- PERMANENT ADDRESS -->

                        <div class="form-group full-width">

                            <label for="permanentAddress">
                                Permanent Address
                            </label>

                            <textarea
                                id="permanentAddress"
                                name="permanentAddress"
                                maxlength="1000"
                                <?php echo $isEditing ? "" : "disabled"; ?>
                                required
                            ><?php echo htmlspecialchars(
                                $formValues["permanent_address"],
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?></textarea>

                        </div>

                    </div>

                    <!--BUTTONS -->

                    <div class="button-group">

                        <button
                            type="button"
                            id="editButton"
                            <?php echo $isEditing ? "disabled" : ""; ?>
                        >

                            Edit Profile

                        </button>


                        <button
                            type="submit"
                            name="save"
                            id="saveButton"
                            <?php echo $isEditing ? "" : "disabled"; ?>
                        >

                            Save Changes

                        </button>

                    </div>

                    <div id="message"></div>


                </div>

            </div>

        </form>

    </main>

</div>


<script src="../JS_Service_PHP/serviceProviderProfile.js"></script>

</body>

</html>