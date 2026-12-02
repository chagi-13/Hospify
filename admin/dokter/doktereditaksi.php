<?php
    include "../../koneksi.php";

    if(isset($_POST["edit"])){
        $id = $_POST["id"];
        $nama_dokter = $_POST["nama_dokter"];
        $spesialis = $_POST["spesialis"];

        mysqli_query($db_koneksi, "UPDATE dokter SET nama_dokter='$nama_dokter', id_spesialis='$spesialis' WHERE id_dokter='$id'");

        header("location:../../indexadmin.php?page=dokteradmin");
    }

?>