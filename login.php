<?php
session_start();
require_once __DIR__ . "/MembershipManager.php";

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["user_field"];
    $pass = $_POST["pass_field"];

    if (MembershipManager::verifyLogin($name, $pass)) {
        $_SESSION["logged_user"] = $name; 
        header("location:home.php");
        exit();
    } else {
        $msg = "Wrong username or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h1>Sign In</h1>
    <form method="post">
        <input type="text" name="user_field" placeholder="Username" required><br><br>
        <input type="password" name="pass_field" placeholder="Password" required><br><br>
        <input type="submit" value="Access Account">
    </form>
    <br>
    <?php echo $msg; ?>
</body>
</html>