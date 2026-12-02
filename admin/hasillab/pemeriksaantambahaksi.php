<?php
    include "../../koneksi.php";

    if(isset($_POST["tambah"])){
        $nama = $_POST["nama_pemeriksaan"];
        $satuan = $_POST["satuan"];
        $nilai = $_POST["nilai_rujukan"];

        mysqli_query($db_koneksi, "INSERT INTO jenis_pemeriksaan_lab (nama_pemeriksaan,satuan,nilai_rujukan) VALUES ('$nama','$satuan','$nilai')");

        header("location:../../indexadmin.php?page=hasillabadmin");
    }

?>