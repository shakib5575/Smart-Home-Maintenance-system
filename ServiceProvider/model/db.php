<?php

class mydb
{
    // 1. Database Connection
    function openConn()
    {
        $conn = new mysqli(
            "localhost",
            "root",
            "",
            "smart_home_maintenance"
        );

        if ($conn->connect_error) {
            die("Database connection failed: " . $conn->connect_error);
        }

        $conn->set_charset("utf8mb4");

        return $conn;
    }


    // 2. Insert Service Provider
    function insertServiceProvider($conn, $data)
    {
        $sql = "INSERT INTO service_providers
        (name, profile_picture, email, mobile, dob, nid, gender,
        password, service, experience, description,
        present_address, permanent_address)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "sssssssssisss",
            $data["name"],
            $data["profile_picture"],
            $data["email"],
            $data["mobile"],
            $data["dob"],
            $data["nid"],
            $data["gender"],
            $data["password"],
            $data["service"],
            $data["experience"],
            $data["description"],
            $data["present_address"],
            $data["permanent_address"]
        );

        $result = $stmt->execute();

        $stmt->close();

        return $result;
    }


    // 3. Check Provider Login
    function checkLogin($conn, $email, $password)
    {
        $sql = "SELECT * FROM service_providers WHERE email = ?";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("s", $email);

        if (!$stmt->execute()) {
            $stmt->close();
            return false;
        }

        $result = $stmt->get_result();

        if ($result->num_rows == 1) {

            $provider = $result->fetch_assoc();

            if (
                password_verify($password, $provider["password"]) &&
                isset($provider["status"]) &&
                $provider["status"] == "active"
            ) {
                $stmt->close();

                return $provider;
            }
        }

        $stmt->close();

        return false;
    }


    // 4. Get Provider By Email
    function getProviderByEmail($conn, $email)
    {
        $sql = "SELECT * FROM service_providers WHERE email = ?";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("s", $email);

        if (!$stmt->execute()) {
            $stmt->close();
            return false;
        }

        $result = $stmt->get_result();

        $provider = $result->fetch_assoc();

        $stmt->close();

        return $provider;
    }


    // 5. Get Provider By NID
    function getProviderByNID($conn, $nid)
    {
        $sql = "SELECT provider_id
                FROM service_providers
                WHERE nid = ?";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("s", $nid);

        if (!$stmt->execute()) {
            $stmt->close();
            return false;
        }

        $result = $stmt->get_result();

        $provider = $result->fetch_assoc();

        $stmt->close();

        return $provider;
    }


    // 6. Get Provider By ID
    function getProviderByID($conn, $providerID)
    {
        $sql = "SELECT * FROM service_providers WHERE provider_id = ?";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $providerID);

        if (!$stmt->execute()) {
            $stmt->close();
            return false;
        }

        $result = $stmt->get_result();

        $provider = $result->fetch_assoc();

        $stmt->close();

        return $provider;
    }


    // 7. Update Provider Profile
    function updateProvider($conn, $data, $providerID)
    {
        $sql = "UPDATE service_providers SET
        name = ?,
        mobile = ?,
        service = ?,
        experience = ?,
        description = ?,
        present_address = ?,
        permanent_address = ?,
        profile_picture = ?
        WHERE provider_id = ?";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "sssissssi",
            $data["name"],
            $data["mobile"],
            $data["service"],
            $data["experience"],
            $data["description"],
            $data["present_address"],
            $data["permanent_address"],
            $data["profile_picture"],
            $providerID
        );

        $result = $stmt->execute();

        $stmt->close();

        return $result;
    }


    // 8. Get Dashboard Counts
    function getDashboardCounts($conn, $providerID)
    {
        $sql = "SELECT
        COUNT(*) AS total_jobs,
        SUM(status = 'Pending') AS pending_jobs,
        SUM(status IN ('Accepted', 'In Progress')) AS active_jobs,
        SUM(status = 'Completed') AS completed_jobs
        FROM jobs
        WHERE provider_id = ?";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $providerID);

        if (!$stmt->execute()) {
            $stmt->close();
            return false;
        }

        $result = $stmt->get_result();

        $counts = $result->fetch_assoc();

        $stmt->close();

        return $counts;
    }


    // 9. Get Assigned Jobs
    function getAssignedJobs($conn, $providerID)
    {
        $sql = "SELECT * FROM jobs
        WHERE provider_id = ?
        ORDER BY assigned_date DESC";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $providerID);

        if (!$stmt->execute()) {
            $stmt->close();
            return false;
        }

        $result = $stmt->get_result();

        $stmt->close();

        return $result;
    }


    // 10. Get Job Details
    function getJobDetails($conn, $jobID, $providerID)
    {
        $sql = "SELECT jobs.*,
        customers.name AS customer_name,
        customers.email AS customer_email,
        customers.mobile AS customer_mobile
        FROM jobs
        LEFT JOIN customers
        ON jobs.customer_id = customers.customer_id
        WHERE jobs.job_id = ? AND jobs.provider_id = ?";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("ii", $jobID, $providerID);

        if (!$stmt->execute()) {
            $stmt->close();
            return false;
        }

        $result = $stmt->get_result();

        $job = $result->fetch_assoc();

        $stmt->close();

        return $job;
    }


    // 11. Update Job Status
    function updateJobStatus($conn, $jobID, $providerID, $status, $progress, $description)
    {
        $sql = "UPDATE jobs
                SET status = ?,
                    progress = ?,
                    work_update_description = ?
                WHERE job_id = ? AND provider_id = ?";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "sisii",
            $status,
            $progress,
            $description,
            $jobID,
            $providerID
        );

        $result = $stmt->execute();

        $stmt->close();

        return $result;
    }


    // 12. Get Jobs For Status Update
    function getJobsForStatusUpdate($conn, $providerID)
    {
        $sql = "SELECT jobs.job_id,
                       jobs.service_name,
                       jobs.status,
                       jobs.progress,
                       customers.name AS customer_name
                FROM jobs
                LEFT JOIN customers
                ON jobs.customer_id = customers.customer_id
                WHERE jobs.provider_id = ?
                AND jobs.status IN ('Pending', 'Accepted', 'In Progress')
                ORDER BY jobs.assigned_date DESC";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            return [];
        }

        $stmt->bind_param("i", $providerID);

        if (!$stmt->execute()) {
            $stmt->close();
            return [];
        }

        $result = $stmt->get_result();

        $jobs = [];

        while ($row = $result->fetch_assoc()) {
            $jobs[] = $row;
        }

        $stmt->close();

        return $jobs;
    }


    // 13. Get Completed Jobs
    function getCompletedJobs($conn, $providerID)
    {
        $sql = "SELECT jobs.*,
                       customers.name AS customer_name
                FROM jobs
                LEFT JOIN customers
                ON jobs.customer_id = customers.customer_id
                WHERE jobs.provider_id = ?
                AND jobs.status = 'Completed'
                ORDER BY jobs.updated_at DESC";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            return [];
        }

        $stmt->bind_param("i", $providerID);

        if (!$stmt->execute()) {
            $stmt->close();
            return [];
        }

        $result = $stmt->get_result();

        $jobs = [];

        while ($row = $result->fetch_assoc()) {
            $jobs[] = $row;
        }

        $stmt->close();

        return $jobs;
    }


    // 14. Get Completed Jobs This Month
    function getMonthlyCompletedJobs($conn, $providerID)
    {
        $sql = "SELECT COUNT(*) AS monthly_jobs
                FROM jobs
                WHERE provider_id = ?
                AND status = 'Completed'
                AND MONTH(updated_at) = MONTH(CURRENT_DATE())
                AND YEAR(updated_at) = YEAR(CURRENT_DATE())";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            return 0;
        }

        $stmt->bind_param("i", $providerID);

        if (!$stmt->execute()) {
            $stmt->close();
            return 0;
        }

        $result = $stmt->get_result();

        $row = $result->fetch_assoc();

        $stmt->close();

        return $row["monthly_jobs"] ?? 0;
    }


    // 15. Close Database Connection
    function closeConn($conn)
    {
        if ($conn) {
            $conn->close();
        }
    }

}

?>