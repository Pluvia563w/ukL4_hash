<?php
include 'koneksi.php';

if(isset($_POST['submit'])){
    $nama = $_POST['nama'];
    $angkatan = $_POST['angkatan'];
    $jurusan = $_POST['jurusan'];
    $username = $_POST['username'];
    
    // 1. Mengambil password dari input
    $password_input = $_POST['password'];

    // 2. Melakukan Hash pada password
    // PASSWORD_DEFAULT akan menggunakan algoritma terkuat yang tersedia (saat ini Bcrypt)
    $password_hashed = password_hash($password_input, PASSWORD_DEFAULT);

    // 3. Simpan password yang sudah di-hash ke tabel users
    // Gunakan $password_hashed, bukan $password_input
    $query_user = "INSERT INTO users (user_id, username, password, role) 
                   VALUES (NULL, '$username', '$password_hashed', 'user')";
    mysqli_query($koneksi, $query_user);

    // simpan ke tabel alumni
    $query_alumni = "INSERT INTO alumni1 (nama, angkatan, jurusan) 
                     VALUES ('$nama', '$angkatan', '$jurusan')";
    mysqli_query($koneksi, $query_alumni);

    header("Location: login.php");
    exit(); // Selalu gunakan exit setelah header redirect
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style/index.css?v=4">
</head>
<body>

<div class="box">
    <h2>Daftar Akun</h2>

    <form method="POST">
        <label>Nama</label>
        <input type="text" name="nama" placeholder="Masukkan Nama" required>

        <label>Angkatan</label>
        <input type="text" name="angkatan" placeholder="Masukkan Tahun Angkatan" required>

        <label>Jurusan</label>
            <select name="jurusan" required>
                <option value="" disabled selected>Pilih Jurusan</option>
                <option value="Rekayasa Perangkat Lunak">Rekayasa Perangkat Lunak</option>
                <option value="Teknik Jaringan Akses Telekomunikasi">Teknik Jaringan Akses Telekomunikasi</option>
                <option value="Teknik Komputer dan Jaringan">Teknik Komputer dan Jaringan</option>
                <option value="Animasi">Animasi</option>
            </select>

        <label>Username</label>
        <input type="text" name="username" placeholder="Masukkan Username" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Masukkan Password" required>

        <button type="submit" name="submit">Daftar</button>
    </form>

    <p class="register">
        Sudah punya akun? <a href="login.php">Login</a>
    </p>
</div>

</body>
</html>