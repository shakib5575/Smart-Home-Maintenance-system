let requestNumber = 0;

function filterBookings()
{
    let search = document.getElementById("search").value;
    let status = document.getElementById("statusFilter").value;

    let currentRequest = ++requestNumber;

    let xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function()
    {
        if (this.readyState == 4 && currentRequest == requestNumber)
        {
            if (this.status == 200)
            {
                let bookings = JSON.parse(this.responseText);

                let tbody = document.getElementById("bookingBody");

                tbody.innerHTML = "";

                if (bookings.length > 0)
                {
                    for (let i = 0; i < bookings.length; i++)
                    {
                        let booking = bookings[i];

                        let row = tbody.insertRow();

                        row.insertCell().textContent = "#" + booking.booking_id;
                        row.insertCell().textContent = booking.service_name;
                        row.insertCell().textContent = booking.booking_date;
                        row.insertCell().textContent = booking.service_date;
                        row.insertCell().textContent = booking.provider_name;

                        let statusClass = "pending";
                        let statusText = "Pending";

                        if (booking.status == "completed")
                        {
                            statusClass = "completed";
                            statusText = "Completed";
                        }
                        else if (booking.status == "in_progress")
                        {
                            statusClass = "progress";
                            statusText = "In Progress";
                        }
                        else if (booking.status == "cancelled")
                        {
                            statusClass = "cancelled";
                            statusText = "Cancelled";
                        }
                        else if (booking.status == "assigned")
                        {
                            statusText = "Assigned";
                        }

                        let statusSpan = document.createElement("span");

                        statusSpan.className = "status " + statusClass;
                        statusSpan.textContent = statusText;

                        row.insertCell().appendChild(statusSpan);


                        let viewButton = document.createElement("a");

                        viewButton.href = "BookingDetails.php?id=" +
                                          encodeURIComponent(booking.booking_id);

                        viewButton.className = "view-btn";
                        viewButton.textContent = "View";

                        row.insertCell().appendChild(viewButton);
                    }
                }
                else
                {
                    let row = tbody.insertRow();
                    let cell = row.insertCell();

                    cell.colSpan = 7;
                    cell.textContent = "No bookings found.";
                }
            }
            else
            {
                alert("Unable to load bookings.");
            }
        }
    };

    xhttp.open("GET", "../Control/Filter_Bookings_Control.php?search=" +
        encodeURIComponent(search) + "&status=" +
        encodeURIComponent(status), true);

    xhttp.send();
}