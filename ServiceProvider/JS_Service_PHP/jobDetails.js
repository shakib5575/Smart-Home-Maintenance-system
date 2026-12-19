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