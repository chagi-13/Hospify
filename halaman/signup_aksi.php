<?php
    include "../koneksi.php";

    if(isset($_POST["signup"])){
        $username = $_POST["username"];
        $email = $_POST["email"];
        $password = $_POST["password"];

        $cek_email = mysqli_query($db_koneksi, "SELECT * FROM akun WHERE email='$email'");
        if (mysqli_num_rows($cek_email) > 0) {
            echo "<script>alert('Email sudah terdaftar!'); window.location='../../index.php?page=signup';</script>";
            exit;
        }

        mysqli_query($db_koneksi, "INSERT INTO akun (username,email,password,create_at) VALUES ('$username','$email', '$password', NOW())");

        header("location:../index.php?page=home");
    }

?>