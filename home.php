<?php
session_start();

if (!isset($_SESSION["logged_user"])) {
    echo "Access Denied: you must login first";
    exit();
}
?>

<h1>Dashboard</h1>
<p>Hello, <?php echo $_SESSION["logged_user"]; ?>! Welcome to your dashboard.</p>