// Get HTML elements

let editButton = document.getElementById("editButton");
let saveButton = document.getElementById("saveButton");
let profileForm = document.getElementById("profileForm");
let message = document.getElementById("message");

let fullName = document.getElementById("fullName");
let mobile = document.getElementById("mobile");
let service = document.getElementById("service");
let experience = document.getElementById("experience");
let description = document.getElementById("description");
let presentAddress = document.getElementById("presentAddress");
let permanentAddress = document.getElementById("permanentAddress");

let profileUpload = document.getElementById("profileUpload");


// Edit Profile

editButton.addEventListener("click", function() {

    // Enable editable fields only

    fullName.disabled = false;
    mobile.disabled = false;
    service.disabled = false;
    experience.disabled = false;
    description.disabled = false;
    presentAddress.disabled = false;
    permanentAddress.disabled = false;

    // Enable profile picture upload

    profileUpload.disabled = false;

    // Enable save button

    saveButton.disabled = false;

    // Disable edit button after clicking

    editButton.disabled = true;

    message.innerHTML =
        "You can now edit your profile information.";

});


// Save Profile

profileForm.addEventListener("submit", function(event) {

    let name = fullName.value.trim();
    let mobileNumber = mobile.value.trim();
    let serviceCategory = service.value;
    let experienceYears = experience.value;
    let skillsDescription = description.value.trim();
    let currentAddress = presentAddress.value.trim();
    let permanentAddressValue = permanentAddress.value.trim();


    // Full Name Validation

    if (name == "") {

        event.preventDefault();
        message.innerHTML = "Full name is required.";

    }

    else if (name.length < 2 || name.length > 100) {

        event.preventDefault();
        message.innerHTML =
            "Name must contain 2 to 100 characters.";

    }

    else if (!/^[A-Za-z ]+$/.test(name)) {

        event.preventDefault();
        message.innerHTML =
            "Name can contain only letters and spaces.";

    }


    // Mobile Number Validation

    else if (!/^01[3-9][0-9]{8}$/.test(mobileNumber)) {

        event.preventDefault();
        message.innerHTML =
            "Enter a valid 11-digit Bangladeshi mobile number.";

    }


    // Service Category Validation

    else if (serviceCategory == "") {

        event.preventDefault();
        message.innerHTML =
            "Please select a service category.";

    }


    // Experience Validation

    else if (
        experienceYears == "" ||
        !/^[0-9]+$/.test(experienceYears) ||
        Number(experienceYears) < 0 ||
        Number(experienceYears) > 50
    ) {

        event.preventDefault();
        message.innerHTML =
            "Experience must be between 0 and 50 years.";

    }


    // Skills Description Validation

    else if (skillsDescription == "") {

        event.preventDefault();
        message.innerHTML =
            "Please describe your skills.";

    }

    else if (skillsDescription.length > 2000) {

        event.preventDefault();
        message.innerHTML =
            "Skills description cannot exceed 2000 characters.";

    }


    // Present Address Validation

    else if (currentAddress == "") {

        event.preventDefault();
        message.innerHTML =
            "Present address is required.";

    }

    else if (currentAddress.length > 1000) {

        event.preventDefault();
        message.innerHTML =
            "Present address cannot exceed 1000 characters.";

    }


    // Permanent Address Validation

    else if (permanentAddressValue == "") {

        event.preventDefault();
        message.innerHTML =
            "Permanent address is required.";

    }

    else if (permanentAddressValue.length > 1000) {

        event.preventDefault();
        message.innerHTML =
            "Permanent address cannot exceed 1000 characters.";

    }


    // If all validation passes, allow normal form submission.
    // PHP controller will validate again and update the database.

});


// Profile Picture Upload

profileUpload.addEventListener("change", function() {

    let file = profileUpload.files[0];

    if (file) {

        // Check image type

        if (
            file.type != "image/jpeg" &&
            file.type != "image/png"
        ) {

            message.innerHTML =
                "Only JPG and PNG images are allowed.";

            profileUpload.value = "";

        }

        // Check image size

        else if (file.size > 2 * 1024 * 1024) {

            message.innerHTML =
                "Image size must not exceed 2 MB.";

            profileUpload.value = "";

        }

        else {

            let imageURL = URL.createObjectURL(file);

            let profileImage =
                document.getElementById("profileImage");

            let defaultImage =
                document.getElementById("defaultImage");

            if (profileImage) {

                profileImage.src = imageURL;
                profileImage.style.display = "block";

            }

            if (defaultImage) {

                defaultImage.style.display = "none";

            }

            message.innerHTML =
                "Profile picture selected successfully.";

        }

    }

});


// Logout Confirmation

let logoutButton =
    document.getElementsByClassName("logout")[0];

let logoutMessage =
    document.getElementById("logoutMessage");

if (logoutButton && logoutMessage) {

    logoutButton.addEventListener("click", function(event) {

        event.preventDefault();

        logoutMessage.innerHTML = `
            <div class="logout-box">

                <p>Are you sure you want to logout?</p>

                <button type="button" id="confirmLogout">
                    Yes, Logout
                </button>

                <button type="button" id="cancelLogout">
                    Cancel
                </button>

            </div>
        `;


        // Confirm Logout

        let confirmButton =
            document.getElementById("confirmLogout");

        confirmButton.addEventListener("click", function() {

            window.location.href = logoutButton.href;

        });


        // Cancel Logout

        let cancelButton =
            document.getElementById("cancelLogout");

        cancelButton.addEventListener("click", function() {

            logoutMessage.innerHTML = "";

        });

    });

}