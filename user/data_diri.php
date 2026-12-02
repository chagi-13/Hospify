<?php
    session_start();
    include "koneksi.php";

    if(!isset($_SESSION['username'])){
        header("location: ../halaman/login.php");
        exit;
    }

    $id = $_SESSION['id'];
    $query = mysqli_query($db_koneksi, "SELECT * FROM akun WHERE id = '$id'");
    $akun = mysqli_fetch_assoc($query);

    $id_pasien = $akun['id_pasien'];
    $query_pasien = mysqli_query($db_koneksi, "SELECT * FROM pasien WHERE id_pasien = '$id_pasien'");
    $data = mysqli_fetch_assoc($query_pasien);
?>

<div class="akun">
    <div class="header">
        <img src="foto/account.svg">
        <h2><?= $data['nama']; ?></h2>
        <p style="background: transparent; color: white;">ID Pasien: <?= $data['id_pasien']; ?></p>
    </div>

    <table>
        <tr><th>NIK</th><td><?= $data['nik']; ?></td></tr>
        <tr><th>Tempat Lahir</th><td><?= $data['tempat_lahir']; ?></td></tr>
        <tr><th>Tanggal Lahir</th><td><?= $data['tgl_lahir']; ?></td></tr>
        <tr><th>Jenis Kelamin</th><td><?= $data['jenis_kelamin']; ?></td></tr>
        <tr><th>Golongan Darah</th><td><?= $data['gol_darah']; ?></td></tr>
        <tr><th>Alamat</th><td><?= $data['alamat']; ?></td></tr>
        <tr><th>No. Telepon</th><td><?= $data['no_telp']; ?></td></tr>
        <tr><th>Riwayat Penyakit</th><td><?= $data['riwayat_penyakit']; ?></td></tr>
    </table>
    <a href="indexuser.php?page=editprofil&id=<?= $data['id_pasien']; ?>" class="btn">Edit Profil</a>
</div>