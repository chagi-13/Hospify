<?php
include "koneksi.php";

$pasien = mysqli_query($db_koneksi, "SELECT * FROM pasien ORDER BY nama ASC");

$spesialis = mysqli_query($db_koneksi, "SELECT * FROM spesialis");

$id_pasien    = isset($_GET['pasien']) ? $_GET['pasien'] : "";
$id_spesialis = isset($_GET['spesialis']) ? $_GET['spesialis'] : "";

$hari_indo = [
    'Monday'    => 'Senin',
    'Tuesday'   => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday'  => 'Kamis',
    'Friday'    => 'Jumat',
    'Saturday'  => 'Sabtu',
    'Sunday'    => 'Minggu'
];

$hari = $hari_indo[date("l")];

$dokter_list = null;

if ($id_spesialis != "") {
    $dokter_list = mysqli_query($db_koneksi, "
        SELECT d.id_dokter, d.nama_dokter, j.jam
        FROM dokter d
        JOIN dokter_jadwal dj ON d.id_dokter = dj.id_dokter
        JOIN jadwal j ON dj.id_jadwal = j.id_jadwal
        WHERE d.id_spesialis = '$id_spesialis'
        AND j.hari = '$hari'
        ORDER BY j.jam ASC
    ");
}
?>


<div class="form_tambah">
    <header>
        <h1 style="background: transparent">Tambah Pasien</h1>
    </header>
    <form style="padding: 0 30px 30px" action="admin/pendaftaran/pendaftarantambahaksi.php" method="POST">

        <div class="form-group">
            <label>Pilih Pasien</label>
            <select name="id_pasien" class="spesialis">
                <option value="">-- Pilih Pasien --</option>
                <?php while ($p = mysqli_fetch_assoc($pasien)) { ?>
                    <option value="<?= $p['id_pasien']; ?>"
                        <?= ($id_pasien == $p['id_pasien']) ? 'selected' : ''; ?>>
                        <?= $p['nama']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group">
            <label>Tanggal Kunjungan</label>
            <input type="date" name="tgl_daftar" value="<?= date('Y-m-d'); ?>" readonly>
        </div>

        <div class="form-group">
            <label>Pilih Spesialis</label>
            <select name="spesialis" class="spesialis"
                onchange="window.location='indexadmin.php?page=pendaftarantambah&spesialis='+this.value">
                <option value="">-- Pilih Spesialis --</option>

                <?php while ($s = mysqli_fetch_assoc($spesialis)) { ?>
                    <option value="<?= $s['id_spesialis']; ?>"
                        <?= ($id_spesialis == $s['id_spesialis']) ? 'selected' : ''; ?>>
                        <?= $s['spesialis']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group">
            <label>Pilih Dokter dan Jam (<?= $hari; ?>)</label>
            <select name="id_dokter" class="spesialis" required>
                <option value="">-- Pilih Dokter dan Jam --</option>

                <?php if ($dokter_list) { ?>
                    <?php while ($d = mysqli_fetch_assoc($dokter_list)) { ?>
                        <option value="<?= $d['id_dokter']; ?>">
                            <?= $d['nama_dokter']; ?> — <?= $d['jam']; ?>
                        </option>
                    <?php } ?>
                <?php } ?>
            </select>
        </div>

        <!-- keluhan -->
        <div class="form-group">
            <label>Keluhan</label>
            <textarea name="keluhan" required placeholder="Tulis keluhan pasien..."></textarea>
        </div>

        <input type="hidden" name="status" value="Menunggu">

        <button type="submit" name="tambah">Tambah</button>
    </form>
</div>

<style>
    .form-group {
        background-color: transparent;
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 6px;
        color: #333;
        background: transparent;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 15px;
        outline: none;
        transition: .3s ease;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #0b62ac;
        box-shadow: 0 0 5px rgba(11, 98, 172, 0.4);
    }

    .form-group textarea {
        height: 90px;
        resize: vertical;
    }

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
