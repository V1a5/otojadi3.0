<?php
require "process/dbcontroller.php";
$db = new dbcontroller;

if(!isset($_GET['token'])){
    echo "Token tidak ditemukan";
    exit;
}

$token = $_GET['token'];

// cari token
$check = $db->runQuery("SELECT * FROM password_resets WHERE token='$token'");
if(!$check){
    echo "Token invalid!";
    exit;
}

// cek token expired (1 jam)
$token_time = strtotime($check[0]['created_at']);
if(time() - $token_time > 3600){
    echo "Token expired!";
    exit;
}

// ambil email
$email = $check[0]['email'];

if(isset($_POST['reset'])){
    if($_POST['password'] !== $_POST['confirm_password']){
        echo "<p class='error'>Passwords do not match!</p>";
        exit;
    }

    // pakai MD5 dulu
    $pass = md5($_POST['password']);

    // update password user
    $db->runQuery("UPDATE user SET password='$pass' WHERE email='$email'");

    // hapus token
    $db->runQuery("DELETE FROM password_resets WHERE email='$email'");

    echo "<p class='success'>Password berhasil direset!</p>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="public/images/logo-otojadi.png" type="image/gif">
    <link rel="stylesheet" href="css/reset.css">
</head>
<body>

<div class="reset-container">
    <h2>Reset Password</h2>

    <form method="POST">
        <label>Password baru:</label>
        <input type="password" name="password" required>

        <label>Confirm Password:</label>
        <input type="password" name="confirm_password" required>

        <button type="submit" name="reset">Reset Password</button>
    </form>
</div>

</body>
</html>
