<?php
    include "../../koneksi.php";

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
        INSERT INTO laporan_lab (id_pasien, id_dokter, tanggal_periksa, catatan)
        VALUES ('$id_pasien', '$id_dokter', '$tanggal_periksa', '$catatan')
    ");

    $id_laporan = mysqli_insert_id($db_koneksi);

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
