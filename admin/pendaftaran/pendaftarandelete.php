<?php
    include "../../koneksi.php";

    $id = $_GET["id"];
    mysqli_query($db_koneksi, "DELETE FROM pendaftaran WHERE id_pendaftaran = '$id'");

    header("location:../../indexadmin.php?page=pendaftaranadmin");
?>