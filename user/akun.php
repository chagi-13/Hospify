<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospify</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body style="background: linear-gradient(to right, #c0e1ff, #c1eae7);">
    <?php
    session_start();
    include "../koneksi.php";

    if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'user') {
        header("Location: index.php?page=login");
        exit;
    }

    $id = $_SESSION['id'];
    $query = mysqli_query($db_koneksi, "SELECT * FROM akun WHERE id = '$id'");
    $akun = mysqli_fetch_assoc($query);
    $id_pasien = $akun['id_pasien'];
    ?>

    <?php if (empty($id_pasien)) { ?>

    <div class="form-container">
        <h2>Lengkapi Data Pasien</h2>

        <form action="simpan_pasien.php" method="POST" class="form-card">

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" required>
            </div>

            <div class="form-group">
                <label>NIK</label>
                <input type="text" name="nik" required>
            </div>

            <div class="form-group">
                <label>Tempat Lahir</label>
                <input type="text" name="tempat_lahir" required>
            </div>

            <div class="form-group">
                <label>Tanggal Lahir</label>
                <input type="date" name="tgl_lahir" required>
            </div>

            <div class="form-group">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" required>
                    <option value="">Pilih</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>

            <div class="form-group">
                <label>Golongan Darah</label>
                <select name="gol_darah" required>
                    <option value="">Pilih</option>
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="AB">AB</option>
                    <option value="O">O</option>
                </select>
            </div>

            <div class="form-group full">
                <label>Alamat</label>
                <textarea name="alamat" required></textarea>
            </div>

            <div class="form-group">
                <label>No. Telepon</label>
                <input type="text" name="no_telp" required>
            </div>

            <div class="form-group full">
                <label>Riwayat Penyakit</label>
                <textarea name="riwayat_penyakit"></textarea>
            </div>

            <button type="submit" name="simpan" class="btn-submit">Simpan Data</button>
        </form>
    </div>

    <?php } ?>
</body>
</html>

<style>
    
    .form-container {
        font-family: 'Roboto';
        width: 70%;
        margin: auto;
        margin-top: 30px;
        margin-bottom: 30px;
        background: #fff;
        padding: 25px 35px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .form-container h2 {
        font-family: 'Roboto';
        text-align: center;
        margin-bottom: 20px;
        font-size: 28px;
        color: #0b62ac;
    }

    .form-card {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
    }

    .form-group.full {
        grid-column: span 2;
    }

    .form-group label {
        font-weight: bold;
        display: block;
        margin-bottom: 6px;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 10px;
        border: 1px solid #c1c1c1;
        border-radius: 6px;
        font-size: 15px;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 80px;
    }

    .btn-submit {
        grid-column: span 2;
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