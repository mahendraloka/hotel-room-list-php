<?php
session_start();
error_reporting(0);
include 'koneksi.php';

$admin_username = "admin";
$admin_password = "1234";
$member_username = "tamu";
$member_password = "1111";

$error_message = '';

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == $admin_username && $password == $admin_password) {
        $_SESSION['status'] = 'Admin';
        header("Location: kamar.php");
        exit();
    } elseif ($username == $member_username && $password == $member_password) {
        $_SESSION['status'] = 'Tamu';
        header("Location: indexTamu.php");
        exit();
    } else{
        $error_message = "Username/Password Salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <center>
        <form method="post" action="login.php">
        <div class="login-container">
            <div class="login-header">
                <div>Login</div>
            </div>
            <input type="text" class="login-input" name="username" placeholder="Username" id="username">
            <input type="password" class="login-input" name="password" placeholder="Password (Min-8, Max-15)" id="password">
            <button class="login-button" name="submit" id="submit">Login</button>
        </div>
        </form>
    </center>
    </body>
</html>