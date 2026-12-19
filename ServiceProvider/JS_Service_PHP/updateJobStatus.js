// Update Job Status

let updateForm = document.getElementById("updateForm");

updateForm.addEventListener("submit", function(event) {

    event.preventDefault();

    let jobID = document.getElementById("jobID").value;

    let jobStatus = document.getElementById("jobStatus").value;

    let progress = document.getElementById("progress").value;

    let description = document.getElementById("description").value;

    let successMessage = document.getElementById("successMessage");


    // Check Job ID

    if (jobID == "") {

        successMessage.innerHTML = "Please select a Job ID.";
        successMessage.style.display = "block";

        return;

    }


    // Check Job Status

    if (jobStatus == "") {

        successMessage.innerHTML = "Please select a Job Status.";
        successMessage.style.display = "block";

        return;

    }


    // Check Progress

    if (progress == "" || progress < 0 || progress > 100) {

        successMessage.innerHTML = "Please enter progress between 0 and 100.";
        successMessage.style.display = "block";

        return;

    }


    // Completed Job Validation

    if (jobStatus == "Completed" && progress != 100) {

        successMessage.innerHTML = "A completed job must have 100% progress.";
        successMessage.style.display = "block";

        return;

    }


    // Other Status Validation

    if (jobStatus != "Completed" && progress == 100) {

        successMessage.innerHTML = "Please select Completed if the progress is 100%.";
        successMessage.style.display = "block";

        return;

    }


    // Check Description

    if (description.trim() == "") {

        successMessage.innerHTML = "Please enter the work description.";
        successMessage.style.display = "block";

        return;

    }


    // Success Message

    successMessage.innerHTML =
        "Job status updated successfully!";

    successMessage.style.display = "block";

});


// Reset Form Message

updateForm.addEventListener("reset", function() {

    document.getElementById("successMessage").innerHTML = "";

    document.getElementById("successMessage").style.display = "none";

});


// Logout Confirmation

let logoutButton = document.querySelector(".logout");

let logoutMessage = document.getElementById("logoutMessage");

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

    let confirmButton = document.getElementById("confirmLogout");

    confirmButton.addEventListener("click", function() {

        window.location.href = "login.html";

    });


    // Cancel Logout

    let cancelButton = document.getElementById("cancelLogout");

    cancelButton.addEventListener("click", function() {

        logoutMessage.innerHTML = "";

    });

});