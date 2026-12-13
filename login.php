<?php

if ($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $errors = [];

    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Page</title>
    <link rel="stylesheet" href="common.css">
</head>
<body>

    <div class="header">
        <img src="logo.png" alt="Zakat Logo">
        <h1>AMANAH-ZAKAT CARE</h1>
    </div>

    <nav class="navbar">
        <a href="about.html">About Us</a>
        <a href="registration.html">Registration</a>
        <a href="homepage.html">Home</a>
        <a href="services.html">Services</a>
        <a href="contact.html">Contact Us</a>
    </nav>

    <div id="messageBox"></div>

    <div class="login">
        <form id="loginForm" method="post">

            <div class="login-username">
                <label>Username:</label>
                <input type="text" name="username">
            </div>

            <div class="login-password">
                <label>Password:</label>
                <input type="password" name="password">
            </div>

            <div class="login-category">
                <label>User Category:</label>
                <select name="userCategory">
                    <option>Admin</option>
                    <option>Manager</option>
                    <option>Donor</option>
                    <option>Beneficiary</option>
                </select>
            </div>

            <div class="login-button">
                <button type="submit">Login</button>
            </div>

        </form>
    </div>

    <div class="forgetpass">
        <a href="forgotpassword.html">Forgot Password?</a>
    </div>

    <script src="script.js"></script>
</body>
</html>