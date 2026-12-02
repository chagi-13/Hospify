<?php
    include "../../koneksi.php";

    if(isset($_POST["tambah"])){
        $spesialis = $_POST["spesialis"];

        mysqli_query($db_koneksi, "INSERT INTO spesialis (spesialis) VALUES ('$spesialis')");

        header("location:../../indexadmin.php?page=dokteradmin");
    }

?>