<?php
session_start();

if ($_SESSION != "login") {
    header("login.php");

    exit();
}

echo "berhasil login";
?>


<a href="logout.php">Logout</a>