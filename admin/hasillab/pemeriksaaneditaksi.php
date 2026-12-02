<?php
    include "../../koneksi.php";

    if(isset($_POST["edit"])){
        $id = $_POST["id"];
        $nama = $_POST["nama_pemeriksaan"];
        $satuan = $_POST["satuan"];
        $nilai = $_POST["nilai_rujukan"];

        mysqli_query($db_koneksi, "UPDATE jenis_pemeriksaan_lab SET nama_pemeriksaan='$nama',satuan='$satuan',nilai_rujukan='$nilai' WHERE id_pemeriksaan='$id'");

        header("location:../../indexadmin.php?page=hasillabadmin");
    }

?>