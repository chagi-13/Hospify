<div class="layanan" style="background: linear-gradient(to right, #0b62ac, #0F828C, #87d7dcff);">
    <h1 class="box" style="color: white; background-color: transparent; margin-bottom: 15px;">Laboratorium Result</h1>
    <p class="box" style="color: white">dapatkan hasil pemeriksaan laboratorium anda dengan cepat, aman, dan akurat. sistem kami memudahkan pasien untuk melihat hasil tes kapan saja tanpa harus menunggu lama di rumah sakit.</p>
</div>

<?php 
    include "koneksi.php";

    session_start();
    $id_user = $_SESSION['id_pasien'];

    $query = mysqli_query($db_koneksi, "
        SELECT DISTINCT 
            l.id_laporan,
            l.tanggal_periksa,
            l.catatan,
            p.nama AS nama_pasien,
            d.nama_dokter
        FROM laporan_lab l
        INNER JOIN pasien p ON l.id_pasien = p.id_pasien
        INNER JOIN dokter d ON l.id_dokter = d.id_dokter
        WHERE l.id_pasien = '$id_user'
        ORDER BY l.id_laporan DESC
    ");

    while($row = mysqli_fetch_assoc($query)) { ?>
        <div style="display: flex; flex-direction: column; align-items: center; width: 100%; height: auto; padding: 30px 0">
            <div class="container-laporan box">
                <div class="info" style="background: transparent">
                    <h3 style="background-color: white;"><?= $row['nama_pasien']; ?></h3>
                    <small style="background-color: white;">Dokter Pengirim: <?= $row['nama_dokter']; ?></small>
                    <small style="background-color: white;">Tanggal: <?= $row['tanggal_periksa']; ?></small>
                </div>
                
                <a href="cetak.php?id=<?= $row['id_laporan'] ?>" target="_blank"><button class="btn-detail" onclick="showDetail(<?= $tampildata['id_pasien'] ?>)">Print Laporan</button></a>
            </div>
        </div>
<?php } ?>

<script>
const boxes = document.querySelectorAll('.box');
window.addEventListener('scroll', checkBoxes);

function checkBoxes() {
    const triggerBottom = window.innerHeight * 0.8;

    boxes.forEach(box => {
        const boxTop = box.getBoundingClientRect().top;

        if (boxTop < triggerBottom) {
            box.classList.add('show');
        } else {
            box.classList.remove('show');
        }
    });
}
checkBoxes();
</script>