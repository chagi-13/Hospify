<?php
session_start();
include "koneksi.php";

// ========================
// CEK SESSION
// ========================
if (!isset($_SESSION['id_pasien'])) {
    die("Session pasien tidak ditemukan.");
}

$id_pasien = $_SESSION['id_pasien'];

// ========================
// AMBIL DATA PASIEN
// ========================
$q = mysqli_query($db_koneksi, "SELECT * FROM pasien WHERE id_pasien='$id_pasien'");
$pasien = mysqli_fetch_assoc($q);

if (!$pasien) {
    die("Data pasien tidak ditemukan.");
}

// ========================
// AMBIL SPESIALIS
// ========================
$spesialis = mysqli_query($db_koneksi, "SELECT * FROM spesialis");

// ========================
// GET ID SPESIALIS DARI URL (GET)
// ========================
$id_spesialis = isset($_GET['spesialis']) ? $_GET['spesialis'] : "";

// ========================
// KONVERSI HARI INDO
// ========================
$hari_indo = [
    'Monday'    => 'Senin',
    'Tuesday'   => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday'  => 'Kamis',
    'Friday'    => 'Jumat',
    'Saturday'  => 'Sabtu',
    'Sunday'    => 'Minggu'
];

$hari = $hari_indo[date("l")]; // hasil: Senin, Selasa, ...

// ========================
// AMBIL DOKTER SESUAI SPESIALIS & HARI
// ========================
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

<div class="layanan" style="background: linear-gradient(to right, #0b62ac, #0F828C, #87d7dcff);">
    <h1 class="box" style="color: white; background-color: transparent; margin-bottom: 15px;">Ready to Experience Quality Healthcare?</h1>
    <p class="box" style="color: white">Jadwalkan janji temu Anda hari ini dan biarkan tim medis ahli kami merawat serta menjaga kesehatan Anda dengan sepenuh hati.</p>
</div>

<div class="gradient">
    <div class="pendaftaran">
        <h2>Form Pendaftaran Kunjungan</h2>

        <form action="user/pendaftaran_aksi.php" method="POST" style="background: transparent">

            <div class="form-group">
                <label>Nama Pasien</label>
                <input type="text" value="<?= $pasien['nama']; ?>" readonly>
            </div>

            <div class="form-group">
                <label>ID Pasien</label>
                <input type="text" name="id_pasien" value="<?= $pasien['id_pasien']; ?>" readonly>
            </div>

            <div class="form-group">
                <label>Tanggal Kunjungan</label>
                <input type="date" name="tgl_daftar" value="<?= date('Y-m-d'); ?>" readonly>
            </div>

            <div class="form-group">
                <label>Pilih Spesialis</label>
                <select name="spesialis" class="spesialis"
                    onchange="window.location='indexuser.php?page=pendaftaran&spesialis='+this.value">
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

            <div class="form-group">
                <label>Keluhan</label>
                <textarea name="keluhan" required placeholder="Tulis keluhan Anda..."></textarea>
            </div>

            <button type="submit" name="tambah">Daftar</button>
        </form>
    </div>

    <div class="pendaftaran" style="margin-top: 30px;">
        <h3>Data Pendaftaran Anda</h3>

        <table border="1" cellspacing="0" cellpadding="8" width="100%">
            <tr style="background-color:#0b62ac; color:white;">
                <th>No</th>
                <th>Nama Dokter</th>
                <th>Spesialis</th>
                <th>Tanggal Kunjungan</th>
                <th>Keluhan</th>
                <th>Status</th>
            </tr>

            <?php
            $no = 1;
            $data_pendaftaran = mysqli_query($db_koneksi, "
                SELECT p.*, d.nama_dokter, s.spesialis 
                FROM pendaftaran p
                JOIN dokter d ON p.id_dokter = d.id_dokter
                JOIN spesialis s ON d.id_spesialis = s.id_spesialis
                WHERE p.id_pasien = '$id_pasien'
                ORDER BY p.id_pendaftaran DESC
            ");

            while ($row = mysqli_fetch_assoc($data_pendaftaran)) {
                echo "
                <tr>
                    <td>{$no}</td>
                    <td>{$row['nama_dokter']}</td>
                    <td>{$row['spesialis']}</td>
                    <td>{$row['tgl_daftar']}</td>
                    <td>{$row['keluhan']}</td>
                    <td>{$row['status']}</td>
                </tr>";
                $no++;
            }
            ?>
        </table>
    </div>
</div>

<script>
    const boxes = document.querySelectorAll('.box');

    window.addEventListener('scroll', checkBoxes);

    function checkBoxes() {
    const triggerBottom = window.innerHeight * 0.8;

    boxes.forEach(box => {
        const boxTop = box.getBoundingClientRect().top;

        if (boxTop < triggerBottom) {
        box.classList.add('show');
        } else {
        box.classList.remove('show');
        }
    });
    }

    checkBoxes();
</script>

<style>
    .pendaftaran {
        background: white;
        padding: 25px 30px;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        width: 80%;
        margin: auto;
        font-family: 'Roboto';
    }

    .pendaftaran h2,
    .pendaftaran h3 {
        text-align: center;
        color: #0b62ac;
        margin-bottom: 20px;
        background-color: transparent;
    }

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
        font-size: 16px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        background: #0b62ac;
        color: white;
        font-weight: bold;
        transition: .3s;
    }

    button[type="submit"]:hover {
        background: #094f8a;
    }

    .pendaftaran table {
        margin-top: 15px;
        border-collapse: collapse;
        width: 100%;
        background: white;
        border-radius: 10px;
        overflow: hidden;
    }

    .pendaftaran table th {
        background: #0b62ac;
        color: white;
        font-weight: bold;
        text-align: center;
    }

    .pendaftaran table td {
        background: #fff;
        color: #333;
    }

    .pendaftaran table td,
    .pendaftaran table th {
        padding: 10px;
        border: 1px solid #ddd;
    }

    .pendaftaran table tr:hover td {
        background: #f0f7ff;
    }
</style>