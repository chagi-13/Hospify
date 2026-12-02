<?php
include "koneksi.php";

if(isset($_POST['id_spesialis'])){
    $id_spesialis = $_POST['id_spesialis'];
    $query = mysqli_query($db_koneksi, "SELECT * FROM dokter WHERE id_spesialis = '$id_spesialis'");

    echo '<option value="">-- Pilih Dokter --</option>';
    while($data = mysqli_fetch_assoc($query)){
        echo '<option value="'.$data['id_dokter'].'">'.$data['nama_dokter'].'</option>';
    }
}
?>