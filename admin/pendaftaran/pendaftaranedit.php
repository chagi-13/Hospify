<?php
include "koneksi.php";

$id = $_GET['id'];

$q = mysqli_query($db_koneksi,"
    SELECT p.*, ps.nama AS nama_pasien
    FROM pendaftaran p
    LEFT JOIN pasien ps ON p.id_pasien = ps.id_pasien
    WHERE p.id_pendaftaran = '$id'
");
$data = mysqli_fetch_assoc($q);
?>

<div class="form_tambah">
    <header>
        <h1 style="background: transparent">Edit Status Pendaftaran</h1>
    </header>

    <form style="padding: 0 30px 30px" action="admin/pendaftaran/pendaftaraneditaksi.php" method="POST">
        <input type="hidden" name="id_pendaftaran" value="<?= $data['id_pendaftaran']; ?>">

        <label>Nama Pasien</label>
        <input type="text" value="<?= $data['nama_pasien']; ?>" readonly>

        <label>Status</label>
        <select name="status" class="spesialis" required>
            <option value="Menunggu" <?= ($data['status']=="Menunggu"?"selected":""); ?>>Menunggu</option>
            <option value="Diterima" <?= ($data['status']=="Diterima"?"selected":""); ?>>Diterima</option>
            <option value="Selesai"  <?= ($data['status']=="Selesai" ?"selected":""); ?>>Selesai</option>
        </select>

        <button type="submit" name="update" style="margin-top: 30px">Edit</button>

    </form>
</div>

<style>
    button[type="submit"] {
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 8px;
        background-color: #0b62ac;
        color: #fff;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: .3s ease;
    }

    button[type="submit"]:hover {
        background-color: #084c82;
    }

    button[type="submit"]:active {
        transform: scale(0.98);
    }

</style>
