<?php

session_start();

if (!isset($_SESSION["user"])) {
    header("Location: index.php");
    exit;
}

$user = $_SESSION["user"];

?>

<h1>Dashboard</h1>

<p>Welcome: <?php echo $user["name"]; ?></p>
<p>Email: <?php echo $user["email"]; ?></p>
<p>Role: <?php echo $user["role"]; ?></p>

<br>

<a href="logout.php">Logout</a>