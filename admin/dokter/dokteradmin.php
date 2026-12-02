<div class="dashboard">
  <header>
    <h1 style="background: transparent">Data Spesialis dan Dokter</h1>
  </header>
  <section class="table-section">
    <table id="tabel-data">
      <thead>
        <tr>
          <th style="width: 50px">No</th>
          <th>Nama Dokter</th>
          <th>Spesialis</th>
          <th style="width: 140px">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
            include("koneksi.php");

            $ambildata = mysqli_query($db_koneksi,"SELECT d.nama_dokter, d.id_dokter, s.spesialis FROM dokter d
            INNER JOIN spesialis s ON s.id_spesialis=d.id_spesialis");
            $nomor = 1;

            while($tampildata = mysqli_fetch_array($ambildata))
            {
        ?>
          <tr>
            <td><?php echo $nomor++ ?></td>
            <td><?php echo $tampildata["nama_dokter"] ?></td>
            <td><?php echo $tampildata["spesialis"] ?></td>
            <td>
              <a href="indexadmin.php?page=dokteredit&id=<?php echo $tampildata["id_dokter"] ?>"><button class="btn-edit">Edit</button></a>
              <a href="admin/dokter/dokterdelete.php?id=<?php echo $tampildata["id_dokter"] ?>" onclick="return confirm('Yakin?')"><button class="btn-delete">Hapus</button></a>
            </td>
          </tr>
        <?php
            }
        ?>
      </tbody>
    </table>
  </section>
  <section class="table-section">
    <table id="tabel-data2">
      <thead>
        <tr>
          <th style="width: 50px">No</th>
          <th>Spesialis</th>
          <th style="width: 140px">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
            include("koneksi.php");

            $ambildata = mysqli_query($db_koneksi,"SELECT * FROM spesialis");
            $nomor = 1;

            while($tampildata = mysqli_fetch_array($ambildata))
            {
        ?>
          <tr>
            <td><?php echo $nomor++ ?></td>
            <td><?php echo $tampildata["spesialis"] ?></td>
            <td>
              <a href="indexadmin.php?page=spesialisedit&id=<?php echo $tampildata["id_spesialis"] ?>"><button class="btn-edit">Edit</button></a>
              <a href="admin/dokter/spesialisdelete.php?id=<?php echo $tampildata["id_spesialis"] ?>" onclick="return confirm('Yakin?')"><button class="btn-delete">Hapus</button></a>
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
    $('#tabel-data, #tabel-data2').DataTable({
        "pageLength": 5,
        "lengthChange": false
    });

    $("#tabel-data_filter").prepend('<a href="indexadmin.php?page=doktertambah"><button class="btn-add">+ Tambah Dokter</button></a>');
    $("#tabel-data2_filter").prepend('<a href="indexadmin.php?page=spesialistambah"><button class="btn-add">+ Tambah Spesialis</button></a>');
});
</script>