<?php
session_start();
include "../koneksi.php";

if (isset($_POST["login"])) {
    $id = $_POST["id"];
    $username = $_POST["username"];
    $password = $_POST["password"];

    $query = mysqli_query($db_koneksi, "SELECT * FROM akun WHERE username = '$username' AND password = '$password'");
    $data = mysqli_fetch_assoc($query);

    if ($data) {
        $_SESSION['id'] = $data['id'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];
        $_SESSION['id_pasien'] = $data['id_pasien'];

        if ($data['role'] == 'admin') {
            header("Location: ../indexadmin.php?page=dashboardadmin");
            exit;
        } else {
            if (empty($data['id_pasien'])) {
                header("Location: ../user/akun.php");
                exit;
            } else {
                header("Location: ../indexuser.php?page=home");
                exit;
            }
        }
    } else {
        echo "<script>alert('Username atau Password tidak ditemukan!'); window.location='../index.php?page=login';</script>";
    }
}
?>
