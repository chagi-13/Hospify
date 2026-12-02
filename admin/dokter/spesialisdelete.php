<?php
    include "../../koneksi.php";

    $id = $_GET["id"];
    mysqli_query($db_koneksi, "DELETE FROM spesialis WHERE id_spesialis = '$id'");

    header("location:../../indexadmin.php?page=dokteradmin");
?>