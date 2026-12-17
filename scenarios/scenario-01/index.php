<!DOCTYPE html>
<html lang="fa" dir="ltr">
<head>
    <style>
        /* تنظیمات پایه برای خوانایی بهتر در ارائه */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .search-container {
            background: #ffffff;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            display: flex;
            gap: 15px;
            max-width: 700px;
            width: 100%;
        }
        .search-container input[type="text"] {
            flex: 1;
            font-size: 22px;
            padding: 15px 20px;
            border: 2px solid #e1e4e8;
            border-radius: 10px;
            outline: none;
            transition: all 0.3s ease;
            color: #333;
        }
        .search-container input[type="text"]:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }
        .search-container button {
            font-size: 22px;
            font-weight: 600;
            padding: 15px 35px;
            background-color: #4f46e5;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.1s ease;
        }
        .search-container button:hover {
            background-color: #4338ca;
        }
        .search-container button:active {
            transform: scale(0.98);
        }
    </style>
</head>
<body>

<form class="search-container" action="search.php" method="get">
    <input
            placeholder="Enter the product name ..."
            name="name"
            type="text"
            autocomplete="off"
    >
    <button type="submit">Search</button>
</form>

</body>
</html>
