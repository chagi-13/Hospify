<?php
    include "koneksi.php";

    $id = $_GET["id"];
    $result = mysqli_query($db_koneksi, "SELECT * FROM jenis_pemeriksaan_lab WHERE id_pemeriksaan='$id'");
    $data = mysqli_fetch_array($result);
?>

<div class="form_tambah">
    <header>
        <h1 style="background: transparent">Tambah Pemeriksaan</h1>
    </header>
    <form style="padding: 0 30px" action="admin/hasillab/pemeriksaaneditaksi.php" method="POST">
        <input type="hidden" name="id" value="<?= $data['id_pemeriksaan'] ?>">

        <label>Nama Pemeriksaan:</label>
        <input type="text" name="nama_pemeriksaan" value="<?= $data['nama_pemeriksaan'] ?>" required>
        
        <label>Satuan:</label>
        <input type="text" name="satuan" value="<?= $data['satuan'] ?>" required>
        
        <label>Nilai Rujukan:</label>
        <input type="text" name="nilai_rujukan" value="<?= $data['nilai_rujukan'] ?>" required><br>

        <button type="submit" name="edit" class="signin" style="margin-top: 20px;" onclick="return confirm('Yakin?')">Edit</button>
    </form>
</div>

<style>
    button[type="submit"] {
        width: 100%;
        padding: 12px 20px;
        background-color: #0b62ac;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: .3s ease;
    }

    button[type="submit"]:hover {
        background-color: #084c82;
    }

    button[type="submit"]:active {
        transform: scale(0.97);
    }

</style>