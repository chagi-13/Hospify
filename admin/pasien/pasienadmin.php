<div class="dashboard">
  <header>
    <h1 style="background: transparent">Data Pasien</h1>
  </header>

  <section class="table-section">
    <table id="tabel-data">
      <thead>
        <tr>
          <th style="width: 50px">No</th>
          <th>ID Pasien</th>
          <th>NIK</th>
          <th>Nama</th>
          <th style="width: 160px">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
          include("koneksi.php");

          $detailArray = [];
          $ambilSemua = mysqli_query($db_koneksi, "SELECT * FROM pasien");

          while($row = mysqli_fetch_assoc($ambilSemua)){
              $detailArray[$row['id_pasien']] = $row;
          }

          $ambildata = mysqli_query($db_koneksi, "SELECT id_pasien, nik, nama FROM pasien");
          $nomor = 1;

          while($tampildata = mysqli_fetch_array($ambildata)) {
        ?>
        <tr>
          <td><?php echo $nomor++ ?></td>
          <td><?php echo $tampildata["id_pasien"] ?></td>
          <td><?php echo $tampildata["nik"] ?></td>
          <td><?php echo $tampildata["nama"] ?></td>
          <td>
            <button class="btn-detail" onclick="showDetail(<?= $tampildata['id_pasien'] ?>)">Detail</button>

            <a href="indexadmin.php?page=pasienedit&id=<?php echo $tampildata['id_pasien'] ?>">
              <button class="btn-edit">Edit</button>
            </a>

            <a href="admin/pasien/pasiendelete.php?id=<?php echo $tampildata['id_pasien'] ?>" onclick="return confirm('Yakin ingin menghapus data ini?')">
              <button class="btn-delete">Hapus</button>
            </a>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </section>
</div>

<div id="popupDetail" class="popup-overlay" style="display:none;">
  <div class="popup-box">
      <h3 style="margin-top:0;">Detail Pasien</h3>
      <table class="table table-bordered" style="width:100%;">
          <tbody id="isiDetail"></tbody>
      </table>

      <button class="popup-close" onclick="closeDetail()">Tutup</button>
  </div>
</div>

<script>
let dataPasien = <?php echo json_encode($detailArray); ?>;

function showDetail(id) {
    let p = dataPasien[id];
    if (!p) return;

    let html = `
        <tr><th>ID Pasien</th><td>${p.id_pasien}</td></tr>
        <tr><th>NIK</th><td>${p.nik}</td></tr>
        <tr><th>Nama</th><td>${p.nama}</td></tr>
        <tr><th>Jenis Kelamin</th><td>${p.jenis_kelamin}</td></tr>
        <tr><th>Tempat Lahir</th><td>${p.tempat_lahir}</td></tr>
        <tr><th>Tanggal Lahir</th><td>${p.tgl_lahir}</td></tr>
        <tr><th>Gol. Darah</th><td>${p.gol_darah}</td></tr>
        <tr><th>Alamat</th><td>${p.alamat}</td></tr>
        <tr><th>No Telepon</th><td>${p.no_telp}</td></tr>
        <tr><th>Riwayat Penyakit</th><td>${p.riwayat_penyakit}</td></tr>
    `;

    document.getElementById("isiDetail").innerHTML = html;
    document.getElementById("popupDetail").style.display = "flex";
}

function closeDetail() {
    document.getElementById("popupDetail").style.display = "none";
}

$(document).ready(function() {
    $('#tabel-data').DataTable({
        "pageLength": 5,
        "lengthChange": false
    });

    $("#tabel-data_filter").prepend('<a href="indexadmin.php?page=pasientambah"><button class="btn-add">+ Tambah Pasien</button></a>');
});
</script>
