<?php
    include "../../koneksi.php";

    $id = $_GET["id"];
    mysqli_query($db_koneksi, "DELETE FROM dokter_jadwal WHERE iddokterjadwal = '$id'");

    header("location:../../indexadmin.php?page=jadwaladmin");
?>