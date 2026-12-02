<?php
    include "../../koneksi.php";

    $id = $_POST['id_pasien'];

    $sql = "UPDATE pasien SET
            nama='$_POST[nama]',
            nik='$_POST[nik]',
            tempat_lahir='$_POST[tempat_lahir]',
            tgl_lahir='$_POST[tgl_lahir]',
            jenis_kelamin='$_POST[jenis_kelamin]',
            gol_darah='$_POST[gol_darah]',
            alamat='$_POST[alamat]',
            no_telp='$_POST[no_telp]',
            riwayat_penyakit='$_POST[riwayat_penyakit]'
            WHERE id_pasien='$id'";

    mysqli_query($db_koneksi, $sql);

    header("Location: ../../indexadmin.php?page=pasienadmin");
?>