<?php
include "koneksi.php";

$id = $_GET["id"];
$result = mysqli_query($db_koneksi, "SELECT d.nama_dokter, s.spesialis, j.hari, j.jam, iddokterjadwal, dj.id_dokter, dj.id_jadwal
            FROM dokter_jadwal dj
            INNER JOIN dokter d ON d.id_dokter = dj.id_dokter
            INNER JOIN jadwal j ON j.id_jadwal = dj.id_jadwal
            INNER JOIN spesialis s ON s.id_spesialis = d.id_spesialis
            WHERE dj.iddokterjadwal = '$id'");

$data = mysqli_fetch_array($result);

$ambildata1 = mysqli_query($db_koneksi, "SELECT d.id_dokter, d.nama_dokter, s.spesialis FROM dokter d
INNER JOIN spesialis s ON s.id_spesialis=d.id_spesialis");

$ambildata2 = mysqli_query($db_koneksi, "SELECT * FROM jadwal");
?>

<div class="form_tambah">
    <header>
        <h1 style="background: transparent">Edit Jadwal Dokter</h1>
    </header>
    <form style="padding: 0 30px" action="admin/jadwal/jadwaleditaksi.php" method="POST">
        <input type="hidden" name="id" value="<?= $data['iddokterjadwal'] ?>">

        <label>Nama Dokter</label>
        <select name="id_dokter" id="id_dokter" class="spesialis" required>
            <option value="<?= $data['id_dokter'] ?>"><?= $data['nama_dokter'] . " - " . $data['spesialis']; ?></option>
            <?php while ($row = mysqli_fetch_assoc($ambildata1)) { ?>
                <option value="<?php echo $row['id_dokter']; ?>">
                    <?php echo $row['nama_dokter'] . " - " . $row['spesialis']; ?>
                </option>
            <?php } ?>
        </select>

        <label>Jadwal Dokter</label>
        <select name="id_jadwal" id="id_jadwal" class="spesialis" required>
            <option value="<?= $data['id_jadwal'] ?>"><?= $data['hari'] . " (" . $data['jam'] . ")"; ?></option>
            <?php while ($row = mysqli_fetch_assoc($ambildata2)) { ?>
                <option value="<?php echo $row['id_jadwal']; ?>">
                    <?php echo $row['hari'] . " (" . $row['jam'] . ")"; ?>
                </option>
            <?php } ?>
        </select><br>

        <input type="submit" name="edit" value="Edit Data" onclick="return confirm('Yakin?')">
    </form>
</div>

<style>
    input[type="submit"] {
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

    input[type="submit"]:hover {
        background-color: #084c82;
    }

    input[type="submit"]:active {
        transform: scale(0.97);
    }

</style>