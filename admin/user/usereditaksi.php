<?php
    include "../../koneksi.php";

    if(isset($_POST["edit"])){
        $id = $_POST["id"];
        $username = $_POST["username"];
        $email = $_POST["email"];
        $password = $_POST["password"];
        $role = $_POST["role"];

        mysqli_query($db_koneksi, "UPDATE akun SET username='$username', email='$email', password='$password', role='$role' WHERE id='$id'");
    }

    header("location:../../indexadmin.php?page=useradmin");
?>