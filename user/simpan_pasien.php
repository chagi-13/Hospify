<?php
    session_start();
    include "../koneksi.php";

    if (isset($_POST['simpan'])) {
        $nama = $_POST['nama'];
        $nik = $_POST['nik'];
        $tempat_lahir = $_POST['tempat_lahir'];
        $tgl_lahir = $_POST['tgl_lahir'];
        $jenis_kelamin = $_POST['jenis_kelamin'];
        $gol_darah = $_POST['gol_darah'];
        $alamat = $_POST['alamat'];
        $no_telp = $_POST['no_telp'];
        $riwayat_penyakit = $_POST['riwayat_penyakit'];

        mysqli_query($db_koneksi, "INSERT INTO pasien (nama, nik, tempat_lahir, tgl_lahir, jenis_kelamin, gol_darah, alamat, no_telp, riwayat_penyakit)
        VALUES ('$nama', '$nik', '$tempat_lahir', '$tgl_lahir', '$jenis_kelamin', '$gol_darah', '$alamat', '$no_telp', '$riwayat_penyakit')");

        $id_pasien_baru = mysqli_insert_id($db_koneksi);
        $id = $_SESSION['id'];

        mysqli_query($db_koneksi, "UPDATE akun SET id_pasien = '$id_pasien_baru' WHERE id = '$id'");
        $_SESSION['id_pasien'] = $id_pasien_baru;

        header("Location: ../indexuser.php?page=home");
    }
?>
