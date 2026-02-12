<?php
include './lib/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST["username"] === "admin" && $_POST["password"] === "password") {
        $_SESSION["isLogged"];

        header("Location: dashboard.php");
        exit();
    } else {
        echo
            "<script>
            alert('username atau password salah');
        </script>";
    }
}


?>

<form action="" method="POST">
    <label for="username">username</label>
    <input type="text" id="username" name="username">
    <label for="password">password</label>
    <input type="password" id="password" name="password">
    <button type="submit">Submit</button>
</form>