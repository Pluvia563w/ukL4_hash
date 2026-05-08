<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['login']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit;
}

$cari = $_GET['cari'] ?? '';

if($cari != ''){
    $data = mysqli_query($koneksi, "SELECT * FROM alumni1 WHERE nama LIKE '%$cari%' ORDER BY nama ASC");
} else {
    $data = mysqli_query($koneksi, "SELECT * FROM alumni1 ORDER BY nama ASC");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="style/dashboard.css?v=7">
</head>
<body>

<header>
    <div class="nav-container">
    
    <!-- kiri: username + role -->
    <span class="user-info">
    <?= ucfirst($_SESSION['role']); ?>
</span>
    <!-- tengah: judul -->
    <h2>Manajemen Data Alumni</h2>

    <!-- kanan: logout -->
    <a class="logout" href="logout.php">Logout</a>

</div>
</header>

<div class="container">
    <div class="card">
    <div class="card-header">
    <h3>Daftar Alumni</h3>

    <div class="header-right">
        <form method="GET" class="search-box">
            <input type="text" name="cari" placeholder="Cari nama..." 
                   value="<?= $cari; ?>">
            <button type="submit">Search</button>
            <a href="dashboard_admin.php">Reset</a>
        </form>

        <a class="tambah" href="tambah.php">+ Tambah Data</a>
    </div>
</div>

        <table>
            <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Angkatan</th>
                <th>Jurusan</th>
                <th>Aksi</th>
            </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;

                if(mysqli_num_rows($data) > 0){
                    while($d = mysqli_fetch_array($data)){
                ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $d['nama'] ?></td>
                <td><?= $d['angkatan'] ?></td>
                <td><?= $d['jurusan'] ?></td>
                <td>
                    <a class="edit" href="edit.php?id=<?= $d['id_alumni'] ?>">✏️</a>
                    <a class="hapus" href="delete.php?id=<?= $d['id_alumni'] ?>" onclick="return confirm('Hapus data?')">🗑️</a>
                </td>
            </tr>
                <?php 
                    }
                } else {
                    echo "<tr><td colspan='5'>Data tidak ditemukan</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<footer>
    &copy; <?= date('Y') ?> Alfina Awalullaili Kurniawan - All Rights Reserved
</footer>

</body>
</html>