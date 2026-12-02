<?php
    include "../../koneksi.php";

    $id = $_GET["id"];
    mysqli_query($db_koneksi, "DELETE FROM jenis_pemeriksaan_lab WHERE id_pemeriksaan = '$id'");

    header("location:../../indexadmin.php?page=hasillabadmin");
?>