<?php
session_start();

if ($_SESSION != "login") {
    header("login.php");

    exit();
}

echo "berhasil login";
?>


<h1>Dashboard</h1>
<p>ini branch fitur 1</p>
<a href="logout.php">Logout</a>