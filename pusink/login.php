<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){

    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    // 1. Cari user berdasarkan username saja
    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    $user = mysqli_fetch_assoc($query);

    // 2. Cek apakah user ada
    if($user){
        // 3. Verifikasi password hash dengan password inputan
        if(password_verify($password, $user['password'])){
            
            $_SESSION['login'] = true;
            $_SESSION['role'] = $user['role'];
            $_SESSION['username'] = $user['username']; // Perbaikan dari $d ke $user

            if($user['role'] == 'admin'){
                header("Location: dashboard_admin.php");
            } else {
                header("Location: dashboard_user.php");
            }
            exit();

        } else {
            // Jika password salah
            echo "<script>alert('Username atau password salah')</script>";
        }
    } else {
        // Jika username tidak ditemukan
        echo "<script>alert('Username atau password salah')</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style/index.css?v=5">
</head>

<body>

<div class="box">
    <img src="yg-baru.png" class="logo">
    <h2>MANAJEMEN DATA ALUMNI</h2>
    <h5>SMK TELKOM LAMPUNG</h5>
    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" placeholder="Masukkan Username" required>
        <label>Password</label>
        <input type="password" name="password" placeholder="Masukkan Password" required>
        <button type="submit" name="login">Masuk</button>
        <p class="register">Belum punya akun? <a href="register.php">Daftar</a></p>
    </form>
</div>

</body>
</html>