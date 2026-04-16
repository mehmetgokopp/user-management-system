<?php
session_start();

require "autoload.php";

use App\Services\AuthService;

if (isset($_SESSION["user"])) {
    header("Location: dashboard.php");
    exit;
}

$auth = new AuthService();
?>

<h2>Login</h2>

<form method="POST">
    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Login</button>
</form>

<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    echo $auth->login($email, $password);
}
?>