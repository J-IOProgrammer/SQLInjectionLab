<?php
session_start();
require_once "..\..\configs\db.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email      = isset($_POST['email']) ? $_POST['email'] : "";
    $password   = isset($_POST['password']) ? $_POST['password'] : "";
    $first_name = isset($_POST['fname']) ? $_POST['fname'] : "";
    $last_name  = isset($_POST['lname']) ? $_POST['lname'] : "";

    $sql = "INSERT INTO users (first_name, last_name, email, password) VALUES (:fname, :lname, :email, :pass)";

    try {
        $statement = $pdo->prepare($sql);
        $statement->execute([
            'fname' => $first_name,
            'lname' => $last_name,
            'email' => $email,
            'pass'  => $password
        ]);

        $_SESSION['user_id'] = $pdo->lastInsertId();

        echo "User registered successfully! ID: " . $_SESSION['user_id'];

    } catch (PDOException $e) {
        echo $e->getMessage();
    }
}
?>

<form class="password-form" method="post" action="change_password.php">
    <input
            type="password"
            name="newpass"
            placeholder="Enter your new password"
            autocomplete="new-password"
            required
    >
    <button type="submit">Change Password</button>
</form>

<style>
    .password-form {
        display: flex;
        gap: 10px;
        max-width: 420px;
        margin: 30px auto;
        font-family: Arial, sans-serif;
    }

    .password-form input {
        flex: 1;
        min-width: 0;
        padding: 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        font-size: 16px;
    }

    .password-form button {
        padding: 10px 16px;
        border: 0;
        border-radius: 7px;
        background: #4f46e5;
        color: white;
        font-size: 15px;
        cursor: pointer;
    }

    .password-form button:hover {
        background: #4338ca;
    }
</style>

