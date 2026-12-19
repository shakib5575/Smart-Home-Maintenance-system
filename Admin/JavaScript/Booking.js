
function updateBooking(id, status) {

    var xttp = new XMLHttpRequest();

    xttp.onreadystatechange = function() {

        if (this.readyState == 4 && this.status == 200) {

            let jsonobj = JSON.parse(this.responseText);

            let message = document.getElementById("message");

            if (jsonobj.success == true) {

                document.getElementById("status_" + id).innerHTML = jsonobj.status;

                message.style.color = "green";

            }
            else {

                message.style.color = "red";

            }

            message.innerHTML = jsonobj.message;

        }

    };

    xttp.open(
        "GET",
        "../Control/BookingManagementControl.php?id=" + id + "&status=" + encodeURIComponent(status),
        true
    );

    xttp.send();

}
