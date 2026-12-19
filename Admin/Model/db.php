
<?php

class mydb
{

    // DATABASE CONNECTION

    function openConn()
    {
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "smart_home";

        $conn = new mysqli($servername, $username, $password, $dbname);

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $conn->set_charset("utf8mb4");

        return $conn;
    }


    // GET USER BY EMAIL

    function getUserByEmail($conn, $table, $email)
    {
        $email = $conn->real_escape_string($email);

        $sql = "SELECT * FROM $table WHERE email='$email'";

        return $conn->query($sql);
    }


    // GET USER BY USERNAME

    function getUserByUsername($conn, $table, $username)
    {
        $username = $conn->real_escape_string($username);

        $sql = "SELECT * FROM $table WHERE username='$username'";

        return $conn->query($sql);
    }


    // INSERT USER

    function insertUser($conn, $table, $name, $username, $email,
                        $password, $phone, $role, $status, $nid_photo)
    {
        $name = $conn->real_escape_string($name);
        $username = $conn->real_escape_string($username);
        $email = $conn->real_escape_string($email);
        $password = $conn->real_escape_string($password);
        $phone = $conn->real_escape_string($phone);
        $role = $conn->real_escape_string($role);
        $status = $conn->real_escape_string($status);
        $nid_photo = $conn->real_escape_string($nid_photo);

        $sql = "INSERT INTO $table
                (name, username, email, password, phone,
                role, status, nid_photo)
                VALUES
                ('$name', '$username', '$email', '$password',
                '$phone', '$role', '$status', '$nid_photo')";

        return $conn->query($sql);
    }


    // UPDATE USER

    function updateUser($conn, $table, $id, $name, $username, $email, $phone, $role)
    {
        $id = (int)$id;

        $name = $conn->real_escape_string($name);
        $username = $conn->real_escape_string($username);
        $email = $conn->real_escape_string($email);
        $phone = $conn->real_escape_string($phone);
        $role = $conn->real_escape_string($role);

        $sql = "UPDATE $table SET
                name='$name',
                username='$username',
                email='$email',
                phone='$phone',
                role='$role'
                WHERE id=$id";

        return $conn->query($sql);
    }


    // GET USER BY ID

    function getUserById($conn, $table, $id)
    {
        $id = (int)$id;

        $sql = "SELECT * FROM $table WHERE id=$id";

        return $conn->query($sql);
    }


    // DELETE USER

    function deleteUser($conn, $table, $id)
    {
        $id = (int)$id;

        $sql = "DELETE FROM $table WHERE id=$id";

        return $conn->query($sql);
    }


    // CHECK LOGIN

    function checkLogin($conn, $table, $email, $password)
    {
        $email = $conn->real_escape_string($email);

        $sql = "SELECT * FROM $table WHERE email='$email'";

        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {

            $row = $result->fetch_assoc();

            if (password_verify($password, $row["password"])) {

                return $row;

            }

        }

        return false;
    }


    // GET ALL USERS

    function getAllUsers($conn, $table)
    {
        $sql = "SELECT id, name, email, phone, role, status
                FROM $table
                ORDER BY id DESC";

        return $conn->query($sql);
    }


    // UPDATE USER STATUS

    function updateUserStatus($conn, $table, $status, $id)
    {
        $id = (int)$id;
        $status = $conn->real_escape_string($status);

        $sql = "UPDATE $table
                SET status='$status'
                WHERE id=$id";

        return $conn->query($sql);
    }

    // GET ALL BOOKINGS

    function getAllBookings($conn)
    {
        $sql = "SELECT booking.*, user.name
                FROM booking
                INNER JOIN user
                ON booking.user_id = user.id
                ORDER BY booking.booking_id DESC";

        return $conn->query($sql);
    }


    // UPDATE BOOKING STATUS

    function updateBookingStatus($conn, $status, $id)
    {
        $id = (int)$id;
        $status = $conn->real_escape_string($status);

        $sql = "UPDATE booking
                SET status='$status'
                WHERE booking_id=$id";

        return $conn->query($sql);
    }

    // GET ALL SERVICES

    function getAllServices($conn)
    {
        $sql = "SELECT * FROM service ORDER BY service_id DESC";

        return $conn->query($sql);
    }


    // ADD SERVICE

    function insertService($conn, $name, $description, $price)
    {
        $name = $conn->real_escape_string($name);
        $description = $conn->real_escape_string($description);
        $price = (float)$price;

        $sql = "INSERT INTO service
                (service_name, description, price, status)
                VALUES
                ('$name', '$description', '$price', 'Active')";

        return $conn->query($sql);
    }


    // GET SERVICE BY ID

    function getServiceById($conn, $id)
    {
        $id = (int)$id;

        $sql = "SELECT * FROM service WHERE service_id=$id";

        return $conn->query($sql);
    }


    // UPDATE SERVICE

    function updateService($conn, $id, $name, $description, $price)
    {
        $id = (int)$id;
        $name = $conn->real_escape_string($name);
        $description = $conn->real_escape_string($description);
        $price = (float)$price;

        $sql = "UPDATE service SET
                service_name='$name',
                description='$description',
                price='$price'
                WHERE service_id=$id";

        return $conn->query($sql);
    }


    // DELETE SERVICE

    function deleteService($conn, $id)
    {
        $id = (int)$id;

        $sql = "DELETE FROM service WHERE service_id=$id";

        return $conn->query($sql);
    }


    // UPDATE SERVICE STATUS

    function updateServiceStatus($conn, $status, $id)
    {
        $id = (int)$id;
        $status = $conn->real_escape_string($status);

        $sql = "UPDATE service SET
                status='$status'
                WHERE service_id=$id";

        return $conn->query($sql);
    }


    // TOTAL USERS

    function getTotalUsers($conn)
    {
        $sql = "SELECT COUNT(*) AS total FROM user";

        return $conn->query($sql);
    }


    // TOTAL CUSTOMERS

    function getTotalCustomers($conn)
    {
        $sql = "SELECT COUNT(*) AS total
                FROM user WHERE role='Customer'";

        return $conn->query($sql);
    }


    // TOTAL BOOKINGS

    function getTotalBookings($conn)
    {
        $sql = "SELECT COUNT(*) AS total FROM booking";

        return $conn->query($sql);
    }


    // GET BOOKINGS BY STATUS

    function getBookingsByStatus($conn, $status)
    {
        $status = $conn->real_escape_string($status);

        $sql = "SELECT COUNT(*) AS total
                FROM booking WHERE status='$status'";

        return $conn->query($sql);
    }


    // SERVICE BOOKING REPORT

    function getServiceReport($conn)
    {
        $sql = "SELECT service_name, COUNT(*) AS total
                FROM booking
                GROUP BY service_name";

        return $conn->query($sql);
    }


    // USER ROLE REPORT

    function getUserRoleReport($conn)
    {
        $sql = "SELECT role, COUNT(*) AS total
                FROM user
                GROUP BY role";

        return $conn->query($sql);
    }

    // CLOSE DATABASE CONNECTION

    function closeConn($conn)
    {
        $conn->close();
    }

}

?>
