<?php
    include "koneksi.php";

    $id = $_GET["id"];
    $result = mysqli_query($db_koneksi, "SELECT * FROM pasien WHERE id_pasien='$id'");
    $data = mysqli_fetch_array($result);
?>
<div class="form_tambah" style="margin-left: 0">
    <header>
        <h1 style="background: transparent">Edit Pasien</h1>
    </header>

    <form style="padding: 0 30px 30px" action="user/edit_profil_aksi.php" method="POST">

        <input type="hidden" name="id_pasien" value="<?= $data['id_pasien']; ?>">

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" value="<?= $data['nama']; ?>" required>
        </div>

        <div class="form-group">
            <label>NIK</label>
            <input type="text" name="nik" value="<?= $data['nik']; ?>" required>
        </div>

        <div class="form-group">
            <label>Tempat Lahir</label>
            <input type="text" name="tempat_lahir" value="<?= $data['tempat_lahir']; ?>" required>
        </div>

        <div class="form-group">
            <label>Tanggal Lahir</label>
            <input type="date" name="tgl_lahir" value="<?= $data['tgl_lahir']; ?>" required>
        </div>

        <div class="form-group">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" class="spesialis" required>
                <option value="">Pilih</option>
                <option value="Laki-laki" <?= $data['jenis_kelamin'] == 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                <option value="Perempuan" <?= $data['jenis_kelamin'] == 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
            </select>
        </div>

        <div class="form-group">
            <label>Golongan Darah</label>
            <select name="gol_darah" class="spesialis" required>
                <option value="">Pilih</option>
                <option value="A"  <?= $data['gol_darah'] == 'A'  ? 'selected' : '' ?>>A</option>
                <option value="B"  <?= $data['gol_darah'] == 'B'  ? 'selected' : '' ?>>B</option>
                <option value="AB" <?= $data['gol_darah'] == 'AB' ? 'selected' : '' ?>>AB</option>
                <option value="O"  <?= $data['gol_darah'] == 'O'  ? 'selected' : '' ?>>O</option>
            </select>
        </div>

        <div class="form-group full">
            <label>Alamat</label>
            <textarea name="alamat" required><?= $data['alamat']; ?></textarea>
        </div>

        <div class="form-group">
            <label>No. Telepon</label>
            <input type="text" name="no_telp" value="<?= $data['no_telp']; ?>" required>
        </div>

        <div class="form-group full">
            <label>Riwayat Penyakit</label>
            <textarea name="riwayat_penyakit"><?= $data['riwayat_penyakit']; ?></textarea>
        </div><br>

        <button type="submit" name="update" class="btn-submit">Edit</button>
    </form>
</div>

<style>
    .form-group label {
        font-weight: bold;
        display: block;
        margin-bottom: 6px;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 8px;
        border: 1px solid #c1c1c1;
        border-radius: 6px;
        font-size: 15px;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 80px;
    }

    .btn-submit {
        width: 100%;
        background: #0b62ac;
        color: white;
        padding: 12px;
        font-size: 17px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }

    .btn-submit:hover {
        background: #094a82;
    }
</style>
