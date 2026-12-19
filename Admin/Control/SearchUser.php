
<?php

include "../model/db.php";

session_start();

header("Content-Type: application/json");

$data = array();

if (!empty($_SESSION["email"]) && isset($_GET["searchkey"])) {

    $searchkey = trim($_GET["searchkey"]);

    if (!empty($searchkey)) {

        $mydb = new mydb();
        $conobj = $mydb->openConn();

        $result = $mydb->searchUserByName(
            $conobj,
            "user",
            $searchkey
        );

        if ($result->num_rows > 0) {

            while ($row = $result->fetch_assoc()) {

                $data[] = array(
                    "id" => $row["id"],
                    "name" => $row["name"]
                );

            }

        }

        $mydb->closeConn($conobj);

    }

}

echo json_encode($data);

?>
