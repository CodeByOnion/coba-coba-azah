<?php
session_start();
$_SESSION['users']['u'] = $_SESSION['users']['u'] ?? [];
$_SESSION['users']['p'] = $_SESSION['users']['p'] ?? [];
$msg = $err = "";

if (isset($_POST['tambah_username'])) {
    $u = $_POST['username'];
    if (in_array($u, $_SESSION['users']['u'])) {
        $msg = "<span style='color:red;'>Username **$u** sudah terdaftar!</span>";
    } else {
        $_SESSION['users']['u'][] = $u;
        $msg = "Username **$u** berhasil ditambahkan!";
    }
}

if (isset($_POST['tambah_password'])) {
    $_SESSION['users']['p'][] = $_POST['password'];
    $msg = "Password berhasil ditambahkan!";
}

if (isset($_POST['login'])) {
    $u = $_POST['login_user'];
    $p = $_POST['login_pass'];

    $key = array_search($u, $_SESSION['users']['u']);

    if ($key !== false && $_SESSION['users']['p'][$key] === $p) {
        $_SESSION['login'] = $u;
        $_SESSION['time'] = time();
        header("Location: index.php");
        exit();
    }
    $err = "<span style='color:red;'>Username atau password salah!</span>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>    
</head>
<body>
    <div class="notif"><?= $msg ?></div>
    <h2>Tambahkan Username!</h2>
    <form method="POST">
        <input name="username" placeholder="Username" required>
        <button name="tambah_username">Tambah Username</button>
    </form>    
    <h2>Tambahkan Password!</h2>
    <form method="POST">
        <input type="password" name="password" placeholder="Password" required>
        <button name="tambah_password">Tambah Password</button>
    </form>
    <h2>Silakan Login!</h2>
    <form method="POST">
        <input name="login_user" placeholder="Username Login" required><br><br>
        <input type="password" name="login_pass" placeholder="Password Login" required><br><br>
        <button name="login">Login</button>
    </form>
    <?= $err ?>
</body>
</html>