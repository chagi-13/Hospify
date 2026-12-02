<div class="dashboard">
  <header>
    <h1 style="background: transparent">Data Jadwal Dokter</h1>
  </header>
  <section class="table-section">
    <table id="tabel-data">
      <thead>
        <tr>
          <th style="width: 50px">No</th>
          <th>Nama Dokter</th>
          <th>Spesialis</th>
          <th>Hari</th>
          <th>Jam</th>
          <th style="width: 140px">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
            include("koneksi.php");

            $ambildata = mysqli_query($db_koneksi,"SELECT d.nama_dokter, s.spesialis, j.hari, j.jam, iddokterjadwal FROM dokter_jadwal dj
            INNER JOIN dokter d ON d.id_dokter = dj.id_dokter
            INNER JOIN jadwal j ON j.id_jadwal = dj.id_jadwal
            INNER JOIN spesialis s ON s.id_spesialis = d.id_spesialis");
            $nomor = 1;

            while($tampildata = mysqli_fetch_array($ambildata))
            {
        ?>
          <tr>
            <td><?php echo $nomor++ ?></td>
            <td><?php echo $tampildata["nama_dokter"] ?></td>
            <td><?php echo $tampildata["spesialis"] ?></td>
            <td><?php echo $tampildata["hari"] ?></td>
            <td><?php echo $tampildata["jam"] ?></td>
            <td>
              <a href="indexadmin.php?page=jadwaledit&id=<?php echo $tampildata["iddokterjadwal"] ?>"><button class="btn-edit">Edit</button></a>
              <a href="admin/jadwal/jadwaldelete.php?id=<?php echo $tampildata["iddokterjadwal"] ?>" onclick="return confirm('Yakin?')"><button class="btn-delete">Hapus</button></a>
            </td>
          </tr>
        <?php
            }
        ?>
      </tbody>
    </table>
  </section>
</div>

<script>
$(document).ready(function() {
    $('#tabel-data').DataTable({
        "pageLength": 5,
        "lengthChange": false
    });

    $("#tabel-data_filter").prepend('<a href="indexadmin.php?page=jadwaltambah"><button class="btn-add">+ Tambah Jadwal Dokter</button></a>');
});
</script>

