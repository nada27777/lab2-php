<?php

require_once __DIR__ . "/MembershipManager.php";
require_once __DIR__ . "/Student.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['account_name'];
    $pass = $_POST['account_pass'];
    $mail = $_POST['account_mail'];

    $newStudent = new Student($name, $pass, $mail);

    MembershipManager::saveAccount(
        $newStudent->getFullName(),
        $newStudent->getSecretKey(),
        $newStudent->getStudentEmail()
    );

    echo "Account created successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Join Us</title>
</head>
<body>
    <h1>Student Registration</h1>
    <form method="post">
        <input type="text" name="account_name" placeholder="Full Name" required><br><br>
        <input type="password" name="account_pass" placeholder="Password" required><br><br>
        <input type="email" name="account_mail" placeholder="Email Address" required><br><br>
        <input type="submit" value="Sign Up">
    </form>
</body>
</html>