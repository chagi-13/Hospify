<?php
    include "koneksi.php";

    $id = $_GET["id"];
    $result = mysqli_query($db_koneksi, "SELECT d.nama_dokter, d.id_dokter, d.id_spesialis, s.spesialis FROM dokter d
            INNER JOIN spesialis s ON s.id_spesialis=d.id_spesialis
            WHERE id_dokter='$id'");
    $data = mysqli_fetch_array($result);
    $ambildata1 = mysqli_query($db_koneksi, "SELECT * FROM spesialis");
?>
<div class="form_tambah">
    <header>
        <h1 style="background: transparent">Edit Dokter</h1>
    </header>
    <form style="padding: 0 30px" action="admin/dokter/doktereditaksi.php" method="POST">
        <input type="hidden" name="id" value="<?= $data['id_dokter'] ?>">
        
        <label>Nama Dokter:</label>
        <input type="text" name="nama_dokter" value="<?= $data['nama_dokter'] ?>" required><br>

        <label>Spesialis</label>
        <select name="spesialis" id="spesialis" class="spesialis" required>
            <option value="<?= $data['id_spesialis']; ?>"><?= $data['spesialis']; ?></option>
            <?php while ($row = mysqli_fetch_assoc($ambildata1)) { ?>
                <option value="<?php echo $row['id_spesialis']; ?>">
                    <?php echo $row['spesialis']; ?>
                </option>
            <?php } ?>
        </select><br>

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
