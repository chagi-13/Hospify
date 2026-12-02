<?php
include "koneksi.php";

$ambildata1 = mysqli_query($db_koneksi, "SELECT d.id_dokter, d.nama_dokter, s.spesialis FROM dokter d
INNER JOIN spesialis s ON s.id_spesialis=d.id_spesialis");

$ambildata2 = mysqli_query($db_koneksi, "SELECT * FROM jadwal");

$jadwalList = [];
while ($row = mysqli_fetch_assoc($ambildata2)) {
    $jadwalList[] = $row;
}
?>

<div class="form_tambah">
    <header>
        <h1 style="background: transparent">Tambah Jadwal Dokter</h1>
    </header>
    <form style="padding: 0 30px" action="admin/jadwal/jadwaltambahaksi.php" method="POST">
        <label>Nama Dokter</label>
        <select name="id_dokter" id="id_dokter" class="spesialis"required>
            <option value="">-- Pilih Dokter --</option>
            <?php while ($row = mysqli_fetch_assoc($ambildata1)) { ?>
                <option value="<?php echo $row['id_dokter']; ?>">
                    <?php echo $row['nama_dokter'] . " - " . $row['spesialis']; ?>
                </option>
            <?php } ?>
        </select>

        <label>Jadwal</label>
        <div id="jadwal-container">
            <div class="jadwal-item">
                <select name="jadwal[]" class="spesialis" required>
                    <option value="">-- Pilih Jadwal --</option>
                    <?php foreach ($jadwalList as $row) { ?>
                        <option value="<?php echo $row['id_jadwal']; ?>">
                            <?php echo $row['hari'] . " (" . $row['jam'] . ")"; ?>
                        </option>
                    <?php } ?>
                </select>
                <button type="button" onclick="tambahJadwal()" style="margin: 10px 0;">Tambah Jadwal</button>
            </div>
        </div><br>
        <input type="submit" name="tambah" value="Tambah Data" onclick="return confirm('Yakin?')">
    </form>
</div>

<style>
    input[type="submit"], button[type="button"] {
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

    input[type="submit"]:hover, button[type="button"]:hover {
        background-color: #084c82;
    }

    input[type="submit"]:active, , button[type="button"]:active {
        transform: scale(0.97);
    }

</style>

<script>
function tambahJadwal() {
    let container = document.getElementById("jadwal-container");

    // buat div baru untuk 1 select + hapus
    let div = document.createElement("div");
    div.className = "jadwal-item";

    // clone select pertama
    let select = container.querySelector("select").cloneNode(true);
    select.value = ""; // reset pilihan

    // buat tombol hapus
    let btnHapus = document.createElement("button");
    btnHapus.type = "button";
    btnHapus.innerText = "Hapus Jadwal";
    btnHapus.style.margin = "10px 0";
    btnHapus.onclick = function() {
        div.remove();
    };

    // gabungkan
    div.appendChild(select);
    div.appendChild(btnHapus);

    // tambahkan ke container
    container.appendChild(div);
}
</script>
