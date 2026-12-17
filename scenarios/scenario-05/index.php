<?php

require_once "..\..\configs\db.php";

$log_id = isset($_GET['id']) ? $_GET['id'] : 1;

$sql = "SELECT * FROM audit_logs WHERE id=" . $log_id ;

try {

    $conn = $pdo->query($sql);
    $results = $conn->fetch(PDO::FETCH_ASSOC);

    foreach ($results as $result) {
        echo " " . $result . " ";
    }

} catch (PDOException $e) {
    echo $e->getMessage();
}

// ?id=1; INSERT INTO audit_logs (action_name) VALUES ('Hacked by Stacked Query'); --

?>

<form class="id-search-form" method="get">
    <label for="id">Search by ID</label>

    <div class="id-search-controls">
        <input
                id="id"
                type="text"
                name="id"
                placeholder="Enter ID..."
        >
        <button type="submit">Search</button>
    </div>
</form>

<style>
    .id-search-form {
        max-width: 420px;
        margin: 32px auto;
        font-family: Arial, sans-serif;
    }

    .id-search-form label {
        display: block;
        margin-bottom: 8px;
        color: #374151;
        font-weight: 600;
    }

    .id-search-controls {
        display: flex;
        gap: 10px;
    }

    .id-search-controls input {
        flex: 1;
        min-width: 0;
        padding: 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        font-size: 16px;
    }

    .id-search-controls button {
        padding: 10px 16px;
        border: 0;
        border-radius: 7px;
        background: #4f46e5;
        color: #fff;
        font-size: 15px;
        cursor: pointer;
    }

    .id-search-controls button:hover {
        background: #4338ca;
    }
</style>

