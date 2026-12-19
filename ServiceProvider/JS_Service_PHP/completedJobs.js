// Search Jobs

let searchButton = document.getElementById("searchButton");

searchButton.addEventListener("click", function() {

    let searchValue = document.getElementById("searchInput").value.toLowerCase();

    let table = document.getElementById("jobTable");

    let rows = table.getElementsByTagName("tr");

    let found = false;

    for (let i = 0; i < rows.length; i++) {

        let rowText = rows[i].innerText.toLowerCase();

        if (rowText.includes(searchValue)) {

            rows[i].style.display = "";

            found = true;

        } else {

            rows[i].style.display = "none";

        }

    }

    if (searchValue === "") {
        found = rows.length > 0;
    }

    if (rows.length === 0) {
        found = false;
    }

    if (found) {

        document.getElementById("message").innerHTML = "";

    } else {

        document.getElementById("message").innerHTML =
            "No matching completed jobs found.";

    }

});


// Update Summary

function updateSummary() {

    let table = document.getElementById("jobTable");

    let rows = table.getElementsByTagName("tr");

    let totalJobs = rows.length;

    let monthlyJobs = 0;

    let currentDate = new Date();

    for (let i = 0; i < rows.length; i++) {

        let completedDate = rows[i].cells[4].innerText;

        let jobDate = new Date(completedDate);

        if (
            !isNaN(jobDate.getTime()) &&
            jobDate.getMonth() === currentDate.getMonth() &&
            jobDate.getFullYear() === currentDate.getFullYear()
        ) {

            monthlyJobs++;

        }

    }

    document.getElementById("totalJobs").innerHTML = totalJobs;

    document.getElementById("monthlyJobs").innerHTML = monthlyJobs;

    document.getElementById("satisfaction").innerHTML = "N/A";


    if (totalJobs === 0) {

        document.getElementById("noJobs").style.display = "block";

    } else {

        document.getElementById("noJobs").style.display = "none";

    }

}


// View Job Details

let jobTable = document.getElementById("jobTable");

jobTable.addEventListener("click", function(event) {

    if (event.target.className === "view-btn") {

        let jobID = event.target.getAttribute("data-job-id");

        if (jobID !== null && jobID !== "") {

            document.getElementById("message").innerHTML =
                "Selected Job ID: " + jobID;

        }

    }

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


// Initial Summary

updateSummary();