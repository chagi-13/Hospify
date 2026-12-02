<?php
    session_start();
    include "../../koneksi.php";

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

        header("Location: ../../indexadmin.php?page=pasienadmin");
    }
?>
