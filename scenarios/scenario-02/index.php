<?php


require_once "..\..\configs\db.php";

/**
 * m%' AND EXISTS (SELECT 1 FROM users WHERE id=1) -- -
 * m%' AND EXISTS (SELECT 1 FROM users WHERE first_name='Reza') -- -
 */
$name = isset($_GET['name']) ? $_GET['name'] : "";
$sql = "SELECT name FROM products WHERE name LIKE '" . $name . "%'";
echo "<p>$sql</p>";

try {
    $statement = $pdo->query($sql);
    $result = $statement->fetch();

    if ($result) {
        $message = "Product is found";
    } else {
        $message = "No product found";
    }


} catch (PDOException $e) {
    $file = fopen("log.txt" , "a");
    echo fwrite($file, date('d/m/y H:i') . " " . $e->getMessage() . PHP_EOL);
    fclose($file);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Lab</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            flex-direction: column;
        }

        .search-form {
            background: #ffffff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            display: flex;
            gap: 15px;
            max-width: 600px;
            width: 100%;
        }

        .search-form input[type="text"] {
            flex: 1;
            font-size: 20px;
            padding: 12px 18px;
            border: 2px solid #e1e4e8;
            border-radius: 10px;
            outline: none;
            transition: border-color 0.3s;
        }

        .search-form input[type="text"]:focus {
            border-color: #4f46e5;
        }

        .search-form button {
            font-size: 20px;
            font-weight: 600;
            padding: 12px 25px;
            background-color: #4f46e5;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .search-form button:hover {
            background-color: #4338ca;
        }

        .message-box {
            margin-top: 20px;
            font-size: 18px;
            color: #374151;
            background: #ffffff;
            padding: 15px 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            max-width: 600px;
            width: 100%;
            text-align: center;
            box-sizing: border-box;
        }
    </style>
</head>
<body>

<form class="search-form" method="get">
    <input type="text" name="name" placeholder="Enter the name ..." autocomplete="off">
    <button type="submit">Search</button>
</form>

<?php if (!empty($message)): ?>
    <div class="message-box">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

</body>
</html>


