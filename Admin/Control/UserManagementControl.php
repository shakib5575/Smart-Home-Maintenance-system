
<?php

include "../Model/db.php";

session_start();

if (!isset($_SESSION["admin_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] != "Admin") {

    header("Location: ../View/Login.php");
    exit();

}

$mydb = new mydb();
$conobj = $mydb->openConn();


// CREATE USER

if (isset($_POST["addUser"])) {

    $name = trim($_POST["name"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $phone = trim($_POST["phone"] ?? "");
    $role = $_POST["role"] ?? "";

    $hasError = 0;
    $errors = [];

    if (empty($name)) {
        $errors["name"] = "Name is required.";
        $hasError = 1;
    }

    if (empty($username)) {
        $errors["username"] = "Username is required.";
        $hasError = 1;
    }
    elseif ($username[0] != "@") {
        $errors["username"] = "Username must start with @.";
        $hasError = 1;
    }

    if (empty($email)) {
        $errors["email"] = "Email is required.";
        $hasError = 1;
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Invalid email.";
        $hasError = 1;
    }

    if (empty($password)) {
        $errors["password"] = "Password is required.";
        $hasError = 1;
    }
    elseif (strlen($password) < 8) {
        $errors["password"] = "Password must contain 8 characters.";
        $hasError = 1;
    }

    if (empty($phone)) {
        $errors["phone"] = "Phone number is required.";
        $hasError = 1;
    }
    elseif (!preg_match("/^\+8801[0-9]{9}$/", $phone)) {
        $errors["phone"] = "Use +8801XXXXXXXXX format.";
        $hasError = 1;
    }

    if (!in_array($role, ["Customer", "Supervisor", "Service Provider"], true)) {
        $errors["role"] = "Invalid role.";
        $hasError = 1;
    }

    // CHECK DUPLICATE EMAIL AND USERNAME

    if ($hasError == 0) {

        $result = $mydb->getUserByEmail($conobj, "user", $email);

        if ($result->num_rows > 0) {
            $errors["email"] = "Email already exists.";
            $hasError = 1;
        }

        $result = $mydb->getUserByUsername($conobj, "user", $username);

        if ($result->num_rows > 0) {
            $errors["username"] = "Username already exists.";
            $hasError = 1;
        }

    }

    // INSERT USER

    if ($hasError == 0) {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $result = $mydb->insertUser(
            $conobj,
            "user",
            $name,
            $username,
            $email,
            $hashedPassword,
            $phone,
            $role,
            "Active",
            ""
        );

        if ($result) {

            $_SESSION["user_success"] = "User added successfully!";

            $mydb->closeConn($conobj);

            header("Location: ../View/UserManagement.php");
            exit();

        }
        else {

            $errors["general"] = "User could not be added.";

        }

    }

    if ($hasError == 1 || !empty($errors["general"])) {

        $_SESSION["user_errors"] = $errors;

        $mydb->closeConn($conobj);

        header("Location: ../View/UserManagement.php");
        exit();

    }

}


// ACTIVATE / DEACTIVATE USER

if (isset($_GET["id"]) && isset($_GET["status"])) {

    $id = (int)$_GET["id"];
    $status = $_GET["status"];

    if ($id > 0 && ($status == "Active" || $status == "Inactive")) {

        $mydb->updateUserStatus(
            $conobj,
            "user",
            $status,
            $id
        );

    }

    $mydb->closeConn($conobj);

    header("Location: ../View/UserManagement.php");
    exit();

}


// UPDATE USER

if (isset($_POST["updateUser"])) {

    $id = (int)$_POST["id"];
    $name = trim($_POST["name"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $role = $_POST["role"] ?? "";

    $result = $mydb->updateUser(
        $conobj,
        "user",
        $id,
        $name,
        $username,
        $email,
        $phone,
        $role
    );

    if ($result) {

        $_SESSION["user_success"] = "User updated successfully!";

    }
    else {

        $_SESSION["user_errors"] = [
            "general" => "User could not be updated."
        ];

    }

    $mydb->closeConn($conobj);

    header("Location: ../View/UserManagement.php");
    exit();

}


// DELETE USER

if (isset($_GET["delete"])) {

    $id = (int)$_GET["delete"];

    $result = $mydb->getUserById($conobj, "user", $id);

    if ($result && $result->num_rows > 0) {

        $user = $result->fetch_assoc();

        if ($user["role"] != "Admin") {

            $mydb->deleteUser($conobj, "user", $id);

            $_SESSION["user_success"] = "User deleted successfully!";

        }

    }

    $mydb->closeConn($conobj);

    header("Location: ../View/UserManagement.php");
    exit();

}


// GET USER FOR EDIT

$editUser = null;

if (isset($_GET["edit"])) {

    $id = (int)$_GET["edit"];

    $result = $mydb->getUserById(
        $conobj,
        "user",
        $id
    );

    if ($result && $result->num_rows > 0) {

        $editUser = $result->fetch_assoc();

    }

}


// DISPLAY USERS

$result = $mydb->getAllUsers($conobj, "user");

?>
