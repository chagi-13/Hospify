<?php
    include "../../koneksi.php";

    if(isset($_POST["tambah"])){
        $id_pasien   = $_POST['id_pasien'];
        $id_dokter   = $_POST['id_dokter'];
        $keluhan     = $_POST['keluhan'];
        $tgl_daftar  = $_POST['tgl_daftar'];

        $query = "INSERT INTO pendaftaran (id_pasien, id_dokter, keluhan, tgl_daftar) 
                VALUES ('$id_pasien', '$id_dokter', '$keluhan', '$tgl_daftar')";

        $insert = mysqli_query($db_koneksi, $query);

        header("Location: ../../indexadmin.php?page=pendaftaranadmin");
    }
    
?>

