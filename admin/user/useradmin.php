<div class="dashboard">
  <header>
    <h1 style="background: transparent">Data User</h1>
  </header>
  <section class="table-section">
    <table id="tabel-data">
      <thead>
        <tr>
          <th style="width: 50px">No</th>
          <th>Username</th>
          <th>Email</th>
          <th>Password</th>
          <th>Role</th>
          <th>Waktu dibuat</th>
          <th style="width: 140px">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
            include("koneksi.php");

            $ambildata = mysqli_query($db_koneksi,"SELECT * FROM akun");
            $nomor = 1;

            while($tampildata = mysqli_fetch_array($ambildata))
            {
        ?>
          <tr>
            <td><?php echo $nomor++ ?></td>
            <td><?php echo $tampildata["username"] ?></td>
            <td><?php echo $tampildata["email"] ?></td>
            <td><?php echo $tampildata["password"] ?></td>
            <td><?php echo $tampildata["role"] ?></td>
            <td><?php echo $tampildata["create_at"] ?></td>
            <td>
              <a href="indexadmin.php?page=useredit&id=<?php echo $tampildata["id"] ?>"><button class="btn-edit">Edit</button></a>
              <a href="admin/user/userdelete.php?id=<?php echo $tampildata["id"] ?>" onclick="return confirm('Yakin?')"><button class="btn-delete">Hapus</button></a>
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

    $("#tabel-data_filter").prepend('<a href="indexadmin.php?page=usertambah"><button class="btn-add">+ Tambah User</button></a>');
});
</script>