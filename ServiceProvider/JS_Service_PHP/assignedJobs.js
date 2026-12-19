// Search Jobs

let searchButton = document.getElementById("searchButton");

let searchJob = document.getElementById("searchJob");

let statusFilter = document.getElementById("statusFilter");


// Display Jobs

function displayJobs() {

    let jobRows = document.getElementById("jobTable").getElementsByTagName("tr");

    let searchValue = searchJob.value.toLowerCase();

    let filterValue = statusFilter.value;

    let count = 0;

    for (let i = 0; i < jobRows.length; i++) {

        let rowText = jobRows[i].innerHTML.toLowerCase();

        let jobStatus = jobRows[i].getElementsByTagName("td")[5].innerText.trim();

        let searchMatch = rowText.includes(searchValue);

        let statusMatch = filterValue == "all" || jobStatus == filterValue;

        if (searchMatch && statusMatch) {

            jobRows[i].style.display = "";

            count++;

        }

        else {

            jobRows[i].style.display = "none";

        }

    }


    // No Jobs Message

    let noJobs = document.getElementById("noJobs");

    if (jobRows.length == 0) {

        noJobs.innerHTML = "No assigned jobs available.";

        noJobs.style.display = "block";

    }

    else if (count == 0) {

        noJobs.innerHTML = "No matching jobs found.";

        noJobs.style.display = "block";

    }

    else {

        noJobs.style.display = "none";

    }

}


// Search Button

searchButton.addEventListener("click", function() {

    displayJobs();

});


// Search While Typing

searchJob.addEventListener("keyup", function() {

    displayJobs();

});


// Filter Jobs by Status

statusFilter.addEventListener("change", function() {

    displayJobs();

});


// Update Job Summary

function updateSummary() {

    let jobRows = document.getElementById("jobTable").getElementsByTagName("tr");

    let total = jobRows.length;

    let pending = 0;

    for (let i = 0; i < jobRows.length; i++) {

        let jobStatus = jobRows[i].getElementsByTagName("td")[5].innerText.trim();

        if (jobStatus == "Pending") {

            pending++;

        }

    }

    document.getElementById("totalJobs").innerHTML = total;

    document.getElementById("pendingJobs").innerHTML = pending;

}


// View Job Details

let jobTable = document.getElementById("jobTable");

jobTable.addEventListener("click", function(event) {

    if (event.target.className == "view-btn") {

        let jobID = event.target.getAttribute("data-job-id");

        document.getElementById("viewMessage").innerHTML =
            "Selected Job ID: " + jobID +
            ". Please visit the Job Details page to view complete information.";

    }

});


// Logout Confirmation

let logoutButton = document.getElementsByClassName("logout")[0];

logoutButton.addEventListener("click", function(event) {

    event.preventDefault();

    let logoutMessage = document.getElementById("logoutMessage");

    logoutMessage.innerHTML =
        '<div class="logout-box">' +
        '<p>Are you sure you want to logout?</p>' +
        '<button id="confirmLogout">Yes, Logout</button>' +
        '<button id="cancelLogout">Cancel</button>' +
        '</div>';


    // Confirm Logout

    document.getElementById("confirmLogout").addEventListener("click", function() {

        window.location.href = "login.html";

    });


    // Cancel Logout

    document.getElementById("cancelLogout").addEventListener("click", function() {

        logoutMessage.innerHTML = "";

    });

});


// Initial Display

updateSummary();

displayJobs();