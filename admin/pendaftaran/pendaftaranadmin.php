<div class="dashboard">
  <header>
    <h1 style="background: transparent">Data Pendaftaran</h1>
  </header>

  <section class="table-section">
    <table id="tabel-data">
      <thead>
        <tr>
          <th style="width: 50px">No</th>
          <th>Nama Pasien</th>
          <th>Nama Dokter</th>
          <th>Keluhan</th>
          <th>Tanggal Daftar</th>
          <th>Status</th>
          <th style="width: 140px">Aksi</th>
        </tr>
      </thead>

      <tbody>
        <?php
        include("koneksi.php");

        $ambildata = mysqli_query($db_koneksi,
          "SELECT p.*, ps.nama AS nama_pasien, d.nama_dokter
           FROM pendaftaran p
           JOIN pasien ps ON p.id_pasien = ps.id_pasien
           JOIN dokter d ON p.id_dokter = d.id_dokter
           ORDER BY id_pendaftaran DESC");

        $no = 1;

        while ($t = mysqli_fetch_array($ambildata)) {
        ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= $t['nama_pasien'] ?></td>
            <td><?= $t['nama_dokter'] ?></td>
            <td><?= $t['keluhan'] ?></td>
            <td><?= $t['tgl_daftar'] ?></td>
            <td><?= $t['status'] ?></td>
            <td>
              <a href="indexadmin.php?page=pendaftaranedit&id=<?= $t['id_pendaftaran'] ?>">
                <button class="btn-edit">Edit</button>
              </a>

              <a href="admin/pendaftaran/pendaftarandelete.php?id=<?= $t['id_pendaftaran'] ?>"
                 onclick="return confirm('Yakin ingin menghapus?')">
                 <button class="btn-delete">Hapus</button>
              </a>
            </td>
          </tr>

        <?php } ?>
      </tbody>
    </table>
  </section>
</div>

<script>
$(document).ready(function() {
    $('#tabel-data').DataTable({
        pageLength: 5,
        lengthChange: false
    });

    $("#tabel-data_filter").prepend(`
      <a href="indexadmin.php?page=pendaftarantambah">
        <button class="btn-add">+ Tambah Pendaftaran</button>
      </a>
    `);
});
</script>
