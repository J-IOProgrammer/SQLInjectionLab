<?php
session_start();
require_once "..\..\configs\db.php";

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

if (is_null($user_id)) {
    die("Unauthorized access");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_password = isset($_POST['newpass']) ? $_POST['newpass'] : '';

    try {

        $stmt = $pdo->prepare("SELECT email FROM users WHERE id = :id");
        $stmt->execute(['id' => $user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $stored_email = $user['email'];

            $sql = "UPDATE users SET password = '" . $new_password . "' WHERE email = '" . $stored_email . "'";

            echo "<pre>Executed SQL: " . htmlspecialchars($sql) . "</pre>";

            $pdo->query($sql);
            echo "<p style='color:green;'>Your password is updated!</p>";
        }

    } catch (PDOException $e) {
        echo "<p style='color:red;'>" . $e->getMessage() . "</p>";
    }
}

/**
 * admin mail = admin@test.com - pass = 1234
 * admin@test.com'--
 * UPDATE users SET password='new_pass' WHERE email='admin@test.com'-- '
 *
 * attacker@test.local' OR '1'='1
 * True for all rows
 */