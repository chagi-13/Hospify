<?php
    include "../../koneksi.php";

    if(isset($_POST["tambah"])){
        $username = $_POST["username"];
        $email = $_POST["email"];
        $password = $_POST["password"];
        $role = $_POST["role"];

        mysqli_query($db_koneksi, "INSERT INTO akun (username,email,password,create_at,role) VALUES ('$username','$email','$password',NOW(),'$role')");

        header("location:../../indexadmin.php?page=useradmin");
    }

?>