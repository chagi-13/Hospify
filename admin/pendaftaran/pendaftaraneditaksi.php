<?php
    include "../../koneksi.php";

    $id = $_POST['id_pendaftaran'];
    $status = $_POST['status'];

    $sql = "UPDATE pendaftaran SET
            status='$status'
            WHERE id_pendaftaran='$id'";

    mysqli_query($db_koneksi, $sql);

    header("Location: ../../indexadmin.php?page=pendaftaranadmin");
?>