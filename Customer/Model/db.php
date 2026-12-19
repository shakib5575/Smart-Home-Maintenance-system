<?php

class mydb
{
    function openConn()
    {
        mysqli_report(MYSQLI_REPORT_OFF);

        $conn = new mysqli("localhost", "root", "", "smart_home_db");
        $conn->set_charset("utf8mb4");

        return $conn;
    }

    function insertUser($conn, $table, $fname, $lname, $email, $phone, $address, $password)
    {

        $sql = "INSERT INTO $table (fname, lname, email, phone, address, password, role, status)
        VALUES ('$fname', '$lname', '$email', '$phone', '$address', '$password', 'customer', 'active')";

        return $conn->query($sql);
    }

    public function checkLogin($conn, $table, $email, $password)
    {
            if ($table != "users") {
                return false;
            }

            $email = $conn->real_escape_string($email);

            $sql = "SELECT * FROM $table WHERE email='$email'";

            $result = $conn->query($sql);

            if ($result && $result->num_rows == 1) {
                $row = $result->fetch_assoc();

                if (password_verify($password, $row["password"])) {
                    return $row;
                }
            }

            return false;
    }

    function getUserByID($conn, $table, $id)
    {
            if ($table != "users") {
                return false;
            }

            $id = (int)$id;

            $sql = "SELECT * FROM $table WHERE user_id='$id'";

            return $conn->query($sql);
    }

    function getBookingSummary($conn, $id)
    {
            $id = (int)$id;

            $sql = "SELECT
                    COUNT(*) AS total,
                    COUNT(CASE WHEN status='completed' THEN 1 END) AS completed,
                    COUNT(CASE WHEN status='in_progress' THEN 1 END) AS progress,
                    COUNT(CASE WHEN status='cancelled' THEN 1 END) AS cancelled
                    FROM bookings
                    WHERE customer_id='$id'";

            return $conn->query($sql);
    }

    function getRecentBookings($conn, $id)
    {
            $id = (int)$id;

            $sql = "SELECT bookings.booking_id,
                        services.service_name,
                        bookings.created_at,
                        bookings.status
                    FROM bookings
                    INNER JOIN services
                    ON bookings.service_id = services.service_id
                    WHERE bookings.customer_id='$id'
                    ORDER BY bookings.booking_id DESC
                    LIMIT 3";

            return $conn->query($sql);
    }

    function getAllServices($conn, $table)
    {
        if ($table != "services") {
            return false;
        }

        $sql = "SELECT * FROM $table ORDER BY service_id ASC";

        return $conn->query($sql);
    }

    function getServiceByCode($conn, $table, $service)
    {
        if ($table != "services") {
            return false;
        }

        $service = $conn->real_escape_string($service);

        $sql = "SELECT * FROM $table WHERE service_code='$service'";

        return $conn->query($sql);
    }


    function insertBooking($conn, $table, $customer_id, $service_id,
                       $description, $date, $time, $address)
    {
        $customer_id = (int)$customer_id;
        $service_id = (int)$service_id;

        $description = $conn->real_escape_string($description);
        $address = $conn->real_escape_string($address);
        $date = $conn->real_escape_string($date);
        $time = $conn->real_escape_string($time);

        $sql = "INSERT INTO $table
        (customer_id, service_id, description, preferred_date,
        preferred_time, address, status)
        VALUES ('$customer_id','$service_id','$description','$date',
        '$time','$address','pending')";

        return $conn->query($sql);
    }

    function getMyBookings($conn, $table, $id)
    {
        $sql = "SELECT $table.*, services.service_name,
                CONCAT(users.fname, ' ', users.lname) AS provider_name
                FROM $table
                INNER JOIN services
                ON $table.service_id = services.service_id
                LEFT JOIN users
                ON $table.provider_id = users.user_id
                WHERE $table.customer_id='$id'
                ORDER BY $table.booking_id DESC";

        return $conn->query($sql);
    }

    function getBookingDetails($conn, $table, $booking_id, $customer_id)
    {
        $sql = "SELECT $table.*, services.service_name,
                CONCAT(users.fname, ' ', users.lname) AS provider_name
                FROM $table
                INNER JOIN services
                ON $table.service_id = services.service_id
                LEFT JOIN users
                ON $table.provider_id = users.user_id
                WHERE $table.booking_id='$booking_id'
                AND $table.customer_id='$customer_id'";

        return $conn->query($sql);
    }

    function deleteBooking($conn, $table, $booking_id, $customer_id)
    {
        $sql = "DELETE FROM $table
                WHERE booking_id='$booking_id'
                AND customer_id='$customer_id'
                AND status='pending'
                AND supervisor_id IS NULL
                AND provider_id IS NULL";

        return $conn->query($sql);
    }

    function updateUserByID($conn, $table, $fname, $lname,
                        $email, $phone, $address, $id)
    {
        $fname = $conn->real_escape_string($fname);
        $lname = $conn->real_escape_string($lname);
        $email = $conn->real_escape_string($email);
        $phone = $conn->real_escape_string($phone);
        $address = $conn->real_escape_string($address);

        $sql = "UPDATE $table SET fname='$fname',
                lname='$lname', email='$email', phone='$phone',
                address='$address' WHERE user_id='$id'";

        return $conn->query($sql);
    }

    function updatePasswordByID($conn, $table, $password, $id)
    {
        $sql = "UPDATE $table SET password='$password'
                WHERE user_id='$id'";

        return $conn->query($sql);
    }

    function closeConn($conn)
    {
        $conn->close();
    }

    function filterBookings($conn, $table, $id, $search, $status)
    {
        $id = (int)$id;
        $search = $conn->real_escape_string($search);
        $status = $conn->real_escape_string($status);

        $sql = "SELECT $table.*, services.service_name,
                CONCAT(users.fname, ' ', users.lname) AS provider_name
                FROM $table
                INNER JOIN services
                ON $table.service_id = services.service_id
                LEFT JOIN users
                ON $table.provider_id = users.user_id
                WHERE $table.customer_id='$id'";

        if (!empty($search)) {

            $sql .= " AND (services.service_name LIKE '%$search%'
                    OR $table.booking_id LIKE '%$search%')";

        }

        if (!empty($status)) {

            $sql .= " AND $table.status='$status'";

        }

        $sql .= " ORDER BY $table.booking_id DESC";

        return $conn->query($sql);
    }
}

?>