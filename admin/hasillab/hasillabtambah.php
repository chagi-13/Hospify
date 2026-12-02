<?php
include "koneksi.php";

$pasien = mysqli_query($db_koneksi, "SELECT * FROM pasien ORDER BY nama ASC");

$pemeriksaan = mysqli_query($db_koneksi, "SELECT * FROM jenis_pemeriksaan_lab ORDER BY nama_pemeriksaan ASC");
?>

<div class="form_tambah">
    <header>
        <h1 style="background: transparent">Tambah Laporan Hasil Lab</h1>
    </header>
    <form style="padding: 0 30px" action="admin/hasillab/hasillabtambahaksi.php" method="POST">

        <label>Pasien:</label>
        <select name="id_pasien" required>
            <option value="">-- Pilih Pasien --</option>
            <?php while ($p = mysqli_fetch_assoc($pasien)) { ?>
                <option value="<?= $p['id_pasien']; ?>">
                    <?= $p['nama']; ?> (<?= $p['nik']; ?>)
                </option>
            <?php } ?>
        </select><br><br>

        <label>Tanggal Pemeriksaan:</label>
        <input type="date" name="tanggal_periksa" required><br>

        <label>Dokter Pengirim:</label>
        <select name="id_dokter" required>
            <option value="">-- Pilih Dokter --</option>
            <?php
                $dokter = mysqli_query($db_koneksi, "
                    SELECT d.id_dokter, d.nama_dokter, s.spesialis 
                    FROM dokter d 
                    LEFT JOIN spesialis s ON d.id_spesialis = s.id_spesialis
                    ORDER BY d.nama_dokter ASC
                ");
                while ($d = mysqli_fetch_assoc($dokter)) {
            ?>
                <option value="<?= $d['id_dokter']; ?>">
                    <?= $d['nama_dokter']; ?> (<?= $d['spesialis']; ?>)
                </option>
            <?php } ?>
        </select><br><br>

        <label>Catatan (opsional):</label>
        <textarea name="catatan"></textarea><br><br>

        <h3>Hasil Pemeriksaan</h3>

        <div id="pemeriksaan-container">
            <div class="pemeriksaan-item">
                <select name="pemeriksaan[]" required>
                    <option value="">-- Pilih Pemeriksaan --</option>
                    <?php while ($pm = mysqli_fetch_assoc($pemeriksaan)) { ?>
                        <option value="<?= $pm['id_pemeriksaan']; ?>">
                            <?= $pm['nama_pemeriksaan']; ?> (<?= $pm['satuan']; ?> / <?= $pm['nilai_rujukan']; ?>)
                        </option>
                    <?php } ?>
                </select>

                <input type="text" name="hasil[]" placeholder="Hasil" required>

                <button type="button" class="hapus-btn" onclick="hapusPemeriksaan(this)">Hapus</button>
            </div>
        </div>

        <button type="button" class="tambah-btn" onclick="tambahPemeriksaan()">+ Tambah Pemeriksaan</button>

        <br><br>
        <button type="submit" class="submit-btn">Simpan Laporan</button>

    </form>

</div>

<script>
function tambahPemeriksaan() {
    const container = document.getElementById("pemeriksaan-container");
    const item = container.children[0].cloneNode(true);

    item.querySelector("select").value = "";
    item.querySelector("input").value = "";

    container.appendChild(item);
}

function hapusPemeriksaan(btn) {
    const item = btn.parentNode;
    if (document.querySelectorAll(".pemeriksaan-item").length > 1) {
        item.remove();
    } else {
        alert("Minimal 1 pemeriksaan harus ada");
    }
}
</script>

<style>
    label {
        font-weight: bold;
    }

    input, select, textarea {
        width: 100%;
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 6px;
        margin-top: 5px;
    }

    .pemeriksaan-item {
        display: grid;
        grid-template-columns: 40% 40% 20%;
        gap: 10px;
        margin-bottom: 10px;
    }

    .tambah-btn {
        margin-top: 10px;
        padding: 8px 12px;
        border: none;
        background: #0b62ac;
        color: white;
        border-radius: 6px;
        cursor: pointer;
    }

    .hapus-btn {
        height: 40px;
        padding: 8px;
        border: none;
        background: red;
        color: white;
        border-radius: 6px;
        cursor: pointer;
    }

    .submit-btn {
        margin-bottom: 30px;
        width: 100%;
        padding: 10px;
        background: green;
        border: none;
        color: white;
        font-weight: bold;
        border-radius: 6px;
        cursor: pointer;
    }
</style>
