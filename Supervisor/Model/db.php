<?php
class mydb
{
    function openConn()
    {
        return new mysqli("localhost", "root", "", "smart_home");
    }

    function insertSupervisor(
        $conn,
        $table,
        $username,
        $email,
        $password,
        $full_name,
        $gender,
        $dob,
        $phone,
        $address,
        $service_type,
        $experience,
        $service_area,
        $portfolio,
        $profile_photo,
        $nid_certificate
    ) {
        $sql = "INSERT INTO $table (username, email, password, full_name, gender, dob, phone, address, service_type, experience, service_area, portfolio, profile_photo, nid_certificate)
        VALUES ('$username', '$email', '$password', '$full_name', '$gender', '$dob', '$phone', '$address', '$service_type', '$experience', '$service_area', '$portfolio', '$profile_photo', '$nid_certificate')";
        return $conn->query($sql);
    }

    function insertBooking($conn, $table, $booking_id, $customer, $service, $booking_date, $status)
    {
        $sql = "INSERT INTO $table (booking_id, customer, service, provider, booking_date, status)
        VALUES ('$booking_id', '$customer', '$service', '', '$booking_date', '$status')";
        return $conn->query($sql);
    }

    function insertAssignedBooking($conn, $table, $booking_id, $customer, $service, $provider, $booking_date, $status)
    {
        $sql = "INSERT INTO $table (booking_id, customer, service, provider, booking_date, status)
        VALUES ('$booking_id', '$customer', '$service', '$provider', '$booking_date', '$status')";
        return $conn->query($sql);
    }

    function insertProvider($conn, $table, $name, $service_area, $availability)
    {
        $sql = "INSERT INTO $table (name, service_area, availability)
        VALUES ('$name', '$service_area', '$availability')";
        return $conn->query($sql);
    }

    public function checkLogin($conn, $table, $email, $password)
    {
        $sql = "SELECT * FROM $table WHERE email='$email'";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                if (password_verify($password, $row["password"])) {
                    return true;
                }
            }
        }

        return false;
    }

    function getSupervisorByEmail($conn, $table, $email)
    {
        $sql = "SELECT * FROM $table WHERE email='$email'";
        return $conn->query($sql);
    }

    function searchSupervisorByName($conn, $table, $name)
    {
        $sql = "SELECT * FROM $table WHERE full_name='$name'";
        return $conn->query($sql);
    }

    function countByStatus($conn, $table, $status)
    {
        $sql = "SELECT COUNT(*) AS total FROM $table WHERE status='$status'";
        return $conn->query($sql);
    }

    function getBookingsByStatus($conn, $table, $status)
    {
        $sql = "SELECT * FROM $table WHERE status='$status'";
        return $conn->query($sql);
    }

    function assignProvider($conn, $table, $booking_id, $provider, $status)
    {
        $sql = "UPDATE $table SET provider='$provider', status='$status' WHERE booking_id='$booking_id'";
        return $conn->query($sql);
    }

    function getAssignedBookings($conn, $table)
    {
        $sql = "SELECT * FROM $table WHERE status != 'New'";
        return $conn->query($sql);
    }

    function getBookingById($conn, $table, $booking_id)
    {
        $sql = "SELECT * FROM $table WHERE booking_id='$booking_id'";
        return $conn->query($sql);
    }

    function searchBooking($conn, $table, $key)
    {
        $sql = "SELECT * FROM $table WHERE booking_id LIKE '%$key%' OR customer LIKE '%$key%' LIMIT 1";
        return $conn->query($sql);
    }

    function updateBookingStatus($conn, $table, $booking_id, $status)
    {
        $sql = "UPDATE $table SET status='$status' WHERE booking_id='$booking_id'";
        return $conn->query($sql);
    }

    function deleteBooking($conn, $table, $booking_id)
    {
        $sql = "DELETE FROM $table WHERE booking_id='$booking_id'";
        return $conn->query($sql);
    }

    function getAvailableProviders($conn, $table)
    {
        $sql = "SELECT * FROM $table WHERE availability='Available'";
        return $conn->query($sql);
    }

    function getAllProviders($conn, $table)
    {
        $sql = "SELECT * FROM $table";
        return $conn->query($sql);
    }

    function updateProviderAvailability($conn, $table, $provider_id, $availability)
    {
        $sql = "UPDATE $table SET availability='$availability' WHERE id='$provider_id'";
        return $conn->query($sql);
    }

    function closeConn($conn)
    {
        $conn->close();
    }
}
?>
