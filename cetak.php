<?php
require_once "koneksi.php";
require_once "dompdf/autoload.inc.php";

use Dompdf\Dompdf;

$id = $_GET['id'];

$laporan = mysqli_query($db_koneksi,"
    SELECT hl.*, p.nama AS nama_pasien, p.nik,
           d.nama_dokter, s.spesialis
    FROM laporan_lab hl
    INNER JOIN pasien p ON hl.id_pasien = p.id_pasien
    INNER JOIN dokter d ON hl.id_dokter = d.id_dokter
    INNER JOIN spesialis s ON d.id_spesialis = s.id_spesialis
    WHERE hl.id_laporan = '$id'
");

$data = mysqli_fetch_assoc($laporan);

$detail = mysqli_query($db_koneksi,"
    SELECT dl.*, jp.nama_pemeriksaan, jp.satuan, jp.nilai_rujukan
    FROM detail_laporan_lab dl
    INNER JOIN jenis_pemeriksaan_lab jp ON dl.id_pemeriksaan = jp.id_pemeriksaan
    WHERE dl.id_laporan = '$id'
");
?>

<?php ob_start(); ?>

<style>
body {
    font-family: Arial, sans-serif;
    font-size: 12px;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}
table th, table td {
    border: 1px solid black;
    padding: 4px;
}
h2 {
    text-align: center;
    margin: 0;
    padding: 0;
}
</style>

<h2>LAPORAN HASIL LAB</h2>
<hr>

<b>Nama Pasien:</b> <?= $data['nama_pasien'] ?><br>
<b>NIK:</b> <?= $data['nik'] ?><br>
<b>Dokter Pengirim:</b> <?= $data['nama_dokter'] ?> (<?= $data['spesialis'] ?>)<br>
<b>Tanggal Pemeriksaan:</b> <?= $data['tanggal_periksa'] ?><br>
<b>Catatan:</b> <?= $data['catatan'] ?: '-' ?><br>

<br>
<table>
    <tr>
        <th>Pemeriksaan</th>
        <th>Hasil</th>
        <th>Satuan</th>
        <th>Nilai Rujukan</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($detail)) { ?>
    <tr>
        <td><?= $row['nama_pemeriksaan'] ?></td>
        <td><?= $row['hasil'] ?></td>
        <td><?= $row['satuan'] ?></td>
        <td><?= $row['nilai_rujukan'] ?></td>
    </tr>
    <?php } ?>
</table>

<?php
$html = ob_get_clean(); // Ambil HTML hasil output buffering

$dompdf = new Dompdf();
$dompdf->loadHtml($html);

// Paper A4 (portrait)
$dompdf->setPaper('A4', 'portrait');

$dompdf->render();

// Attachment = false → tampil di browser
$dompdf->stream("Laporan-Lab-$id.pdf", ["Attachment" => false]);
?>
