<?php
include "koneksi.php";

$ambildata1 = mysqli_query($db_koneksi, "SELECT * FROM spesialis");

?>
<div class="form_tambah">
    <header>
        <h1 style="background: transparent">Tambah Dokter</h1>
    </header>
    <form style="padding: 0 30px" action="admin/dokter/doktertambahaksi.php" method="POST">
        <label>Nama Dokter</label>
        <input type="text" name="nama_dokter" required><br>

        <label>Spesialis</label>
        <select name="spesialis" id="spesialis" class="spesialis" required>
            <option value="">-- Pilih Spesialis --</option>
            <?php while ($row = mysqli_fetch_assoc($ambildata1)) { ?>
                <option value="<?php echo $row['id_spesialis']; ?>">
                    <?php echo $row['spesialis']; ?>
                </option>
            <?php } ?>
        </select><br><br>

        <button type="submit" name="tambah" class="signin" style="margin-top: 20px;" onclick="return confirm('Yakin?')">Tambah</button>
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
