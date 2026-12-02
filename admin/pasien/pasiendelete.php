<?php
    include "../../koneksi.php";

    $id = $_GET["id"];
    mysqli_query($db_koneksi, "DELETE FROM pasien WHERE id_pasien = '$id'");

    header("location:../../indexadmin.php?page=pasienadmin");
?>