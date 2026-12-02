<?php
include "koneksi.php";

$pasien = mysqli_fetch_assoc(mysqli_query($db_koneksi, "SELECT COUNT(*) AS jumlah FROM pasien"));

$dokter = mysqli_fetch_assoc(mysqli_query($db_koneksi, "SELECT COUNT(*) AS jumlah FROM dokter"));

$lab = mysqli_fetch_assoc(mysqli_query($db_koneksi, "SELECT COUNT(*) AS jumlah FROM laporan_lab"));
?>
<div class="dashboard">
    <header>
    <h1 style="background: transparent;">Dashboard</h1>
    </header>
    <section class="content">
    <div class="card">
        <h3>Jumlah Pasien</h3>
        <h1><?= $pasien['jumlah'] ?></h1>
    </div>
    <div class="card">
        <h3>Dokter Aktif</h3>
        <h1><?= $dokter['jumlah'] ?></h1>
    </div>
    <div class="card">
        <h3>Hasil Lab Hari Ini</h3>
        <h1><?= $lab['jumlah'] ?></h1>
    </div>
    </section>
</div>