<?php

$host = "localhost";
$username = "root";
$password = "";
$db_name = "sqlinjectionlab";
$options = [
    PDO::MYSQL_ATTR_MULTI_STATEMENTS => true
];

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8mb4", $username, $password, $options);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    $data = fopen("log.txt", "a");
    echo fwrite($data, date("d/m/y H:i") . " " . $e . PHP_EOL);
    fclose($data);
}