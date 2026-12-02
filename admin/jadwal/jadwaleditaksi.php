<?php
include "../../koneksi.php";

if (isset($_POST["edit"])) {
    $id = $_POST["id"];
    $id_dokter = $_POST["id_dokter"];
    $id_jadwal = $_POST["id_jadwal"];

    mysqli_query($db_koneksi, "UPDATE dokter_jadwal SET id_dokter='$id_dokter', id_jadwal='$id_jadwal' WHERE iddokterjadwal='$id'");

    header("location:../../indexadmin.php?page=jadwaladmin");
}
?>