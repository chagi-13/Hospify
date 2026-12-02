<?php
    include "../../koneksi.php";

    $id = $_GET["id"];
    mysqli_query($db_koneksi, "DELETE FROM dokter WHERE id_dokter = '$id'");

    header("location:../../indexadmin.php?page=dokteradmin");
?>