<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['login']) || $_SESSION['role'] != 'user'){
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
<title>Manejemen Data Alumni</title>
<link rel="stylesheet" href="style/dashboard.css?v=7">
</head>
<body>

<header>
    <div class="nav-container">
    <span class="user-info">
        <?= ucfirst($_SESSION['role']); ?>
    </span>
    <h2>Manejemen Data Alumni</h2>
    <a class="logout" href="logout.php">Logout</a>
    </div>
</header>

<div class="container">
    <div class="card">
        <div class="card-header">
    <h3>Data Alumni</h3>

    <form method="GET" class="alpi">
        <input type="text" name="cari" placeholder="Cari nama..." 
               value="<?= $cari; ?>">
        <button type="submit">Search</button>
        <a href="dashboard_user.php">Reset</a>
    </form>
</div>
        <table>
            <thead>
            <tr>
                <th width="50">No</th>
                <th>Nama</th>
                <th>Angkatan</th>
                <th>Jurusan</th>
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
            </tr>

                <?php 
                    }
                } else {
                    echo "<tr><td colspan='4'>Data tidak ditemukan</td></tr>";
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