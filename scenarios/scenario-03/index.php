<form class="search-form" method="get" action="search.php">
    <label for="search">Search products</label>

    <div class="search-controls">
        <input
                id="search"
                name="search"
                type="text"
                placeholder="Enter a search term..."
                autocomplete="off"
        >
        <button type="submit">Search</button>
    </div>
</form>

<style>
    .search-form {
        max-width: 600px;
        margin: 40px auto;
        font-family: Arial, sans-serif;
    }

    .search-form label {
        display: block;
        margin-bottom: 10px;
        color: #374151;
        font-size: 18px;
        font-weight: 600;
    }

    .search-controls {
        display: flex;
        gap: 10px;
    }

    .search-controls input {
        flex: 1;
        min-width: 0;
        padding: 12px 14px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 18px;
    }

    .search-controls input:focus {
        border-color: #4f46e5;
        outline: 2px solid #e0e7ff;
    }

    .search-controls button {
        padding: 12px 20px;
        border: 0;
        border-radius: 8px;
        background: #4f46e5;
        color: #fff;
        font-size: 17px;
        cursor: pointer;
    }

    .search-controls button:hover {
        background: #4338ca;
    }
</style>
