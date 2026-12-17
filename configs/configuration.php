<?php

function my_sql_connection()
{
    $server = "localhost";
    $username = "root";
    $password = "";
    $db_name = "sqlinjectionlab";

    $connection = mysqli_connect($server, $username, $password, $db_name);
    if (!$connection) {
        die("connection error" . mysqli_connect_error());
    }

    mysqli_set_charset($connection, "utf8mb4");
    return $connection;
}

$con = my_sql_connection();

$sql = "CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 first_name VARCHAR(20) NOT NULL,
 last_name VARCHAR(20) NOT NULL,
 email VARCHAR(120) NOT NULL
 )";

$log_sql_for_5th_scenario = "
CREATE TABLE IF NOT EXISTS audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    action_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO audit_logs (action_name) VALUES ('User Login'), ('Password Changed'), ('Profile Viewed');
";

$insert_sql = "INSERT INTO users (first_name, last_name, email)
VALUES
('Ali', 'Ahmadi', 'ali.ahmadi@example.com'),
('Sara', 'Mohammadi', 'sara.m@example.com'),
('Reza', 'Karimi', 'reza.karimi@example.com'),
('Neda', 'Hosseini', 'neda.h@example.com'),
('Amir', 'Rahimi', 'amir.rahimi@example.com'),
('Mina', 'Jafari', 'mina.jafari@example.com'),
('Arman', 'Moradi', 'arman.m@example.com'),
('Parisa', 'Ebrahimi', 'parisa.e@example.com'),
('Sina', 'Hashemi', 'sina.hashemi@example.com'),
('Zahra', 'Abbasi', 'zahra.abbasi@example.com')";

$message = "";
if (mysqli_query($con, $sql)) {
    $message = "Table is created";
} else {
    $message = mysqli_error($con);
}

$data = fopen("log.txt", "a");
echo fwrite($data, date("d/m/y H:i") . " " . $message . PHP_EOL);
fclose($data);

$message = "";
if (mysqli_query($con, $insert_sql)) {
    $message = "Users are added";
} else {
    $message = mysqli_error($con);
}

$data = fopen("log.txt", "a");
echo fwrite($data, date("d/m/y H:i") . " " . $message . PHP_EOL);
fclose($data);

if (mysqli_query($con, $log_sql_for_5th_scenario)) {
    $message = "Logs are added";
} else {
    $message = mysqli_error($con);
}