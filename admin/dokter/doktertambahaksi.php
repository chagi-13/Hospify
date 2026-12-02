<?php
    include "../../koneksi.php";

    if(isset($_POST["tambah"])){
        $nama_dokter = $_POST["nama_dokter"];
        $spesialis = $_POST["spesialis"];

        mysqli_query($db_koneksi, "INSERT INTO dokter (nama_dokter, id_spesialis) VALUES ('$nama_dokter', '$spesialis')");

        header("location:../../indexadmin.php?page=dokteradmin");
    }

?>