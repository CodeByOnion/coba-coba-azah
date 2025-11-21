<?php
session_start();

if (!isset($_SESSION['login']) || (time() - $_SESSION['time'] > 10)) {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Index</title>
    <meta http-equiv="refresh" content="1"> 
</head>
<body>
    <h2>Selamat Datang, <?= $_SESSION['login'] ?>!</h2>
    <p>Anda akan logout otomatis setelah 10 detik.</p>
    <a href="logout.php">Logout</a>
</body>
</html>