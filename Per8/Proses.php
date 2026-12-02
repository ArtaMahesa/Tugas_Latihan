<?php

include 'user.php';
session_start();

$username = $_POST['username'];
$pass = $_POST['password'];

if ($username == "made" && $pass == "123") {
    $_SESSION['is_login'] = true;
    $_SESSION['username'] = $username['nama'];
    header('Location: dashboard.php');
} else {
    echo "Login failed. Invalid username or password.";
}