<?php

session_start();

if (!isset($_SESSION['is_login']) || $_SESSION['is_login'] !== true) {
    header('Location: login.php');
    exit();
}

echo "Welcome to the dashboard, " . $_SESSION['username'];
echo "<br><a href='logout.php'>Logout</a>";