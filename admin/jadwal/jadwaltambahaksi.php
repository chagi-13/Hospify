<?php
include "../../koneksi.php";

if (isset($_POST["tambah"])) {
    $id_dokter = $_POST["id_dokter"];
    $jadwal = $_POST["jadwal"];

    foreach ($jadwal as $id_jadwal) {
        mysqli_query($db_koneksi, "INSERT INTO dokter_jadwal (id_dokter, id_jadwal) VALUES ('$id_dokter', '$id_jadwal')");
    }

    header("location:../../indexadmin.php?page=jadwaladmin");
}
?>