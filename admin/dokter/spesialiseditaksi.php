<?php
    include "../../koneksi.php";

    if(isset($_POST["edit"])){
        $id = $_POST["id"];
        $spesialis = $_POST["spesialis"];

        mysqli_query($db_koneksi, "UPDATE spesialis SET spesialis='$spesialis' WHERE id_spesialis='$id'");

        header("location:../../indexadmin.php?page=dokteradmin");
    }

?>