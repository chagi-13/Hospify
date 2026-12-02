<?php
    include "../../koneksi.php";

    $id_laporan = $_POST['id_laporan'];
    $id_pasien = $_POST['id_pasien'];
    $id_dokter = $_POST['id_dokter'];
    $tanggal_periksa = $_POST['tanggal_periksa'];
    $catatan = $_POST['catatan'] ?? null;

    $pemeriksaan = $_POST['pemeriksaan'];
    $hasil = $_POST['hasil'];

    if (count($pemeriksaan) == 0) {
        die("Tidak ada pemeriksaan yang dimasukkan!");
    }

    mysqli_query($db_koneksi, "
        UPDATE laporan_lab SET
            id_pasien = '$id_pasien',
            id_dokter = '$id_dokter',
            tanggal_periksa = '$tanggal_periksa',
            catatan = '$catatan'
        WHERE id_laporan = '$id_laporan'
    ");

    mysqli_query($db_koneksi, "
        DELETE FROM detail_laporan_lab WHERE id_laporan = '$id_laporan'
    ");

    for ($i = 0; $i < count($pemeriksaan); $i++) {
        $id_pemeriksaan = $pemeriksaan[$i];
        $hasil_p = $hasil[$i];

        mysqli_query($db_koneksi, "
            INSERT INTO detail_laporan_lab (id_laporan, id_pemeriksaan, hasil)
            VALUES ('$id_laporan', '$id_pemeriksaan', '$hasil_p')
        ");
    }

    header("Location: ../../indexadmin.php?page=hasillabadmin");
?>
