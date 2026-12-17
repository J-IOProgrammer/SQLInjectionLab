<form class="register-form" action="register.php" method="post">
    <h2>Create an account</h2>

    <label for="fname">First name</label>
    <input
            id="fname"
            type="text"
            name="fname"
            placeholder="Enter your first name"
            required
    >

    <label for="lname">Last name</label>
    <input
            id="lname"
            type="text"
            name="lname"
            placeholder="Enter your last name"
            required
    >

    <label for="email">Email</label>
    <input
            id="email"
            type="text"
            name="email"
            placeholder="Enter your email"
            required
    >

    <label for="password">Password</label>
    <input
            id="password"
            type="password"
            name="password"
            placeholder="Create a password"
            required
    >

    <button type="submit">Register</button>
</form>

<style>
    .register-form {
        max-width: 420px;
        margin: 40px auto;
        padding: 28px;
        display: grid;
        gap: 10px;
        font-family: Arial, sans-serif;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
    }

    .register-form h2 {
        margin: 0 0 10px;
        color: #1f2937;
    }

    .register-form label {
        color: #374151;
        font-weight: 600;
    }

    .register-form input {
        box-sizing: border-box;
        width: 100%;
        padding: 11px 12px;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        font-size: 16px;
    }

    .register-form input:focus {
        border-color: #4f46e5;
        outline: 2px solid #e0e7ff;
    }

    .register-form button {
        margin-top: 8px;
        padding: 12px;
        border: 0;
        border-radius: 7px;
        background: #4f46e5;
        color: #fff;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
    }

    .register-form button:hover {
        background: #4338ca;
    }
</style>
