<?php
    include "../../koneksi.php";

    $id = $_GET["id"];
    mysqli_query($db_koneksi, "DELETE FROM detail_laporan_lab WHERE id_laporan = '$id'");
    mysqli_query($db_koneksi, "DELETE FROM laporan_lab WHERE id_laporan = '$id'");

    header("location:../../indexadmin.php?page=hasillabadmin");
?>