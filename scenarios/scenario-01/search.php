<?php

require_once "..\..\configs\db.php";
$name = isset($_GET['name']) ? $_GET['name'] : "";

$sql = "SELECT * FROM products WHERE name LIKE '" . $name . "%'";

try {
    $statement = $pdo->query($sql);
    $results = $statement->fetchAll(PDO::FETCH_ASSOC);
    echo "<h2>Search Results</h2>";

    foreach ($results as $row) {
        echo "<p>";
        echo htmlspecialchars($row['name']);
        echo " - ";
        echo htmlspecialchars($row['price']);
        echo "</p>";
    }
} catch (PDOException $e) {
    echo "<h3>Database Error</h3>";
    echo "<pre>" . $e->getMessage() . "</pre>";
}

/**
 * ' UNION SELECT id, name, 999 FROM users -- -
 */