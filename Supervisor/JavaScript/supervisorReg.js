function usernameCheck() {
    let usertext = document.getElementById("username").value;
    if (usertext.length < 4 || usertext == "") {
        document.getElementById("usernameerror").innerHTML = "Username must be at least 4 characters";
        return false;
    } else {
        document.getElementById("usernameerror").innerHTML = "";
        return true;
    }
}

function emailCheck() {
    let emailtext = document.getElementById("email").value;
    if (emailtext == "" || emailtext.indexOf("@") == -1 || emailtext.indexOf(".") == -1) {
        document.getElementById("emailerror").innerHTML = "Email is not valid";
        return false;
    } else {
        document.getElementById("emailerror").innerHTML = "";
        return true;
    }
}

function passwordCheck() {
    let passtext = document.getElementById("password").value;
    if (passtext.length < 8 || passtext == "") {
        document.getElementById("passworderror").innerHTML = "Password must be at least 8 characters";
        return false;
    } else {
        document.getElementById("passworderror").innerHTML = "";
        return true;
    }
}

function confirmPasswordCheck() {
    let passtext = document.getElementById("password").value;
    let confirmpass = document.getElementById("confirm_password").value;
    if (confirmpass == "" || confirmpass != passtext) {
        document.getElementById("confirmpassworderror").innerHTML = "Passwords do not match";
        return false;
    } else {
        document.getElementById("confirmpassworderror").innerHTML = "";
        return true;
    }
}

function nameCheck() {
    let nametext = document.getElementById("full_name").value;
    if (nametext.length < 4 || nametext == "") {
        document.getElementById("nameerror").innerHTML = "Name is not valid";
        return false;
    } else {
        document.getElementById("nameerror").innerHTML = "";
        return true;
    }
}

function phoneCheck() {
    let phonetext = document.getElementById("phone").value;
    if (phonetext.length != 11 || isNaN(phonetext)) {
        document.getElementById("phoneerror").innerHTML = "Phone must be exactly 11 digits";
        return false;
    } else {
        document.getElementById("phoneerror").innerHTML = "";
        return true;
    }
}

function loaddata() {
    var xttp = new XMLHttpRequest();
    let searchdata = document.getElementById("searchkey").value;

    xttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            if (this.responseText.trim() == "no data found" || searchdata == "") {
                document.getElementById("search_msg").innerHTML = "No booking found";
                document.getElementById("res_booking_id").innerHTML = "";
                document.getElementById("res_customer").innerHTML = "";
                document.getElementById("res_service").innerHTML = "";
                document.getElementById("res_provider").innerHTML = "";
                document.getElementById("res_status").innerHTML = "";
            } else {
                let jsonobj = JSON.parse(this.responseText);

                document.getElementById("search_msg").innerHTML = "";
                document.getElementById("res_booking_id").innerHTML = "Booking ID: " + jsonobj.booking_id;
                document.getElementById("res_customer").innerHTML = "Customer: " + jsonobj.customer;
                document.getElementById("res_service").innerHTML = "Service: " + jsonobj.service;
                document.getElementById("res_provider").innerHTML = "Provider: " + jsonobj.provider;
                document.getElementById("res_status").innerHTML = "Status: " + jsonobj.status;
            }
        }
    };

    xttp.open("GET", "../Control/search_booking.php?searchkey=" + encodeURIComponent(searchdata), true);
    xttp.send();
}
